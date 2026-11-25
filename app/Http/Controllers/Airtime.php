<?php

namespace App\Http\Controllers;

use App\Exceptions\ProviderUnavailableException;
use App\Models\Airtimeprice;
use App\Models\ThirdWallet;
use App\Models\Transaction;
use App\Services\CheckoutPromoService;
use App\Services\OperationalEventRecorder;
use App\Services\ProviderHealthService;
use App\Services\TeamWalletService;
use Carbon\Carbon;
use App\Mail\Mailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class Airtime extends Controller
{
    public function processAirtime(Request $request, $number, $network, $amount, $email)
    {
        if (Auth::check() && Auth::user()->requiresKyc()) {
            return redirect()->to(route('account.profile') . '#kyc')->with('error', 'Complete your KYC before transacting.');
        }

        try {
            if (session()->has('airtime_top_up_processed')) {
                session()->forget('airtime_top_up_processed');

                return redirect()->route('home');
            }

            $airtime = Airtimeprice::where('service_id', $network)->first();
            if (! $airtime) {
                return view('settle.servicesdown');
            }

            $provider = $airtime->network;
            $gross = (float) $amount;
            $service = 'airtime';

            if (! Auth::check()) {
                $metadata = [
                    'number' => $number,
                    'network' => $network,
                    'order_id' => Str::random(10),
                    'subject' => $provider . ' Airtime Top Up',
                    'channel' => 'airtime',
                    'amount' => $gross,
                ];

                return redirectToPayment($gross, $email, $metadata);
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
                        'noticeMessage' => $teamContext['message'] . ' The team owner has been notified.',
                        'noticeDetails' => [
                            'Request' => '#' . $walletRequest->id,
                            'Amount' => 'NGN ' . number_format($payable, 2),
                        ],
                        'backUrl' => url('/airtime?' . http_build_query($request->except(['pay_from', 'promo']))),
                        'backLabel' => 'Back to order',
                    ]);
                }

                if ($teamContext['status'] !== TeamWalletService::STATUS_OK) {
                    return view('settle.service-notice', [
                        'noticeTitle' => 'Team wallet unavailable',
                        'noticeMessage' => $teamContext['message'],
                        'noticeDetails' => [],
                        'backUrl' => url('/airtime?' . http_build_query($request->except(['pay_from', 'promo']))),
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

            $service_id = $airtime->service_id;
            $service_type = $airtime->service_type;
            $transcriptId = Str::random(10);
            $health = app(ProviderHealthService::class);
            $failover = config('tellar.provider_failover.airtime', []);
            $primaryProvider = $failover['primary'] ?? 'mobilenig';

            $airtimedata = $health->run(
                $primaryProvider,
                $service,
                fn () => dataArtime('phoneNumber', $number, $gross, $service_id, $service_type),
                $failover['fallback'] ?? null,
                fn () => vtpassAirtime($provider, $number, $gross)
            );

            Log::info('Airtime provider response received', ['status' => $airtimedata['details']['status'] ?? null]);

            if (! isset($airtimedata['details']['status'])) {
                $health->recordFailure($primaryProvider, $service, 'Invalid airtime response');

                return view('settle.servicesdown');
            }

            $deductionAmount = $payable * ($user->isAgent() ? 0.985 : 0.995);

            $transaction = Transaction::create([
                'user_id' => $user->id,
                'team_id' => $teamContext['team']->id ?? null,
                'order_id' => $transcriptId,
                'email' => $email,
                'status' => $airtimedata['details']['status'],
                'amount' => $gross,
                'discount_amount' => $promo['discount'],
                'promo_code' => $promo['valid'] ? $promo['code'] : null,
                'channel' => $payFromTeam ? 'team' : 'web',
                'type' => $provider . ' Airtime Top Up',
                'reference' => $airtimedata['details']['trans_id'] ?? null,
                'customer' => $airtimedata['details']['details']['phoneNumber'] ?? $number,
                'paid_at' => now(),
            ]);

            session()->put('airtime_top_up_processed', true);

            $airtimeBalance = airtimeBalance();
            if (isset($airtimeBalance['details']['balance'])) {
                ThirdWallet::query()->update([
                    'airtime' => $airtimeBalance['details']['balance'],
                    'airtime_date' => Carbon::now(),
                ]);
            }

            $mailData = [
                'transact' => $transcriptId,
                'network' => $provider,
                'amount' => $gross,
                'number' => $number,
            ];

            $successful = ($airtimedata['message'] ?? null) === 'success'
                && in_array($airtimedata['details']['status'], ['Approved', 'Processing'], true);

            if ($successful) {
                if ($teamContext && $teamContext['status'] === TeamWalletService::STATUS_OK) {
                    try {
                        app(TeamWalletService::class)->debit(
                            $teamContext['team'],
                            $user,
                            $deductionAmount,
                            $provider . ' Airtime Top Up',
                            $transcriptId,
                            ['service' => $service]
                        );
                    } catch (\Throwable $exception) {
                        app(OperationalEventRecorder::class)->record(
                            'team.debit_failed',
                            'Airtime was delivered but the team wallet could not be charged.',
                            [
                                'transaction_id' => $transaction->id,
                                'order_id' => $transcriptId,
                                'amount' => $deductionAmount,
                                'error' => $exception->getMessage(),
                            ],
                            'critical',
                            $user->id
                        );
                    }
                } else {
                    $user->wallet->decrement('current_balance', $deductionAmount);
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

                Mail::to($email)->send(new Mailer(
                    $mailData,
                    'template.airtime',
                    $provider . ' Airtime Top Up ' . ($airtimedata['details']['status'] === 'Approved' ? 'Successful' : 'Processing')
                ));

                session()->forget('airtime_top_up_processed');

                return $airtimedata['details']['status'] === 'Approved'
                    ? view('settle.airtime-payment-success', compact('airtimedata', 'amount', 'transcriptId', 'provider'))
                    : view('settle.airtime-payment-process', compact('airtimedata', 'amount', 'transcriptId', 'provider'));
            }

            session()->forget('airtime_top_up_processed');

            $health->recordFailure(
                $primaryProvider,
                $service,
                'Provider returned status ' . ($airtimedata['details']['status'] ?? 'unknown')
            );

            return view('settle.airtime-payment-fail', compact('airtimedata', 'amount', 'transcriptId', 'provider'));
        } catch (ProviderUnavailableException $exception) {
            session()->forget('airtime_top_up_processed');
            Log::warning('Airtime provider unavailable: ' . $exception->getMessage());

            return view('settle.service-notice', [
                'noticeTitle' => 'Service temporarily unavailable',
                'noticeMessage' => 'The airtime provider is not responding right now. No money was taken from your wallet. Please try again in a few minutes.',
                'noticeDetails' => [],
                'backUrl' => url('/airtime'),
                'backLabel' => 'Try again',
            ]);
        } catch (\Exception $e) {
            session()->forget('airtime_top_up_processed');
            Log::error('Airtime processing error: ' . $e->getMessage());

            return view('settle.servicesdown');
        }
    }

    public function apiAirtime(Request $request)
    {
        try {
            $request->validate([
                'number' => 'required|string|digits:11',
                'network' => 'required|string',
                'amount' => 'required|numeric|min:50',
                'email' => 'required|email',
                'promo' => 'nullable|string|max:40',
                'pay_from_team' => 'nullable|boolean',
            ]);

            $number = $request->input('number');
            $network = $request->input('network');
            $amount = $request->input('amount');
            $email = $request->input('email');

            $airtime = Airtimeprice::where('service_id', $network)->first();
            if (! $airtime) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service temporarily unavailable',
                ], 503);
            }

            $provider = $airtime->network;
            $service_id = $airtime->service_id;
            $service_type = $airtime->service_type;
            $orderId = Str::upper(Str::random(10));

            $token = $request->bearerToken();
            $user = null;

            if ($token) {
                $accessToken = PersonalAccessToken::findToken($token);
                if ($accessToken) {
                    $user = $accessToken->tokenable;
                }
            }

            if ($user) {
                if ($user->requiresKyc()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Complete your KYC before transacting.',
                        'kyc_required' => true,
                        'redirect' => url('/account/profile#kyc'),
                    ], 403);
                }

                $gross = (float) $amount;
                $promo = app(CheckoutPromoService::class)->quote(
                    $request->input('promo'),
                    $user,
                    'airtime',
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
                    $teamContext = app(TeamWalletService::class)->evaluate($user, $payable, 'airtime');

                    if ($teamContext['status'] === TeamWalletService::STATUS_APPROVAL) {
                        $walletRequest = app(TeamWalletService::class)->createApprovalRequest(
                            $user,
                            $teamContext['team'],
                            'airtime',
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
                        return response()->json([
                            'success' => false,
                            'message' => 'Wallet not found for this user',
                        ], 404);
                    }

                    if ((float) $wallet->current_balance < $payable) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Insufficient wallet balance',
                        ], 400);
                    }
                }

                $airtimedata = dataArtime('phoneNumber', $number, $gross, $service_id, $service_type);
                Log::info('Airtime provider response received', ['status' => $airtimedata['details']['status'] ?? null]);

                if (! isset($airtimedata['message']) || ! isset($airtimedata['details']['status'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Service temporarily unavailable. You have not been charged.',
                        'code' => 'service_unavailable',
                    ], 502);
                }

                $deductionAmount = $payable * ($user->isAgent() ? 0.985 : 0.995);

                $transaction = Transaction::create([
                    'user_id' => $user->id,
                    'team_id' => $teamContext['team']->id ?? null,
                    'order_id' => $orderId,
                    'email' => $email,
                    'status' => $airtimedata['details']['status'],
                    'amount' => $gross,
                    'discount_amount' => $promo['discount'],
                    'promo_code' => $promo['valid'] ? $promo['code'] : null,
                    'channel' => $payFromTeam ? 'team' : 'App',
                    'type' => $provider . ' Airtime Top Up',
                    'reference' => $airtimedata['details']['trans_id'] ?? null,
                    'customer' => $airtimedata['details']['details']['phoneNumber'] ?? $number,
                    'paid_at' => now(),
                ]);

                if ($airtimedata['message'] === 'success') {
                    try {
                        if ($payFromTeam && $teamContext) {
                            app(TeamWalletService::class)->debit(
                                $teamContext['team'],
                                $user,
                                $deductionAmount,
                                $provider.' Airtime Top Up',
                                $orderId,
                                ['service' => 'airtime']
                            );
                        } else {
                            $user->wallet->decrement('current_balance', $deductionAmount);
                        }
                    } catch (\Throwable $exception) {
                        Log::error('Airtime charge failed after delivery', [
                            'order_id' => $orderId,
                            'error' => $exception->getMessage(),
                        ]);
                    }

                    if ($promo['valid']) {
                        try {
                            app(CheckoutPromoService::class)->consume(
                                $promo['promo'],
                                $user,
                                'airtime',
                                $gross,
                                $promo['discount'],
                                $transaction,
                                $orderId
                            );
                        } catch (\Throwable $exception) {
                            Log::warning('Airtime promo consume failed', [
                                'order_id' => $orderId,
                                'error' => $exception->getMessage(),
                            ]);
                        }
                    }
                }

                $mailData = [
                    'transact' => $transaction->order_id,
                    'network' => $provider,
                    'amount' => $gross,
                    'number' => $number,
                ];
                Mail::to($email)->send(new Mailer($mailData, 'template.airtime', $provider . ' Airtime Purchase'));

                return response()->json([
                    'success' => true,
                    'message' => 'Airtime purchase successful via wallet',
                    'charged' => $deductionAmount,
                    'discount' => $promo['discount'],
                    'transaction' => $transaction,
                ], 200);
            }

            $metadata = [
                'number' => $number,
                'network' => $network,
                'order_id' => $orderId,
                'subject' => $provider . ' Airtime Top Up',
                'channel' => 'airtime',
                'amount' => (float) $amount,
            ];

            $payment = initializePaystackPayment((float) $amount, $email, $metadata);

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
            ], 200);
        } catch (\Exception $e) {
            Log::error('API Airtime error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage(),
            ], 500);
        }
    }
}
