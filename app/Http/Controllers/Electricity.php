<?php

namespace App\Http\Controllers;

use App\Exceptions\ProviderUnavailableException;
use App\Mail\Mailer;
use App\Models\Electricity as Elect;
use App\Models\ThirdWallet;
use App\Models\Transaction;
use App\Services\CheckoutPromoService;
use App\Services\OperationalEventRecorder;
use App\Services\ProviderHealthService;
use App\Services\TeamWalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class Electricity extends Controller
{
    public function electvent(Request $request)
    {
        $meternumber = $request->input('meternumber');
        $serviceId = $request->input('service_id');

        $vent = getelect($meternumber, $serviceId);

        if ($vent) {
            return response()->json([
                'success' => true,
                'data' => $vent,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid meter number or service ID',
        ]);
    }

    public function processElectricity(Request $request, $electricselect, $meternumber, $electricamount, $meterMobileNumber, $electricemail, $meterid)
    {
        if (Auth::check() && Auth::user()->requiresKyc()) {
            return redirect()->to(route('account.profile').'#kyc')->with('error', 'Complete your KYC before transacting.');
        }

        try {
            if (session()->has('electricity_top_up_processed')) {
                session()->forget('electricity_top_up_processed');

                return redirect()->route('home');
            }

            $electricity = Elect::where('provider', $electricselect)->first();
            if (! $electricity) {
                return view('settle.servicesdown');
            }

            $provider = $electricity->service_id;
            $gross = (float) $electricamount;
            $service = 'electricity';

            if (! Auth::check()) {
                $metadata = [
                    'meternumber' => $meternumber,
                    'provider' => $provider,
                    'order_id' => Str::random(10),
                    'subject' => $electricity->provider.' Electricity Top Up',
                    'channel' => 'electricity',
                    'meter_email' => $electricemail,
                    'mobile' => $meterMobileNumber,
                    'meterid' => base64_decode($meterid),
                ];

                return redirectToPayment($gross, $electricemail, $metadata);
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
                        'backUrl' => url('/electricity?'.http_build_query($request->except(['pay_from', 'promo']))),
                        'backLabel' => 'Back to order',
                    ]);
                }

                if ($teamContext['status'] !== TeamWalletService::STATUS_OK) {
                    return view('settle.service-notice', [
                        'noticeTitle' => 'Team wallet unavailable',
                        'noticeMessage' => $teamContext['message'],
                        'noticeDetails' => [],
                        'backUrl' => url('/electricity?'.http_build_query($request->except(['pay_from', 'promo']))),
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

            session()->put('electricity_top_up_processed', true);

            $service_id = $electricity->service_id;
            $transcriptId = Str::random(10);
            $health = app(ProviderHealthService::class);
            $failover = config('tellar.provider_failover.electricity', []);
            $primaryProvider = $failover['primary'] ?? 'vtpass';

            $electric = $health->run(
                $primaryProvider,
                $service,
                fn () => payelect($service_id, $meternumber, $gross, $meterMobileNumber),
                $failover['fallback'] ?? null
            );

            if (! is_array($electric) || ! isset($electric['code'], $electric['content'])) {
                $health->recordFailure($primaryProvider, $service, 'Invalid electricity response');

                return view('settle.servicesdown');
            }

            $transactionData = $electric['content']['transactions'] ?? null;
            if (! isset($electric['code'], $transactionData['status'], $transactionData['transactionId'])) {
                $health->recordFailure($primaryProvider, $service, 'Incomplete electricity response');

                return view('settle.servicesdown');
            }

            $resultStatus = $this->electricityResultStatus($electric, $transactionData);
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'team_id' => $teamContext['team']->id ?? null,
                'order_id' => $transcriptId,
                'email' => $electricemail,
                'status' => $resultStatus,
                'amount' => $gross,
                'discount_amount' => $promo['discount'],
                'promo_code' => $promo['valid'] ? $promo['code'] : null,
                'channel' => $payFromTeam ? 'team' : 'web',
                'type' => $electricselect.' Electricity Top Up',
                'reference' => $transactionData['transactionId'],
                'customer' => $electric['customerNumber'] ?? $transactionData['unique_element'] ?? $meternumber,
                'paid_at' => now(),
            ]);

            try {
                $vtpass = getBalance();
                if (isset($vtpass['contents']['balance'])) {
                    ThirdWallet::query()->update([
                        'electricity' => $vtpass['contents']['balance'],
                        'electricity_date' => Carbon::now(),
                    ]);
                }
            } catch (\Throwable $exception) {
                Log::warning('Could not refresh VTpass balance', ['message' => $exception->getMessage()]);
            }

            $mailData = [
                'transact' => $transcriptId,
                'provider' => $transaction->type,
                'token' => $electric['token'] ?? 'N/A',
                'amount' => $gross,
                'date' => $transactionData['transaction_date']['date'] ?? now(),
            ];

            $successful = $resultStatus === 'delivered';
            $processing = $resultStatus === 'pending';

            if ($successful || $processing) {
                if ($teamContext && $teamContext['status'] === TeamWalletService::STATUS_OK) {
                    try {
                        app(TeamWalletService::class)->debit(
                            $teamContext['team'],
                            $user,
                            $payable,
                            $electricselect.' Electricity Top Up',
                            $transcriptId,
                            ['service' => $service]
                        );
                    } catch (\Throwable $exception) {
                        app(OperationalEventRecorder::class)->record(
                            'team.debit_failed',
                            'Electricity was delivered but the team wallet could not be charged.',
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

                Mail::to($electricemail)->send(new Mailer(
                    $mailData,
                    'template.electricity',
                    $electricselect.' Electricity Top Up '.($successful ? 'Successful' : 'Processing')
                ));

                session()->forget('electricity_top_up_processed');

                return $successful
                    ? view('settle.electricity-payment-success', compact('mailData', 'electricamount', 'transcriptId', 'meterMobileNumber', 'electricselect'))
                    : view('settle.electricity-payment-process', compact('mailData', 'electricamount', 'transcriptId', 'meterMobileNumber', 'electricselect'));
            }

            session()->forget('electricity_top_up_processed');
            $health->recordFailure(
                $primaryProvider,
                $service,
                'Provider returned status '.($transactionData['status'] ?? 'unknown')
            );
            Mail::to($electricemail)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

            return view('settle.electricity-payment-fail', compact('mailData', 'electricamount', 'transcriptId', 'meterMobileNumber', 'electricselect'));
        } catch (ProviderUnavailableException $exception) {
            session()->forget('electricity_top_up_processed');
            Log::warning('Electricity provider unavailable: '.$exception->getMessage());

            return view('settle.service-notice', [
                'noticeTitle' => 'Service temporarily unavailable',
                'noticeMessage' => 'The electricity provider is not responding right now. No money was taken from your wallet. Please try again in a few minutes.',
                'noticeDetails' => [],
                'backUrl' => url('/electricity'),
                'backLabel' => 'Try again',
            ]);
        } catch (\Exception $e) {
            session()->forget('electricity_top_up_processed');
            Log::error('Electricity processing error: '.$e->getMessage());

            return view('settle.servicesdown');
        }
    }

    public function getElectricityProviders()
    {
        $providers = Elect::query()
            ->select('provider', 'service_id', 'region')
            ->orderBy('provider')
            ->get()
            ->map(function (Elect $item) {
                return [
                    'provider' => $item->provider,
                    'service_id' => $item->service_id,
                    'region' => $item->region,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'Electricity providers retrieved successfully',
            'data' => $providers,
        ]);
    }

    public function apiElectricity(Request $request)
    {
        try {
            $validated = $request->validate([
                'meternumber' => 'required|string|max:64',
                'provider' => 'required|string|max:100',
                'amount' => 'required|numeric|min:1',
                'mobile' => 'required|string|max:32',
                'email' => 'required|email',
                'promo' => 'nullable|string|max:40',
                'pay_from_team' => 'nullable|boolean',
            ]);

            $meternumber = $validated['meternumber'];
            $electricselect = $validated['provider'];
            $electricamount = (float) $validated['amount'];
            $meterMobileNumber = $validated['mobile'];
            $electricemail = $validated['email'];

            $electricity = Elect::where('provider', $electricselect)->first();
            if (! $electricity) {
                return response()->json(['success' => false, 'message' => 'Service temporarily unavailable'], 503);
            }

            $token = $request->bearerToken();
            $user = null;
            if ($token) {
                $accessToken = PersonalAccessToken::findToken($token);
                if ($accessToken) {
                    $user = $accessToken->tokenable;
                }
            }

            if (! $user) {
                $metadata = [
                    'meternumber' => $meternumber,
                    'provider' => $electricity->service_id,
                    'order_id' => Str::upper(Str::random(10)),
                    'subject' => $electricity->provider.' Electricity Top Up',
                    'channel' => 'electricity',
                    'meter_email' => $electricemail,
                    'mobile' => $meterMobileNumber,
                    'meterid' => $meternumber,
                    'amount' => $electricamount,
                ];

                $payment = initializePaystackPayment($electricamount, $electricemail, $metadata);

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
                ]);
            }

            if ($user->requiresKyc()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Complete your KYC before transacting.',
                    'kyc_required' => true,
                    'redirect' => url('/account/profile#kyc'),
                ], 403);
            }

            $promo = app(CheckoutPromoService::class)->quote(
                $request->input('promo'),
                $user,
                'electricity',
                $electricamount
            );

            if ($request->filled('promo') && ! $promo['valid']) {
                return response()->json([
                    'success' => false,
                    'message' => $promo['message'],
                ], 422);
            }

            $payable = $promo['valid'] ? (float) $promo['payable'] : $electricamount;
            $payFromTeam = $request->boolean('pay_from_team');
            $teamContext = null;

            if ($payFromTeam) {
                $teamContext = app(TeamWalletService::class)->evaluate($user, $payable, 'electricity');

                if ($teamContext['status'] === TeamWalletService::STATUS_APPROVAL) {
                    $walletRequest = app(TeamWalletService::class)->createApprovalRequest(
                        $user,
                        $teamContext['team'],
                        'electricity',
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

            $electric = payelect($electricity->service_id, $meternumber, $electricamount, $meterMobileNumber);
            if (! is_array($electric) || ! isset(
                $electric['code'],
                $electric['content']['transactions']['status'],
                $electric['content']['transactions']['transactionId']
            )) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service temporarily unavailable. You have not been charged.',
                    'code' => 'service_unavailable',
                ], 502);
            }

            $transactionData = $electric['content']['transactions'];
            $resultStatus = $this->electricityResultStatus($electric, $transactionData);
            $transaction = DB::transaction(function () use (
                $user,
                $electricemail,
                $resultStatus,
                $electricamount,
                $electricselect,
                $transactionData,
                $electric,
                $meternumber,
                $teamContext,
                $payFromTeam,
                $promo,
                $payable
            ) {
                $transaction = Transaction::create([
                    'user_id' => $user->id,
                    'team_id' => $teamContext['team']->id ?? null,
                    'order_id' => Str::random(10),
                    'email' => $electricemail,
                    'status' => $resultStatus,
                    'amount' => $electricamount,
                    'discount_amount' => $promo['discount'],
                    'promo_code' => $promo['valid'] ? $promo['code'] : null,
                    'channel' => $payFromTeam ? 'team' : 'App',
                    'type' => $electricselect.' Electricity Top Up',
                    'reference' => $transactionData['transactionId'],
                    'customer' => $electric['customerNumber'] ?? $transactionData['unique_element'] ?? $meternumber,
                    'paid_at' => now(),
                ]);

                if (in_array($resultStatus, ['delivered', 'pending'], true)) {
                    if ($payFromTeam && $teamContext) {
                        app(TeamWalletService::class)->debit(
                            $teamContext['team'],
                            $user,
                            $payable,
                            $electricselect.' Electricity Top Up',
                            $transaction->order_id,
                            ['service' => 'electricity']
                        );
                    } else {
                        $user->wallet->decrement('current_balance', $payable);
                    }
                }

                return $transaction;
            });

            if ($promo['valid'] && in_array($resultStatus, ['delivered', 'pending'], true)) {
                try {
                    app(CheckoutPromoService::class)->consume(
                        $promo['promo'],
                        $user,
                        'electricity',
                        $electricamount,
                        $promo['discount'],
                        $transaction,
                        $transaction->order_id
                    );
                } catch (\Throwable $exception) {
                    Log::warning('Electricity promo consume failed', [
                        'order_id' => $transaction->order_id,
                        'error' => $exception->getMessage(),
                    ]);
                }
            }

            if ($resultStatus === 'pending') {
                return response()->json([
                    'success' => true,
                    'message' => 'Electricity purchase is processing',
                    'status' => $resultStatus,
                    'provider_status' => $transactionData['status'],
                    'transaction' => $transaction,
                ], 202);
            }

            if ($resultStatus === 'failed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Electricity purchase failed',
                    'status' => $resultStatus,
                    'provider_status' => $transactionData['status'],
                    'transaction' => $transaction,
                ], 422);
            }

            return response()->json([
                'success' => true,
                'message' => 'Electricity purchase completed',
                'status' => $resultStatus,
                'provider_status' => $transactionData['status'],
                'charged' => $payable,
                'discount' => $promo['discount'],
                'transaction' => $transaction,
            ]);
        } catch (\Exception $e) {
            Log::error('API Electricity error: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => 'Server error: '.$e->getMessage()], 500);
        }
    }

    private function electricityResultStatus(array $electric, array $transactionData): string
    {
        $code = (string) ($electric['code'] ?? '');
        $status = strtolower(trim((string) ($transactionData['status'] ?? '')));

        if ($code === '000' && $status === 'delivered') {
            return 'delivered';
        }

        if ($code === '099' && $status === 'pending') {
            return 'pending';
        }

        return 'failed';
    }
}
