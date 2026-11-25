<?php

namespace App\Http\Controllers;

use App\Exceptions\ProviderUnavailableException;
use App\Mail\Mailer;
use App\Models\Dataprice;
use App\Models\ThirdWallet;
use App\Models\Transaction;
use App\Services\CheckoutPromoService;
use App\Services\OperationalEventRecorder;
use App\Services\ProviderHealthService;
use App\Services\TeamWalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class Data extends Controller
{
    public function processData(Request $request, $dataNumber, $dataNetwork, $dataAmount, $dataEmail, $dataService)
    {
        if (Auth::check() && Auth::user()->requiresKyc()) {
            return redirect()->to(route('account.profile').'#kyc')->with('error', 'Complete your KYC before transacting.');
        }

        try {
            if (session()->has('data_top_up_processed')) {
                session()->forget('data_top_up_processed');

                return redirect()->route('home');
            }

            // Decrypt the network (fall back to the raw value for older links).
            try {
                $decryptedNetwork = Crypt::decrypt(urldecode((string) $dataNetwork));
            } catch (\Throwable $exception) {
                $decryptedNetwork = $dataNetwork;
            }

            $dataprice = Dataprice::where('service_id', $dataService)->where('productCode', $decryptedNetwork)->first();

            if (! $dataprice) {
                return view('settle.servicesdown');
            }

            $provider = $dataprice->network;
            $datasize = $dataprice->datasize;
            $gross = (float) $dataAmount;
            $service = 'data';

            if (! Auth::check()) {
                $metadata = [
                    'number' => $dataNumber,
                    'network' => $decryptedNetwork,
                    'order_id' => Str::random(10),
                    'service_id' => $dataService,
                    'subject' => $datasize.' '.$provider.' Data Top Up',
                    'channel' => 'data',
                ];

                return redirectToPayment($gross, $dataEmail, $metadata);
            }

            $user = Auth::user();
            $promo = app(CheckoutPromoService::class)->quote($request->input('promo'), $user, $service, $gross);
            if ($request->filled('promo') && ! $promo['valid']) {
                return redirect()->back()->withErrors(['promo' => $promo['message']]);
            }

            $payable = $promo['valid'] ? (float) $promo['payable'] : $gross;
            $payFromTeam = $request->input('pay_from') === 'team';
            $teamContext = $payFromTeam
                ? app(TeamWalletService::class)->evaluate($user, $payable, $service)
                : null;

            if ($payFromTeam) {
                if ($teamContext['status'] === TeamWalletService::STATUS_APPROVAL) {
                    $walletRequest = app(TeamWalletService::class)->createApprovalRequest(
                        $user,
                        $teamContext['team'],
                        $service,
                        $payable,
                        $teamContext['message']
                    );

                    return view('settle.service-notice', [
                        'noticeTitle' => 'Approval required',
                        'noticeMessage' => $teamContext['message'].' The team owner has been notified.',
                        'noticeDetails' => [
                            'Request' => '#'.$walletRequest->id,
                            'Amount' => 'NGN '.number_format($payable, 2),
                        ],
                        'backUrl' => url('/data?'.http_build_query($request->except(['pay_from', 'promo']))),
                        'backLabel' => 'Back to order',
                    ]);
                }

                if ($teamContext['status'] !== TeamWalletService::STATUS_OK) {
                    return view('settle.service-notice', [
                        'noticeTitle' => 'Team wallet unavailable',
                        'noticeMessage' => $teamContext['message'],
                        'noticeDetails' => [],
                        'backUrl' => url('/data?'.http_build_query($request->except(['pay_from', 'promo']))),
                        'backLabel' => 'Back to order',
                    ]);
                }
            } else {
                $wallet = $user->wallet;
                if (! $wallet) {
                    return view('settle.servicesdown');
                }
                if ((float) $wallet->current_balance < $payable) {
                    return view('settle.insufficient');
                }
            }

            session()->put('data_top_up_processed', true);

            $service_id = $dataprice->service_id;
            $requestType = $dataprice->requestType;
            $originalAmount = $dataprice->originalPrice;
            $transcriptId = Str::random(10);
            $health = app(ProviderHealthService::class);
            $failover = config('tellar.provider_failover.data', []);
            $primaryProvider = $failover['primary'] ?? 'clubkonnect';

            $data = $health->run(
                $primaryProvider,
                $service,
                fn () => getdata($dataService, $decryptedNetwork, $dataNumber)
            );

            if (empty($data) || ! isset($data['statuscode'])) {
                Log::error('Invalid response structure from data provider');
                $health->recordFailure($primaryProvider, $service, 'Invalid data response');

                return view('settle.servicesdown');
            }

            $transaction = Transaction::create([
                'user_id' => $user->id,
                'team_id' => $teamContext['team']->id ?? null,
                'order_id' => $transcriptId,
                'email' => $dataEmail,
                'status' => 'Processing',
                'amount' => $gross,
                'discount_amount' => $promo['discount'],
                'promo_code' => $promo['valid'] ? $promo['code'] : null,
                'channel' => $payFromTeam ? 'team' : 'web',
                'type' => $datasize.' '.$provider.' Data Top Up',
                'tracking' => $data['orderid'] ?? null,
                'customer' => $data['mobilenumber'] ?? $dataNumber,
                'paid_at' => now(),
            ]);

            if (isset($data['walletbalance'])) {
                ThirdWallet::query()->update([
                    'data' => $data['walletbalance'],
                    'data_date' => Carbon::now(),
                ]);
            }

            $mailData = [
                'transact' => $transcriptId,
                'network' => $provider,
                'amount' => $gross,
                'datasize' => $datasize,
                'validity' => $dataprice->validity ?? '30 Days',
                'number' => $dataNumber,
            ];

            if ($data['statuscode'] == '100') {
                if ($teamContext && $teamContext['status'] === TeamWalletService::STATUS_OK) {
                    try {
                        app(TeamWalletService::class)->debit(
                            $teamContext['team'],
                            $user,
                            $payable,
                            $provider.' Data Top Up',
                            $transcriptId,
                            ['service' => $service]
                        );
                    } catch (\Throwable $exception) {
                        app(OperationalEventRecorder::class)->record(
                            'team.debit_failed',
                            'Data was delivered but the team wallet could not be charged.',
                            [
                                'transaction_id' => $transaction->id,
                                'order_id' => $transcriptId,
                                'amount' => $payable,
                                'error' => $exception->getMessage(),
                            ],
                            'critical',
                            $user->id
                        );
                    }
                } else {
                    $user->wallet->decrement('current_balance', $payable);
                }

                if ($promo['valid']) {
                    try {
                        app(CheckoutPromoService::class)->consume(
                            $promo['promo'],
                            $user,
                            $service,
                            $gross,
                            $promo['discount'],
                            $transaction,
                            $transcriptId
                        );
                    } catch (\Throwable $exception) {
                        app(OperationalEventRecorder::class)->record(
                            'promo.consume_failed',
                            'A promo discount was applied but could not be recorded.',
                            ['order_id' => $transcriptId, 'code' => $promo['code'], 'error' => $exception->getMessage()],
                            'warning',
                            $user->id
                        );
                    }
                }

                Mail::to($dataEmail)->send(new Mailer($mailData, 'template.data', $provider.' Data Top Up Successful'));
                session()->forget('data_top_up_processed');

                return view('settle.data-payment-success', compact('data', 'dataAmount', 'transcriptId', 'provider', 'mailData'));
            }

            session()->forget('data_top_up_processed');
            Log::info('Data provider returned an unsuccessful status', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);

            $health->recordFailure(
                $primaryProvider,
                $service,
                'Provider returned status code '.($data['statuscode'] ?? 'unknown')
            );

            return view('settle.data-payment-fail', compact('data', 'dataAmount', 'transcriptId', 'provider'));
        } catch (ProviderUnavailableException $exception) {
            session()->forget('data_top_up_processed');
            Log::warning('Data provider unavailable: '.$exception->getMessage());

            return view('settle.service-notice', [
                'noticeTitle' => 'Service temporarily unavailable',
                'noticeMessage' => 'The data provider is not responding right now. No money was taken from your wallet. Please try again in a few minutes.',
                'noticeDetails' => [],
                'backUrl' => url('/data'),
                'backLabel' => 'Try again',
            ]);
        } catch (\Exception $e) {
            session()->forget('data_top_up_processed');
            Log::error('Error processing data top-up: '.$e->getMessage());

            return view('settle.servicesdown');
        }
    }

    public function getDataPlans(Request $request)
    {
        $request->validate([
            'network' => 'nullable|string',
        ]);

        $query = Dataprice::select([
            'network',
            'price',
            'datasize',
            'productCode',
            'validity',
            'service_id',
        ]);

        if ($request->network) {
            $query->where('network', $request->network);
        }

        $plans = $query->orderBy('price', 'asc')->get();

        $formatted = $plans->map(function ($item) {
            return [
                'price' => $item->price,
                'network' => $item->network,
                'provider' => $item->service_id,
                'dataplan' => $item->productCode,
                'datasize' => $item->datasize,
                'validity' => $item->validity,
                'data' => $item->network.' '.$item->datasize.' - '.$item->validity.' (₦ '.$item->price.')',
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data plans retrieved successfully',
            'data' => $formatted,
        ]);
    }

    /**
     * Buy a data bundle through the mobile/API channel.
     *
     * The plan can be identified with either a product code ("plan",
     * "dataplan" or "productCode") or a data size ("datasize"). A wallet is
     * used when the request is authenticated; otherwise a Paystack payment
     * link is returned, matching the airtime and electricity APIs.
     */
    public function apiData(Request $request)
    {
        try {
            $validated = $request->validate([
                'number' => 'required|string|digits:11',
                'network' => 'nullable|string|max:64',
                'plan' => 'nullable|string|max:120',
                'dataplan' => 'nullable|string|max:120',
                'productCode' => 'nullable|string|max:120',
                'datasize' => 'nullable|string|max:64',
                'email' => 'required|email',
                'amount' => 'nullable|numeric|min:1',
                'promo' => 'nullable|string|max:40',
                'pay_from_team' => 'nullable|boolean',
            ]);

            $number = $validated['number'];
            $email = $validated['email'];
            $network = trim((string) ($validated['network'] ?? ''));
            $planCode = trim((string) ($validated['plan'] ?? $validated['dataplan'] ?? $validated['productCode'] ?? ''));
            $datasize = trim((string) ($validated['datasize'] ?? ''));

            if ($planCode === '' && $datasize === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'Provide a data plan (plan/dataplan/productCode) or a datasize.',
                ], 422);
            }

            $query = Dataprice::query();

            if ($planCode !== '') {
                $query->where('productCode', $planCode);
            }
            if ($datasize !== '') {
                $query->where('datasize', $datasize);
            }
            if ($network !== '') {
                $query->where(function ($matches) use ($network) {
                    $matches->where('network', $network)
                        ->orWhere('service_id', $network);
                });
            }

            $plan = $query->orderBy('price')->first();

            if (! $plan) {
                return response()->json([
                    'success' => false,
                    'message' => 'The selected data plan is not available.',
                ], 422);
            }

            $gross = (float) $plan->price;
            $provider = $plan->network;
            $serviceId = $plan->service_id;
            $productCode = $plan->productCode;

            $token = $request->bearerToken();
            $user = null;
            if ($token) {
                $accessToken = PersonalAccessToken::findToken($token);
                $user = $accessToken?->tokenable;
            }

            if ($user && $user->requiresKyc()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Complete your KYC before transacting.',
                    'kyc_required' => true,
                    'redirect' => url('/account/profile#kyc'),
                ], 403);
            }

            if (! $user) {
                $payment = initializePaystackPayment($gross, $email, [
                    'number' => $number,
                    'network' => $productCode,
                    'order_id' => Str::upper(Str::random(10)),
                    'subject' => $plan->datasize.' '.$provider.' Data Top Up',
                    'channel' => 'data',
                    'service_id' => $serviceId,
                    'amount' => $gross,
                ]);

                if (! is_array($payment)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unable to initialize payment.',
                    ], 502);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Proceed to payment gateway',
                    'payment_url' => $payment['authorization_url'],
                    'payment_reference' => $payment['reference'],
                    'plan' => [
                        'network' => $provider,
                        'dataplan' => $productCode,
                        'datasize' => $plan->datasize,
                        'amount' => $gross,
                    ],
                ]);
            }

            $promo = app(CheckoutPromoService::class)->quote(
                $request->input('promo'),
                $user,
                'data',
                $gross
            );

            if ($request->filled('promo') && ! $promo['valid']) {
                return response()->json([
                    'success' => false,
                    'message' => $promo['message'],
                ], 422);
            }

            $payable = $promo['valid'] ? (float) $promo['payable'] : $gross;
            $payFromTeam = $request->boolean('pay_from_team');
            $teamContext = null;

            if ($payFromTeam) {
                $teamContext = app(TeamWalletService::class)->evaluate($user, $payable, 'data');

                if ($teamContext['status'] === TeamWalletService::STATUS_APPROVAL) {
                    $walletRequest = app(TeamWalletService::class)->createApprovalRequest(
                        $user,
                        $teamContext['team'],
                        'data',
                        $payable,
                        $teamContext['message']
                    );

                    return response()->json([
                        'success' => true,
                        'approval_required' => true,
                        'message' => $teamContext['message'].' The team owner has been notified.',
                        'request_id' => $walletRequest->id,
                    ]);
                }

                if ($teamContext['status'] !== TeamWalletService::STATUS_OK) {
                    return response()->json([
                        'success' => false,
                        'message' => $teamContext['message'],
                    ], 422);
                }
            } else {
                $wallet = $user->wallet;
                if (! $wallet) {
                    return response()->json(['success' => false, 'message' => 'Wallet not found'], 404);
                }
                if ((float) $wallet->current_balance < $payable) {
                    return response()->json(['success' => false, 'message' => 'Insufficient wallet balance'], 400);
                }
            }

            $health = app(ProviderHealthService::class);
            $primaryProvider = config('tellar.provider_failover.data.primary', 'clubkonnect');

            $providerResponse = $health->run(
                $primaryProvider,
                'data',
                fn () => getdata($serviceId, $productCode, $number)
            );

            if (! is_array($providerResponse) || ! isset($providerResponse['statuscode'])) {
                $health->recordFailure($primaryProvider, 'data', 'Invalid data response');

                return response()->json([
                    'success' => false,
                    'message' => 'Service temporarily unavailable. You have not been charged.',
                    'code' => 'service_unavailable',
                ], 502);
            }

            $orderId = Str::upper(Str::random(10));
            $successful = (string) $providerResponse['statuscode'] === '100';

            $transaction = Transaction::create([
                'user_id' => $user->id,
                'team_id' => $teamContext['team']->id ?? null,
                'order_id' => $orderId,
                'email' => $email,
                'status' => $successful ? 'successful' : 'failed',
                'amount' => $gross,
                'discount_amount' => $promo['discount'],
                'promo_code' => $promo['valid'] ? $promo['code'] : null,
                'channel' => $payFromTeam ? 'team' : 'App',
                'type' => $plan->datasize.' '.$provider.' Data Top Up',
                'tracking' => $providerResponse['orderid'] ?? null,
                'customer' => $providerResponse['mobilenumber'] ?? $number,
                'paid_at' => now(),
            ]);

            if (isset($providerResponse['walletbalance'])) {
                ThirdWallet::query()->update([
                    'data' => $providerResponse['walletbalance'],
                    'data_date' => Carbon::now(),
                ]);
            }

            if (! $successful) {
                $health->recordFailure($primaryProvider, 'data', 'Provider returned status code '.$providerResponse['statuscode']);

                return response()->json([
                    'success' => false,
                    'message' => 'Data purchase failed',
                    'status' => 'failed',
                    'transaction' => $transaction,
                ], 422);
            }

            try {
                if ($payFromTeam && $teamContext) {
                    app(TeamWalletService::class)->debit(
                        $teamContext['team'],
                        $user,
                        $payable,
                        $provider.' Data Top Up',
                        $orderId,
                        ['service' => 'data']
                    );
                } else {
                    $user->wallet->decrement('current_balance', $payable);
                }
            } catch (\Throwable $exception) {
                Log::error('Data charge failed after delivery', [
                    'order_id' => $orderId,
                    'error' => $exception->getMessage(),
                ]);
            }

            if ($promo['valid']) {
                try {
                    app(CheckoutPromoService::class)->consume(
                        $promo['promo'],
                        $user,
                        'data',
                        $gross,
                        $promo['discount'],
                        $transaction,
                        $orderId
                    );
                } catch (\Throwable $exception) {
                    Log::warning('Data promo consume failed', [
                        'order_id' => $orderId,
                        'error' => $exception->getMessage(),
                    ]);
                }
            }

            try {
                Mail::to($email)->send(new Mailer([
                    'transact' => $orderId,
                    'network' => $provider,
                    'amount' => $gross,
                    'datasize' => $plan->datasize,
                    'validity' => $plan->validity ?? '30 Days',
                    'number' => $number,
                ], 'template.data', $provider.' Data Top Up Successful'));
            } catch (\Throwable $exception) {
                Log::warning('Data receipt email failed', [
                    'transaction_id' => $transaction->id,
                    'exception' => $exception::class,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data purchase completed',
                'status' => 'successful',
                'charged' => $payable,
                'discount' => $promo['discount'],
                'transaction' => $transaction,
            ]);
        } catch (ProviderUnavailableException $exception) {
            Log::warning('API data provider unavailable: '.$exception->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'The data provider is temporarily unavailable. No money was taken.',
            ], 503);
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            Log::error('API Data error: '.$exception->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Server error: '.$exception->getMessage(),
            ], 500);
        }
    }
}
