<?php

namespace App\Http\Controllers;

use App\Mail\Mailer;
use App\Models\Airtimeprice;
use App\Models\DataDial;
use App\Models\Dataprice;
use App\Models\Electricity;
use App\Models\ThirdWallet;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Services\CheckoutPromoService;
use App\Services\ServiceOrderGuard;
use App\Services\TeamWalletService;
use App\Services\WalletCreditService;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Telegram\Bot\Laravel\Facades\Telegram;

class transactController extends Controller
{
    public function showOrder(Request $request, $type)
    {
        if ($type == 'airtime') {
            $number = $request->input('number');
            $network = $request->input('network');
            $amount = $request->input('amount');
            $email = $request->input('email');

            $airtimeNetworkName = Airtimeprice::where('service_id', $network)->value('network');

            if ($number == null || $network == null || $amount == null || $email == null) {
                return redirect()->back();
            }

            $promoQuote = app(CheckoutPromoService::class)->quote($request->input('promo'), Auth::user(), 'airtime', (float) $amount);
            $teamWallet = Auth::check()
                ? app(TeamWalletService::class)->evaluate(Auth::user(), (float) $promoQuote['payable'], 'airtime')
                : null;

            if (Auth::check() && (! $teamWallet || $teamWallet['status'] !== 'ok')) {
                $wallet = Auth::user()->wallet;
                if (! $wallet) {
                    $wallet = Auth::user()->wallet()->create([
                        'current_balance' => 0, 'previous_balance' => 0, 'first_deposit' => 0,
                        'last_deposit' => 0, 'last_withdrawal' => 0, 'total_deposits' => 0,
                        'total_withdrawals' => 0, 'total_earnings' => 0, 'total_balance' => 0,
                    ]);
                }
                if ((float) $wallet->current_balance < (float) $promoQuote['payable']) {
                    return view('settle.insufficient');
                }
            }

            return view('settle.airtime-order', compact('number', 'network', 'amount', 'email', 'airtimeNetworkName', 'promoQuote', 'teamWallet'));
        } elseif ($type == 'data') {
            $dataNumber = $request->input('datanumber', $request->input('datanumeber'));
            $dataNetworkValue = $request->input('datanetwork');
            $dataService = $request->input('dataservice');
            $dataAmount = $request->input('dataamount');
            $dataEmail = $request->input('dataemail');

            try {
                $decryptedNetwork = $dataNetworkValue ? Crypt::decrypt(urldecode($dataNetworkValue)) : null;
            } catch (\Throwable $exception) {
                $decryptedNetwork = $dataNetworkValue;
            }

            // Keep the plan code encrypted for the payment URL; Data::processData expects it encrypted.
            $dataNetwork = $decryptedNetwork !== null ? urlencode(Crypt::encrypt($decryptedNetwork)) : null;

            $dataNetworkName = Dataprice::where('service_id', $dataService)->value('network');
            $Dataquery = Dataprice::where('service_id', $dataService)->where('productCode', $decryptedNetwork)->first();
            if ($Dataquery) {
                $dataSize = $Dataquery->datasize.' '.$Dataquery->validity;
            } else {
                $dataSize = '30 Days Validity';
            }

            if ($dataNetwork == null || $dataNumber == null || $dataAmount == null || $dataEmail == null || $dataService == null) {
                return redirect()->back();
            }

            $promoQuote = app(CheckoutPromoService::class)->quote($request->input('promo'), Auth::user(), 'data', (float) $dataAmount);
            $teamWallet = Auth::check()
                ? app(TeamWalletService::class)->evaluate(Auth::user(), (float) $promoQuote['payable'], 'data')
                : null;

            if (Auth::check() && (! $teamWallet || $teamWallet['status'] !== 'ok')) {
                $wallet = Auth::user()->wallet;
                if (! $wallet) {
                    $wallet = Auth::user()->wallet()->create([
                        'current_balance' => 0, 'previous_balance' => 0, 'first_deposit' => 0,
                        'last_deposit' => 0, 'last_withdrawal' => 0, 'total_deposits' => 0,
                        'total_withdrawals' => 0, 'total_earnings' => 0, 'total_balance' => 0,
                    ]);
                }
                if ((float) $wallet->current_balance < (float) $promoQuote['payable']) {
                    return view('settle.insufficient');
                }
            }

            return view('settle.data-order', compact('dataNetwork', 'dataNumber', 'dataService', 'dataAmount', 'dataEmail', 'dataNetworkName', 'dataSize', 'promoQuote', 'teamWallet'));
        } elseif ($type == 'electricity') {
            $meternumber = $request->input('meterNumber');
            $electricamount = $request->input('electricamount');
            $electricemail = $request->input('electricemail');
            $meterid = $request->input('meterid');
            $meterMobileNumber = $request->input('meterMobileNumber');

            $electricdb = Electricity::where('service_id', $request->input('electricselect'))->first();

            if ($electricdb === null || $meternumber === null || $electricamount === null || $electricemail === null || $meterid === null || $meterMobileNumber === null) {
                return redirect()->back();
            }

            $electricselect = $electricdb->provider;
            $electricServiceId = $electricdb->service_id;

            $promoQuote = app(CheckoutPromoService::class)->quote($request->input('promo'), Auth::user(), 'electricity', (float) $electricamount);
            $teamWallet = Auth::check()
                ? app(TeamWalletService::class)->evaluate(Auth::user(), (float) $promoQuote['payable'], 'electricity')
                : null;

            if (Auth::check() && (! $teamWallet || $teamWallet['status'] !== 'ok')) {
                $wallet = Auth::user()->wallet;
                if (! $wallet) {
                    $wallet = Auth::user()->wallet()->create([
                        'current_balance' => 0, 'previous_balance' => 0, 'first_deposit' => 0,
                        'last_deposit' => 0, 'last_withdrawal' => 0, 'total_deposits' => 0,
                        'total_withdrawals' => 0, 'total_earnings' => 0, 'total_balance' => 0,
                    ]);
                }
                if ((float) $wallet->current_balance < (float) $promoQuote['payable']) {
                    return view('settle.insufficient');
                }
            }

            return view('settle.electricity-order', compact('electricselect', 'meternumber', 'electricamount', 'meterMobileNumber', 'electricemail', 'meterid', 'electricServiceId', 'promoQuote', 'teamWallet'));
        }

        return redirect()->back();
    }

    public function handleGatewayCallback(Request $request)
    {
        try {
            $trxref = $request->input('trxref');

            // Fetch payment data from Paystack
            $transactionDatas = verifyPaystackPayment($trxref);
            // $transactionDatas = $paystack->getPaymentData($trxref);
            // Log::info('Paystack response: ' . json_encode($transactionDatas));

            // Initialize transactionDetails as empty array to avoid undefined variable
            $transactionDetails = [];

            // Check if payment is successful
            if (isset($transactionDatas['data']['status']) && $transactionDatas['data']['status'] === 'success') {
                $transactionDetails = [
                    'order_id' => $transactionDatas['data']['metadata']['order_id'] ?? null,
                    'subject' => $transactionDatas['data']['metadata']['subject'] ?? null,
                    'transaction_date' => $transactionDatas['data']['paid_at'] ?? null,
                    'amount' => $transactionDatas['data']['amount'] / 100 ?? null,
                    'status' => $transactionDatas['data']['status'] ?? null,
                    'network' => $transactionDatas['data']['metadata']['network'] ?? null,
                    'service' => $transactionDatas['data']['metadata']['service_id'] ?? null,
                    'email' => $transactionDatas['data']['customer']['email'] ?? null,
                    'number' => $transactionDatas['data']['metadata']['number'] ?? null,
                    'reference' => $transactionDatas['data']['reference'] ?? null,
                    'customer_code' => $transactionDatas['data']['customer']['customer_code'] ?? null,
                    'pay_channel' => $transactionDatas['data']['channel'] ?? null,
                    'channel' => $transactionDatas['data']['metadata']['channel'] ?? null,
                    'meternumber' => $transactionDatas['data']['metadata']['meternumber'] ?? null,
                    'provider' => $transactionDatas['data']['metadata']['provider'] ?? null,
                    'mobile' => $transactionDatas['data']['metadata']['mobile'] ?? null,
                    'meterid' => $transactionDatas['data']['metadata']['meterid'] ?? null,
                    'meter_email' => $transactionDatas['data']['metadata']['meter_email'] ?? null,
                    'requested_amount' => $transactionDatas['data']['metadata']['amount'] ?? null,
                ];

                $order_id = $transactionDetails['order_id'];

                // Ensure the order_id does not already exist
                if (! Transaction::where('order_id', $order_id)->exists()) {
                    if (($transactionDetails['channel'] ?? null) !== 'wallet'
                        && ! app(ServiceOrderGuard::class)->claim('paystack', $order_id)) {
                        return view('settle.payment-pending', compact('transactionDetails'));
                    }
                    $transactionData = [
                        'order_id' => $order_id,
                        'email' => $transactionDetails['email'],
                        'status' => $transactionDetails['status'],
                        'amount' => $transactionDetails['amount'],
                        'channel' => 'web',
                        'type' => 'Card/'.$transactionDetails['subject'],
                        'reference' => $transactionDetails['reference'],
                        'customer' => $transactionDetails['customer_code'],
                        'paid_at' => $transactionDetails['transaction_date'],
                        'network' => $transactionDetails['network'],
                        'number' => $transactionDetails['number'],
                    ];

                    // Process based on the pay_channel and metadata channel
                    if ($transactionDetails['pay_channel'] == 'card') {
                        $metadataChannel = $transactionDetails['channel'];

                        if ($metadataChannel == 'wallet' && ! empty($transactionDetails['email'])) {
                            // Wallet top-up. The payer may be on the mobile app,
                            // so identify the account by the verified email in the
                            // Paystack payload instead of relying on a web session.
                            $user = User::where('email', $transactionDetails['email'])->first();

                            if (! $user) {
                                Log::warning('Wallet top-up callback had no matching user', [
                                    'order_id' => $order_id,
                                    'email' => $transactionDetails['email'],
                                ]);

                                return view('settle.payment-pending', compact('transactionDetails'));
                            }

                            // Mobile top-ups carry the requested wallet amount in
                            // metadata; the gateway total may include a fee.
                            $creditAmount = (float) ($transactionDatas['data']['metadata']['wallet_amount'] ?? $transactionData['amount']);

                            $mailData = [
                                'transact' => $order_id,
                                'amount' => $creditAmount,
                                'fname' => $user->fName,
                                'lname' => $user->lName,
                            ];

                            app(WalletCreditService::class)->credit('paystack', (string) $transactionDetails['reference'], $user, $creditAmount, [
                                'order_id' => $order_id,
                                'status' => 'success',
                                'channel' => 'web',
                                'type' => 'Wallet Top Up',
                                'customer' => $transactionDetails['customer_code'] ?? $user->number,
                                'paid_at' => $transactionDetails['transaction_date'],
                            ]);

                            try {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.wallet', 'Wallet Top Up Successful'));
                            } catch (\Throwable $exception) {
                                Log::warning('Wallet top-up receipt email failed', [
                                    'order_id' => $order_id,
                                    'exception' => $exception::class,
                                ]);
                            }

                            return view('settle.payment-success', compact('transactionDetails'));
                        } elseif ($metadataChannel == 'data') {
                            // Data purchase
                            $dataprice = Dataprice::where('service_id', $transactionDetails['service'])->where('productCode', $transactionDetails['network'])->first();

                            if ($dataprice) {
                                $mailData = [
                                    'transact' => $order_id,
                                    'network' => $dataprice->network,
                                    'amount' => $transactionData['amount'],
                                    'datasize' => $dataprice->datasize,
                                    'validity' => $dataprice->validity,
                                    'number' => $transactionDetails['number'],
                                ];

                                $service_id = $dataprice->service_id;
                                $requestType = $dataprice->requestType;
                                $originalAmount = $dataprice->originalPrice;

                                // $data = dataArtime("beneficiary", $transactionDetails['number'], $transactionDetails['network'], $originalAmount, $service_id, $requestType);
                                $data = getdata($transactionDetails['service'], $transactionDetails['network'], $transactionDetails['number']);

                                if (! $data || ! isset($data['statuscode'])) {
                                    if (isset($data['error']) && str_contains($data['error'], 'cURL error 28')) {
                                        Log::error('Transaction failed due to timeout', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);

                                        // Mark transaction as failed due to timeout
                                        $transactionData['status'] = 'failure';

                                        // Send failure notification
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Service Down'));

                                        // Refund user
                                        $refund = refundUser($transactionDetails['reference']);
                                        if ($refund) {
                                            $transactionData['status'] = 'Refunded';
                                            $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                            Transaction::create($transactionData);

                                            // Get user data for refund email
                                            $user = User::where('email', $transactionDetails['email'])->first();

                                            // Create refund mail data with user information
                                            $refundMailData = [
                                                'transact' => $order_id ?? null,
                                                'network' => $mailData['network'] ?? null,
                                                'datasize' => $mailData['datasize'] ?? null,
                                                'amount' => $transactionData['amount'] ?? null,
                                                'fname' => $user->fName ?? 'Dear',
                                                'lname' => $user->lName ?? 'Customer',
                                                'email' => $transactionDetails['email'] ?? null,
                                            ];
                                            Mail::to($transactionDetails['email'])->send(new Mailer($refundMailData, 'template.refund', $mailData['datasize'].' '.$mailData['network'].' Refund Successful'));
                                        } else {
                                            Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                        }

                                        return view('settle.servicesdown');
                                    }

                                    Log::error('Data transaction failed', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);
                                    $transactionData['status'] = 'failure';
                                } elseif ($data['statuscode'] == '100') {
                                    $transactionData['status'] = 'Processing';
                                    $transactionData['tracking'] = $data['orderid'] ?? null;
                                } else {
                                    $transactionData['status'] = 'failure';
                                    $transactionData['tracking'] = $data['orderid'] ?? null;
                                }

                                Transaction::create($transactionData);

                                // Update third-party wallet balance
                                if (isset($data['walletbalance'])) {
                                    ThirdWallet::query()->update([
                                        'data' => $data['walletbalance'],
                                        'data_date' => Carbon::now(),
                                    ]);
                                }

                                if ($transactionData['status'] == 'Processing') {
                                    Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.data', $mailData['network'].' Data Top Up Successful'));

                                    return view('settle.payment-success', compact('transactionDetails'));
                                } else {
                                    // Send a failure notification email
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                    // Refund the user and notify them
                                    $refund = refundUser($transactionDetails['reference']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);

                                        // Get user data for refund email
                                        $user = User::where('email', $transactionDetails['email'])->first();

                                        // Create refund mail data with user information
                                        $refundMailData = [
                                            'transact' => $order_id ?? null,
                                            'network' => $mailData['network'] ?? null,
                                            'datasize' => $mailData['datasize'] ?? null,
                                            'amount' => $transactionData['amount'] ?? null,
                                            'fname' => $user->fName ?? 'Dear',
                                            'lname' => $user->lName ?? 'Customer',
                                            'email' => $transactionDetails['email'] ?? null,
                                        ];
                                        Mail::to($transactionDetails['email'])->send(new Mailer($refundMailData, 'template.refund', $mailData['datasize'].' '.$mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    // Show payment failure view
                                    return view('settle.servicesdown');
                                }
                            }
                        } elseif ($metadataChannel == 'airtime') {
                            // Airtime top-up
                            $airtime = Airtimeprice::where('service_id', $transactionDetails['network'])->first();

                            if ($airtime) {
                                $mailData = [
                                    'transact' => $order_id,
                                    'network' => $airtime->network,
                                    'amount' => $transactionData['amount'],
                                    'number' => $transactionDetails['number'],
                                ];

                                $service_id = $airtime->service_id;
                                $service_type = $airtime->service_type;
                                $airtimeAmount = (float) ($transactionDetails['requested_amount'] ?? $transactionData['amount']);

                                $airtimedata = dataArtime('phoneNumber', $transactionDetails['number'], $airtimeAmount, $service_id, $service_type);

                                if ($airtimedata['message'] == 'success' && $airtimedata['details']['status']) {
                                    $transactionData['status'] = 'Approved';
                                } elseif ($airtimedata['message'] == 'success' && ! $airtimedata['details']['status']) {
                                    $transactionData['status'] = 'Processing';
                                } else {
                                    $transactionData['status'] = 'failure';
                                }

                                Transaction::create($transactionData);

                                $airtimeBalance = airtimeBalance();

                                // Update third-party wallet balance
                                if (isset($airtimeBalance['details']['balance'])) {
                                    ThirdWallet::query()->update([
                                        'airtime' => $airtimeBalance['details']['balance'],
                                        'airtime_date' => Carbon::now(),
                                    ]);
                                }

                                if ($transactionData['status'] == 'Approved') {
                                    Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.airtime', $mailData['network'].' Airtime Top Up Successful'));

                                    return view('settle.payment-success', compact('transactionDetails'));
                                } elseif ($transactionData['status'] == 'Processing') {
                                    Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.airtime', $mailData['network'].' Airtime Top Up Processing'));

                                    return view('settle.payment-pending', compact('transactionDetails'));
                                } else {
                                    // Send a failure notification email
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                    // Refund the user and notify them
                                    $refund = refundUser($transactionDetails['reference']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);

                                        // Get user data for refund email
                                        $user = User::where('email', $transactionDetails['email'])->first();

                                        // Create refund mail data with user information
                                        $refundMailData = [
                                            'transact' => $order_id ?? null,
                                            'network' => $mailData['network'] ?? null,
                                            'amount' => $transactionData['amount'] ?? null,
                                            'fname' => $user->fName ?? 'Dear',
                                            'lname' => $user->lName ?? 'Customer',
                                            'email' => $transactionDetails['email'] ?? null,
                                        ];
                                        Mail::to($transactionDetails['email'])->send(new Mailer($refundMailData, 'template.refund', $mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    // Show payment failure view
                                    return view('settle.servicesdown');
                                }
                            }
                        } elseif ($metadataChannel == 'electricity') {
                            $electricity = Electricity::where('service_id', $transactionDetails['provider'])->first();

                            if ($electricity) {
                                $mailData = [
                                    'transact' => $order_id,
                                    'network' => $electricity->provider,
                                    'amount' => $transactionData['amount'],
                                    'meternumber' => $transactionDetails['meternumber'],
                                ];
                                $transcriptId = Str::random(10);

                                $electricAmount = (float) ($transactionDetails['requested_amount'] ?? $transactionData['amount']);
                                $electricitydata = payelect($transactionDetails['provider'], $transactionDetails['meternumber'], $electricAmount, $transactionDetails['mobile']);

                                if (isset($electricitydata['code']) && in_array((string) $electricitydata['code'], ['000', '099'], true) && is_array($electricitydata['content'] ?? null) && isset($electricitydata['content']['transactions']['status'])) {
                                    if ($electricitydata['code'] == '000' && $electricitydata['content']['transactions']['status']) {
                                        $transactionData['status'] = 'Approved';
                                    } elseif ((string) $electricitydata['code'] === '099') {
                                        $transactionData['status'] = 'Processing';
                                    } else {
                                        $transactionData['status'] = 'failure';
                                    }

                                    Transaction::create($transactionData);

                                    $vtpass = getBalance();
                                    ThirdWallet::query()->update([
                                        'electricity' => $vtpass['contents']['balance'],
                                        'electricity_date' => Carbon::now(),
                                    ]);

                                    $mailData = [
                                        'transact' => $order_id,
                                        'provider' => $electricity->provider,
                                        'token' => $electricitydata['token'] ?? null,
                                        'amount' => $transactionData['amount'],
                                    ];

                                    if ($transactionData['status'] == 'Approved') {
                                        Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'].' Electricity Top Up Successful'));

                                        return view('settle.payment-success', compact('transactionDetails'));
                                    } elseif ($transactionData['status'] == 'Processing') {
                                        Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'].' Electricity Top Up Processing'));

                                        return view('settle.payment-pending', compact('transactionDetails'));
                                    } else {
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                        return view('settle.payment-failure', compact('transactionDetails'));
                                    }
                                } else {
                                    // Send a failure notification email
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                    // Refund the user and notify them
                                    $refund = refundUser($transactionDetails['reference']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);

                                        // Get user data for refund email
                                        $user = User::where('email', $transactionDetails['email'])->first();

                                        // Create refund mail data with user information
                                        $refundMailData = [
                                            'transact' => $order_id ?? null,
                                            'network' => $mailData['network'] ?? null,
                                            'amount' => $transactionData['amount'] ?? null,
                                            'fname' => $user->fName ?? 'Dear',
                                            'lname' => $user->lName ?? 'Customer',
                                            'email' => $transactionDetails['email'] ?? null,
                                        ];
                                        Mail::to($transactionDetails['email'])->send(new Mailer($refundMailData, 'template.refund', ($mailData['network'] ?? 'Transaction').' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    // Show payment failure view
                                    return view('settle.servicesdown');
                                }
                            }
                        }
                    }
                } else {
                    // Handle duplicate transactions
                    $existingPayment = Transaction::where('order_id', $order_id)->first();
                    $existingStatus = strtolower(trim((string) ($existingPayment?->status ?? '')));
                    if (in_array($existingStatus, ['failed', 'failure', 'cancelled', 'canceled', 'refunded', 'reversed'], true)) {
                        return view('settle.payment-failure', compact('transactionDetails'));
                    } elseif (in_array($existingStatus, ['pending', 'processing', 'initiated', 'onhold', 'on hold'], true)
                        || ! in_array($existingStatus, ['success', 'successful', 'approved', 'completed', 'delivered'], true)) {
                        return view('settle.payment-pending', compact('transactionDetails'));
                    } else {
                        return view('settle.payment-success', compact('transactionDetails'));
                    }
                }
            } else {
                // Payment failed - create basic transaction details for display
                $transactionDetails = [
                    'status' => 'failed',
                    'reference' => $trxref,
                    'amount' => 0,
                    'order_id' => null,
                    'subject' => 'Payment Failed',
                    'email' => $transactionDatas['data']['customer']['email'] ?? null,
                ];

                return view('settle.payment-failure', compact('transactionDetails'));
            }

            // If we get here without returning, something went wrong
            return view('settle.payment-failure', compact('transactionDetails'));
        } catch (\Exception $e) {
            Log::error('Error in handleGatewayCallback: '.$e->getMessage());

            // Create basic transaction details for error case
            $errorDetails = [
                'status' => 'error',
                'reference' => $request->input('trxref') ?? 'unknown',
                'error_message' => $e->getMessage(),
            ];

            return view('settle.servicesdown', compact('errorDetails'));
        }
    }

    public function showStatus()
    {
        // A public feed of the newest activity. The view masks identifiers so
        // guests can see the feed without exposing customer contact details.
        $liveTransactions = Transaction::query()
            ->latest('created_at')
            ->limit(25)
            ->get(['id', 'order_id', 'type', 'amount', 'status', 'channel', 'reference', 'created_at']);

        $recentTransactions = collect();
        if (Auth::check()) {
            $user = Auth::user();
            $recentTransactions = Transaction::query()
                ->with('events')
                ->where(function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                    if (! empty($user->email)) {
                        $query->orWhere(function ($legacy) use ($user) {
                            $legacy->where('user_id', 0)->where('email', $user->email);
                        });
                    }
                })
                ->latest('created_at')
                ->limit(20)
                ->get();
        }

        return view('transact.index', compact('liveTransactions', 'recentTransactions'));
    }

    public function statusSearch(Request $request)
    {
        $request->validate(
            ['transid' => 'required|string|max:190'],
            [
                'transid.required' => 'Transaction ID or reference is required',
                'transid.string' => 'Transaction ID or reference is required',
            ]
        );

        $query = trim((string) $request->input('transid'));

        $transactions = Transaction::with('events')
            ->where(function ($q) use ($query) {
                $q->where('order_id', $query)
                    ->orWhere('reference', $query)
                    ->orWhere('email', $query)
                    ->orWhere('customer', $query);
            })
            ->latest('created_at')
            ->limit(100)
            ->get();

        return view('transact.details', compact('transactions', 'query'));
    }

    public function apiTransactionLookup(Request $request)
    {
        $request->validate([
            'query' => ['required', 'string', 'max:190'],
        ]);

        $query = trim((string) $request->input('query'));

        $transactions = Transaction::query()
            ->where(function ($builder) use ($query) {
                $builder->where('order_id', $query)
                    ->orWhere('reference', $query);
            })
            ->latest('created_at')
            ->limit(100)
            ->get(['id', 'order_id', 'type', 'amount', 'status', 'created_at', 'reference']);

        return response()->json([
            'success' => true,
            'count' => $transactions->count(),
            'transactions' => $transactions,
        ]);
    }

    public function apiTransactionDetails(Request $request, int $id)
    {
        $transaction = $this->ownedTransaction($request, $id);

        if (! $transaction) {
            return response()->json(['success' => false, 'message' => 'Transaction not found.'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Transaction retrieved successfully',
            'data' => [
                'id' => $transaction->id,
                'order_id' => $transaction->order_id,
                'type' => $transaction->type,
                'status' => $transaction->status,
                'amount' => (float) $transaction->amount,
                'discount_amount' => (float) ($transaction->discount_amount ?? 0),
                'promo_code' => $transaction->promo_code,
                'channel' => $transaction->channel,
                'reference' => $transaction->reference,
                'tracking' => $transaction->tracking,
                'customer' => $transaction->customer,
                'email' => $transaction->email,
                'team_id' => $transaction->team_id,
                'paid_at' => $transaction->paid_at instanceof \DateTimeInterface
                    ? $transaction->paid_at->toIso8601String()
                    : $transaction->paid_at,
                'created_at' => $transaction->created_at?->toIso8601String(),
            ],
        ]);
    }

    public function apiRepeatPurchase(Request $request, int $id)
    {
        $transaction = $this->ownedTransaction($request, $id);

        if (! $transaction) {
            return response()->json(['success' => false, 'message' => 'Transaction not found.'], 404);
        }

        $type = strtolower((string) $transaction->type);
        $service = str_contains($type, 'datapin')
            || str_contains($type, 'esim')
            || str_contains($type, 'wallet')
            || str_contains($type, 'promo')
            ? null
            : (str_contains($type, 'electricity')
                ? 'electricity'
                : (str_contains($type, 'airtime') ? 'airtime' : (str_contains($type, 'data') ? 'data' : null)));

        if ($service === null) {
            return response()->json([
                'success' => false,
                'message' => 'This transaction cannot be repeated.',
            ], 422);
        }

        if (empty($transaction->customer)) {
            return response()->json([
                'success' => false,
                'message' => 'This transaction has no saved recipient.',
            ], 422);
        }

        $provider = null;

        if ($service === 'electricity') {
            $provider = trim((string) preg_replace('/\s*electricity top up.*$/i', '', (string) $transaction->type));
        } elseif ($service === 'airtime') {
            $provider = trim((string) preg_replace('/\s*airtime top up.*$/i', '', (string) $transaction->type));
        } else {
            foreach (['MTN', 'GLO', 'Airtel', '9 Mobile', '9mobile'] as $network) {
                if (stripos((string) $transaction->type, $network) !== false) {
                    $provider = $network;
                    break;
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Recipient loaded. Choose the plan and confirm the purchase.',
            'data' => [
                'service' => $service,
                'recipient' => $transaction->customer,
                'provider' => $provider,
                'amount' => (float) $transaction->amount,
                'type' => $transaction->type,
            ],
        ]);
    }

    public function apiWalletStatement(Request $request)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:200'],
        ]);

        $user = $request->user();

        $base = Transaction::query()
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id);
                if (! empty($user->email)) {
                    $query->orWhere(fn ($legacy) => $legacy->where('user_id', 0)->where('email', $user->email));
                }
            })
            ->when($validated['from'] ?? null, fn ($query, $from) => $query->whereDate('created_at', '>=', $from))
            ->when($validated['to'] ?? null, fn ($query, $to) => $query->whereDate('created_at', '<=', $to));

        $perPage = max(1, min(100, (int) ($validated['per_page'] ?? 30)));
        $page = max(1, (int) ($validated['page'] ?? 1));

        $paginator = (clone $base)
            ->latest('created_at')
            ->paginate($perPage, ['*'], 'page', $page);

        $transactions = collect($paginator->items())
            ->map(function (Transaction $transaction) {
                $type = strtolower((string) $transaction->type);
                $credit = str_contains($type, 'wallet top up')
                    || str_contains($type, 'refund')
                    || str_contains($type, 'bonus')
                    || str_contains($type, 'cashback')
                    || str_contains($type, 'earning')
                    || str_contains($type, 'referral')
                    || str_contains($type, 'credit');

                return [
                    'id' => $transaction->id,
                    'order_id' => $transaction->order_id,
                    'type' => $transaction->type,
                    'status' => $transaction->status,
                    'amount' => (float) $transaction->amount,
                    'direction' => $credit ? 'credit' : 'debit',
                    'channel' => $transaction->channel,
                    'reference' => $transaction->reference,
                    'created_at' => $transaction->created_at?->toIso8601String(),
                ];
            })
            ->values();

        // Summary covers the whole filtered range, not just the current page.
        $all = (clone $base)->get(['type', 'amount']);
        $creditTotal = 0.0;
        $debitTotal = 0.0;

        foreach ($all as $transaction) {
            $type = strtolower((string) $transaction->type);
            $credit = str_contains($type, 'wallet top up')
                || str_contains($type, 'refund')
                || str_contains($type, 'bonus')
                || str_contains($type, 'cashback')
                || str_contains($type, 'earning')
                || str_contains($type, 'referral')
                || str_contains($type, 'credit');

            if ($credit) {
                $creditTotal += (float) $transaction->amount;
            } else {
                $debitTotal += (float) $transaction->amount;
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Wallet statement retrieved successfully',
            'count' => $paginator->total(),
            'page' => $paginator->currentPage(),
            'per_page' => $paginator->perPage(),
            'summary' => [
                'credits' => (float) $creditTotal,
                'debits' => (float) $debitTotal,
            ],
            'transactions' => $transactions,
        ]);
    }

    private function ownedTransaction(Request $request, int $id): ?Transaction
    {
        $user = $request->user();

        return Transaction::whereKey($id)
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id);
                if (! empty($user->email)) {
                    $query->orWhere(fn ($legacy) => $legacy->where('user_id', 0)->where('email', $user->email));
                }
            })
            ->first();
    }

    public function apiTransactions(Request $request)
    {
        $request->validate(
            [
                'transid' => 'nullable|string',
                'query' => 'nullable|string',
                'page' => 'nullable|integer|min:1',
                'limit' => 'nullable|integer|min:1|max:100',
            ],
            [
                'transid.string' => 'Transaction ID must be a string.',
                'query.string' => 'Search term must be a string.',
            ]
        );

        $query = trim((string) ($request->input('query') ?? $request->input('transid')));
        $transactions = $request->user()->transactions();

        if ($query !== '') {
            $transactions->where(function ($builder) use ($query) {
                $builder->where('reference', $query)
                    ->orWhere('order_id', $query)
                    ->orWhere('email', $query)
                    ->orWhere('customer', $query);
            });
        }

        $perPage = max(1, min(100, (int) $request->input('limit', 20)));
        $page = max(1, (int) $request->input('page', 1));

        $paginator = $transactions
            ->select('id', 'order_id', 'type', 'amount', 'status', 'created_at')
            ->latest()
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'count' => $paginator->total(),
            'page' => $paginator->currentPage(),
            'per_page' => $paginator->perPage(),
            'transactions' => $paginator->items(),
        ]);
    }

    public function insufficient()
    {
        return view('settle.insufficient');
    }

    public function insufficientFund(Request $request)
    {
        $request->validate([
            'topUpAmount' => 'required|numeric',
        ], [
            'topUpAmount.required' => 'Top up amount is required',
            'topUpAmount.numeric' => 'Top up amount is required',
        ]);

        $amount = $request->input('topUpAmount');
        $email = Auth::user()->email;
        $metadata = [
            'order_id' => Str::random(10),
            'subject' => 'Wallet Top Up',
            'channel' => 'wallet',
        ];

        return redirectToPayment($amount, $email, $metadata);
        // return redirect(gtBank($amount, $email, $metadata));
    }

    public function webHandle(Request $request)
    {
        try {
            // Only a POST request with Paystack signature header gets our attention
            if ($request->method() !== 'POST' || ! $request->hasHeader('X-Paystack-Signature')) {
                return response()->json(['message' => 'Invalid request'], 400);
            }

            // Retrieve the request's body
            $input = $request->getContent();
            $whatsAppService = app(WhatsAppService::class);

            // Define Paystack secret key
            $paystackSecretKey = config('services.paystack.secret_key'); // Make sure to set your secret key in config/services.php

            // Validate event to avoid timing attack
            $signature = (string) $request->header('X-Paystack-Signature', '');
            if (! is_string($paystackSecretKey) || $paystackSecretKey === ''
                || ! hash_equals(hash_hmac('sha512', $input, $paystackSecretKey), $signature)) {
                return response()->json(['message' => 'Invalid signature'], 403);
            }

            // Parse event (which is JSON string) as object
            $event = json_decode($input);
            if (! is_object($event)) {
                return response()->json(['message' => 'Invalid webhook payload'], 400);
            }

            // Check if the event type is 'charge.success'
            if (($event->event ?? null) === 'charge.success') {
                // Perform actions specific to 'charge.success' event
                // For example, you can retrieve information about the payment
                $payload = $event->data ?? null;

                if (! is_object($payload)
                    || ! is_numeric($payload->amount ?? null)
                    || empty($payload->reference)
                    || ($payload->status ?? null) !== 'success') {
                    return response()->json(['message' => 'Invalid payment event'], 400);
                }

                $transactionDetails = [
                    'order_id' => $payload->metadata->order_id ?? null,
                    'subject' => $payload->metadata->subject ?? null,
                    'transaction_date' => $payload->paid_at ?? null,
                    'amount' => $payload->amount / 100 ?? null,
                    'email' => $payload->customer->email ?? null,
                    'reference' => $payload->reference ?? null,
                    'status' => $payload->status ?? null,
                    'customer' => $payload->customer->customer_code ?? null,
                    'pay_channel' => $payload->channel ?? null,
                    'channel' => $payload->metadata->channel ?? null,
                    'network' => $payload->metadata->network ?? null,
                    'service' => $payload->metadata->service_id ?? null,
                    'number' => $payload->metadata->number ?? null,
                    'meternumber' => $payload->metadata->meternumber ?? null,
                    'provider' => $payload->metadata->provider ?? null,
                    'meter_email' => $payload->metadata->meter_email ?? null,
                    'mobile' => $payload->metadata->mobile ?? null,
                    'meterid' => $payload->metadata->meterid ?? null,
                ];

                if (($transactionDetails['channel'] ?? null) !== 'wallet'
                    && ! in_array($transactionDetails['pay_channel'] ?? null, ['dedicated_nuban', 'virtual-account', 'wallet'], true)
                    && ! app(ServiceOrderGuard::class)->claim('paystack', $transactionDetails['order_id'] ?? null)) {
                    return response()->json(['status' => 'duplicate_or_unclaimable_order'], 200);
                }

                // Find user by email
                $user = User::where('email', $transactionDetails['email'])->first();

                // Check if user exists
                if ($user && $transactionDetails['pay_channel'] === 'dedicated_nuban') {
                    // Check if the transaction has already been processed
                    $existingTransaction = Transaction::where('reference', $transactionDetails['reference'])->first();

                    if (! $existingTransaction) {
                        $transactionId = Str::upper(Str::random(12));
                        app(WalletCreditService::class)->credit('paystack', (string) $transactionDetails['reference'], $user, (float) $transactionDetails['amount'], [
                            'order_id' => $transactionId,
                            'status' => 'success',
                            'channel' => 'Bank Transfer',
                            'type' => 'Bank Transfer',
                            'customer' => $transactionDetails['customer'] ?? $user->number,
                            'paid_at' => $transactionDetails['transaction_date'],
                        ]);

                        // Prepare data for email
                        $mailData = [
                            'fName' => $user->fName,
                            'lName' => $user->lName,
                            'transact' => $transactionId,
                            'amount' => $transactionDetails['amount'],
                        ];

                        // Send notification
                        Mail::to($user->email)->send(new Mailer($mailData, 'template.transact', 'Transfer Successfully Completed'));

                        // Send WhatsApp message
                        $whatsAppMessage = view('template.whatsapp.transfer', compact('mailData'))->render();
                        $whatsAppService->whatsApp($user->whatsappNumber, $whatsAppMessage);

                        // Send Telegram message if the user has a telegram_id
                        if ($user && $user->telegram_id) {
                            $telegramMessage = view('template.telegram.transfer', compact('mailData'))->render();
                            Telegram::sendMessage([
                                'chat_id' => $user->telegram_id,
                                'text' => $telegramMessage,
                            ]);
                        }
                    }
                } elseif ($transactionDetails['pay_channel'] === 'bank_transfer') {
                    $existingTransaction = Transaction::where('reference', $transactionDetails['reference'])->first();

                    $transactionData = [
                        'order_id' => $transactionDetails['order_id'],
                        'email' => $transactionDetails['email'],
                        'status' => $transactionDetails['status'],
                        'amount' => $transactionDetails['amount'],
                        'channel' => 'Dynamic Virtual Account',
                        'type' => 'Bank Transfer'.'/'.$transactionDetails['subject'],
                        'reference' => $transactionDetails['reference'],
                        'customer' => $transactionDetails['customer'],
                        'paid_at' => $transactionDetails['transaction_date'],
                    ];

                    if (! $existingTransaction) {
                        if ($transactionDetails['channel'] === 'data') {
                            // Data channel logic
                            $dataprice = Dataprice::where('service_id', $transactionDetails['service'])->where('productCode', $transactionDetails['network'])->first();

                            // Proceed with data logic...
                            if ($dataprice) {
                                $mailData = [
                                    'transact' => $transactionData['order_id'],
                                    'network' => $dataprice->network,
                                    'amount' => $transactionData['amount'],
                                    'datasize' => $dataprice->datasize,
                                    'validity' => $dataprice->validity,
                                    'number' => $transactionDetails['number'],
                                ];

                                $service_id = $dataprice->service_id;
                                $requestType = $dataprice->requestType;
                                $originalAmount = $dataprice->originalPrice;

                                // $data = dataArtime("beneficiary", $transactionDetails['number'], $transactionDetails['network'], $originalAmount, $service_id, $requestType);
                                $data = getdata($transactionDetails['service'], $transactionDetails['network'], $transactionDetails['number']);

                                // if ($data['message'] == 'success' && $data['details']['status']) {
                                //     $transactionData['status'] = 'Approved';
                                // } elseif ($data['message'] == 'success' && !$data['details']['status']) {
                                //     $transactionData['status'] = 'Processing';
                                // } else {
                                //     $transactionData['status'] = 'failure';
                                // }
                                // if (!$data || !isset($data['statuscode'])) {
                                //     Log::error("Data transaction failed: ", $data);
                                //     $transactionData['status'] = 'failure';
                                // } elseif ($data['statuscode'] == '100') {
                                //     $transactionData['status'] = 'Processing';
                                //     $transactionData['tracking'] = $data['orderid'];
                                // } else {
                                //     $transactionData['status'] = 'failure';
                                //     $transactionData['tracking'] = $data['orderid'];
                                // }
                                // elseif ($data['message'] == 'success' && !$data['details']['status']) {
                                //     $transactionData['status'] = 'Processing';
                                // }
                                // else {
                                //     $transactionData['status'] = 'failure';
                                // }

                                if (! $data || ! isset($data['statuscode'])) {
                                    if (isset($data['error']) && str_contains($data['error'], 'cURL error 28')) {
                                        Log::error('Transaction failed due to timeout', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);

                                        // Mark transaction as failed due to timeout
                                        $transactionData['status'] = 'failure';

                                        // Send failure notification
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Service Down'));

                                        // Refund user
                                        $refund = refundUser($transactionDetails['reference']);
                                        if ($refund) {
                                            $transactionData['status'] = 'Refunded';
                                            $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                            Transaction::create($transactionData);
                                            Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['datasize'].' '.$mailData['network'].' Refund Successful'));
                                        } else {
                                            Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                        }

                                        return view('settle.servicesdown');
                                    }

                                    Log::error('Data transaction failed', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);
                                    $transactionData['status'] = 'failure';
                                } elseif ($data['statuscode'] == '100') {
                                    $transactionData['status'] = 'Processing';
                                    $transactionData['tracking'] = $data['orderid'] ?? null;
                                } else {
                                    $transactionData['status'] = 'failure';
                                    $transactionData['tracking'] = $data['orderid'] ?? null;
                                }

                                Transaction::create($transactionData);

                                // Transaction::create($transactionData);

                                // Update third wallet balance
                                if (isset($data['walletbalance'])) {
                                    ThirdWallet::query()->update([
                                        'data' => $data['walletbalance'],
                                        'data_date' => Carbon::now(),
                                    ]);
                                }

                                if ($transactionData['status'] == 'Processing') {
                                    Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.data', $mailData['network'].' Data Top Up Successful'));
                                    if ($transactionData['status'] == 'Approved') {
                                        return view('settle.payment-success', compact('transactionDetails'));
                                    } else {
                                        return view('settle.payment-pending', compact('transactionDetails'));
                                    }
                                } else {
                                    // Send a failure notification email
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                    // Refund the user and notify them
                                    $refund = refundUser($transactionDetails['reference']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['datasize'].' '.$mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    // Show payment failure view
                                    return view('settle.servicesdown');
                                }
                            }
                        } elseif ($transactionDetails['channel'] === 'airtime') {
                            // Airtime channel logic
                            $airtime = Airtimeprice::where('service_id', $transactionDetails['network'])->first();

                            // Proceed with airtime logic...
                            if ($airtime) {
                                $mailData = [
                                    'transact' => $transactionDetails['order_id'],
                                    'network' => $airtime->network,
                                    'amount' => $transactionDetails['amount'],
                                    'number' => $transactionDetails['customer'],
                                ];

                                $service_id = $airtime->service_id;
                                $service_type = $airtime->service_type;
                                $airtimeAmount = (float) ($transactionDetails['requested_amount'] ?? $transactionData['amount']);

                                $airtimedata = dataArtime('phoneNumber', $transactionDetails['number'], $airtimeAmount, $service_id, $service_type);

                                if ($airtimedata['message'] == 'success' && $airtimedata['details']['status']) {
                                    $transactionData['status'] = 'Approved';
                                } elseif ($airtimedata['message'] == 'success' && ! $airtimedata['details']['status']) {
                                    $transactionData['status'] = 'Processing';
                                } else {
                                    $transactionData['status'] = 'failure';
                                }

                                Transaction::create($transactionData);

                                $airtimeBalance = airtimeBalance();

                                // Update third-party wallet balance
                                if (isset($airtimeBalance['details']['balance'])) {
                                    ThirdWallet::query()->update([
                                        'airtime' => $airtimeBalance['details']['balance'],
                                        'airtime_date' => Carbon::now(),
                                    ]);
                                }

                                if ($transactionData['status'] == 'Approved' || $transactionData['status'] == 'Processing') {
                                    Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.airtime', $mailData['network'].' Airtime Top Up Successful'));
                                    if ($transactionData['status'] == 'Approved') {
                                        return view('settle.payment-success', compact('transactionDetails'));
                                    } else {
                                        return view('settle.payment-pending', compact('transactionDetails'));
                                    }
                                } else {
                                    // Send a failure notification email
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                    // Refund the user and notify them
                                    $refund = refundUser($transactionDetails['reference']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    // Show payment failure view
                                    return view('settle.servicesdown');
                                }
                            }
                        } elseif ($transactionDetails['channel'] === 'electricity') {
                            $electricity = Electricity::where('service_id', $transactionDetails['provider'])->first();

                            if ($electricity) {
                                $mailData = [
                                    'transact' => $transactionDetails['order_id'],
                                    'network' => $electricity->provider,
                                    'amount' => $transactionData['amount'],
                                    'meternumber' => $transactionDetails['meternumber'],
                                ];
                                $transcriptId = Str::random(10);

                                // $electricitydata = $electric = electricity($transactionDetails['provider'], $transactionDetails['meternumber'], $transactionData['amount'], $transactionDetails['meter_email'], $transactionDetails['mobile'], $transcriptId, $transactionDetails['meterid']);
                                $electricAmount = (float) ($transactionDetails['requested_amount'] ?? $transactionData['amount']);
                                $electricitydata = payelect($transactionDetails['provider'], $transactionDetails['meternumber'], $electricAmount, $transactionDetails['mobile']);

                                if (isset($electricitydata['code']) && in_array((string) $electricitydata['code'], ['000', '099'], true) && is_array($electricitydata['content'] ?? null) && isset($electricitydata['content']['transactions']['status'])) {
                                    if ($electricitydata['code'] == '000' && $electricitydata['content']['transactions']['status']) {
                                        $transactionData['status'] = 'Approved';
                                    } elseif ((string) $electricitydata['code'] === '099') {
                                        $transactionData['status'] = 'Processing';
                                    } else {
                                        $transactionData['status'] = 'failure';
                                    }

                                    Transaction::create($transactionData);

                                    $vtpass = getBalance();
                                    ThirdWallet::query()->update([
                                        'electricity' => $vtpass['contents']['balance'],
                                        'electricity_date' => Carbon::now(),
                                    ]);

                                    $mailData = [
                                        'transact' => $transactionDetails['order_id'],
                                        'provider' => $electricity->provider,
                                        'token' => $electricitydata['token'],
                                        'amount' => $transactionData['amount'],
                                    ];

                                    if ($transactionData['status'] == 'Approved') {
                                        Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'].' Electricity Top Up Successful'));

                                        return view('settle.payment-success', compact('transactionDetails'));
                                    } elseif ($transactionData['status'] == 'Processing') {
                                        Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'].' Electricity Top Up Processing'));

                                        return view('settle.payment-pending', compact('transactionDetails'));
                                    } else {
                                        // Send a failure notification email
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                        $refund = refundUser($transactionDetails['reference']);
                                        if ($refund) {
                                            $transactionData['status'] = 'Refunded';
                                            $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                            Transaction::create($transactionData);
                                            Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['provider'].' Refund Successful'));
                                        } else {
                                            Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                        }

                                        // Show payment failure view
                                        return view('settle.servicesdown');
                                    }
                                } else {
                                    // Send a failure notification email
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                    // Refund the user and notify them
                                    $refund = refundUser($transactionDetails['reference']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    // Show payment failure view
                                    return view('settle.servicesdown');
                                }
                            }
                        } elseif ($transactionDetails['channel'] === 'wallet' && $user) {
                            // Wallet channel logic
                            $mailData = [
                                'transact' => $transactionDetails['order_id'],
                                'amount' => $transactionDetails['amount'], // Convert amount back to naira from kobo
                                'fname' => $user->fName,
                                'lname' => $user->lName,
                            ];

                            // Increment user's wallet balance
                            app(WalletCreditService::class)->credit('paystack', (string) $transactionDetails['reference'], $user, (float) $transactionDetails['amount'], [
                                'order_id' => $transactionData['order_id'] ?? $transactionDetails['order_id'] ?? null,
                                'status' => 'success',
                                'channel' => $transactionData['channel'] ?? 'wallet',
                                'type' => 'Wallet Top Up',
                                'customer' => $transactionDetails['customer'] ?? $user->number,
                                'paid_at' => $transactionDetails['transaction_date'] ?? now(),
                            ]);

                            // Send email notification
                            Mail::to($user->email)->send(new Mailer($mailData, 'template.wallet', 'Wallet Top Up Successful'));

                            return view('settle.payment-success', compact('transactionDetails'));
                        }
                    }
                } elseif ($transactionDetails['pay_channel'] === 'ussd') {
                    $existingTransaction = Transaction::where('reference', $transactionDetails['reference'])->first();

                    $transactionData = [
                        'order_id' => $transactionDetails['order_id'],
                        'email' => $transactionDetails['email'],
                        'status' => $transactionDetails['status'],
                        'amount' => $transactionDetails['amount'],
                        'channel' => 'ussd',
                        'type' => 'USSD'.'/'.$transactionDetails['subject'],
                        'reference' => $transactionDetails['reference'],
                        'customer' => $transactionDetails['customer'],
                        'paid_at' => $transactionDetails['transaction_date'],
                    ];

                    if (! $existingTransaction) {
                        if ($transactionDetails['channel'] === 'data') {
                            $dataprice = Dataprice::where('service_id', $transactionDetails['service'])->where('productCode', $transactionDetails['network'])->first();

                            $mailData = [
                                'transact' => $transactionDetails['order_id'],
                                'network' => $dataprice->network,
                                'amount' => $transactionDetails['amount'],
                                'datasize' => $dataprice->datasize,
                                'validity' => $dataprice->validity,
                                'number' => $transactionDetails['number'],
                            ];

                            $service_id = $dataprice->service_id;
                            $requestType = $dataprice->requestType;
                            $originalAmount = $dataprice->originalPrice;

                            // $data = dataArtime("beneficiary", $transactionDetails['number'], $transactionDetails['network'], $originalAmount, $service_id, $requestType);
                            $data = getdata($transactionDetails['service'], $transactionDetails['network'], $transactionDetails['number']);

                            // if ($data['message'] == 'success' && $data['details']['status']) {
                            //     $transactionData['status'] = 'Approved';
                            // } elseif ($data['message'] == 'success' && !$data['details']['status']) {
                            //     $transactionData['status'] = 'Processing';
                            // } else {
                            //     $transactionData['status'] = 'failure';
                            // }

                            // if (!$data || !isset($data['statuscode'])) {
                            //     Log::error("Data transaction failed: ", $data);
                            //     $transactionData['status'] = 'failure';
                            // } elseif ($data['statuscode'] == '100') {
                            //     $transactionData['status'] = 'Processing';
                            //     $transactionData['tracking'] = $data['orderid'];
                            // } else {
                            //     $transactionData['status'] = 'failure';
                            //     $transactionData['tracking'] = $data['orderid'];
                            // }
                            // elseif ($data['message'] == 'success' && !$data['details']['status']) {
                            //     $transactionData['status'] = 'Processing';
                            // }
                            // else {
                            //     $transactionData['status'] = 'failure';
                            // }

                            if (! $data || ! isset($data['statuscode'])) {
                                if (isset($data['error']) && str_contains($data['error'], 'cURL error 28')) {
                                    Log::error('Transaction failed due to timeout', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);

                                    // Mark transaction as failed due to timeout
                                    $transactionData['status'] = 'failure';

                                    // Send failure notification
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Service Down'));

                                    // Refund user
                                    $refund = refundUser($transactionDetails['reference']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['datasize'].' '.$mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    return view('settle.servicesdown');
                                }

                                Log::error('Data transaction failed', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);
                                $transactionData['status'] = 'failure';
                            } elseif ($data['statuscode'] == '100') {
                                $transactionData['status'] = 'Processing';
                                $transactionData['tracking'] = $data['orderid'] ?? null;
                            } else {
                                $transactionData['status'] = 'failure';
                                $transactionData['tracking'] = $data['orderid'] ?? null;
                            }

                            Transaction::create($transactionData);

                            // Update third wallet balance
                            if (isset($data['walletbalance'])) {
                                ThirdWallet::query()->update([
                                    'data' => $data['walletbalance'],
                                    'data_date' => Carbon::now(),
                                ]);
                            }

                            if ($transactionData['status'] == 'Processing') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.data', $mailData['network'].' Data Top Up Successful'));
                                if ($transactionData['status'] == 'Approved') {
                                    return view('settle.payment-success', compact('transactionDetails'));
                                } else {
                                    return view('settle.payment-pending', compact('transactionDetails'));
                                }
                            } else {
                                // Send a failure notification email
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                // Refund the user and notify them
                                $refund = refundUser($transactionDetails['reference']);
                                if ($refund) {
                                    $transactionData['status'] = 'Refunded';
                                    $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                    Transaction::create($transactionData);
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['datasize'].' '.$mailData['network'].' Refund Successful'));
                                } else {
                                    Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                }

                                // Show payment failure view
                                return view('settle.servicesdown');
                            }
                        } elseif ($transactionDetails['channel'] === 'airtime') {
                            $airtime = Airtimeprice::where('service_id', $transactionDetails['network'])->first();

                            $mailData = [
                                'transact' => $transactionDetails['order_id'],
                                'network' => $airtime->network,
                                'amount' => $transactionDetails['amount'],
                                'number' => $transactionDetails['number'],
                            ];

                            $service_id = $airtime->service_id;
                            $service_type = $airtime->service_type;

                            $airtimedata = dataArtime('phoneNumber', $transactionDetails['number'], (float) $transactionData['amount'], $service_id, $service_type);

                            if ($airtimedata['message'] == 'success' && $airtimedata['details']['status']) {
                                $transactionData['status'] = 'Approved';
                            } elseif ($airtimedata['message'] == 'success' && ! $airtimedata['details']['status']) {
                                $transactionData['status'] = 'Processing';
                            } else {
                                $transactionData['status'] = 'failure';
                            }

                            Transaction::create($transactionData);

                            $airtimeBalance = airtimeBalance();

                            // Update third-party wallet balance
                            if (isset($airtimeBalance['details']['balance'])) {
                                ThirdWallet::query()->update([
                                    'airtime' => $airtimeBalance['details']['balance'],
                                    'airtime_date' => Carbon::now(),
                                ]);
                            }

                            if ($transactionData['status'] == 'Approved' || $transactionData['status'] == 'Processing') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.airtime', $mailData['network'].' Airtime Top Up Successful'));
                                if ($transactionData['status'] == 'Approved') {
                                    return view('settle.payment-success', compact('transactionDetails'));
                                } else {
                                    return view('settle.payment-pending', compact('transactionDetails'));
                                }
                            } else {
                                // Send a failure notification email
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                // Refund the user and notify them
                                $refund = refundUser($transactionDetails['reference']);
                                if ($refund) {
                                    $transactionData['status'] = 'Refunded';
                                    $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                    Transaction::create($transactionData);
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['network'].' Refund Successful'));
                                } else {
                                    Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                }

                                // Show payment failure view
                                return view('settle.servicesdown');
                            }
                        } elseif ($transactionDetails['channel'] === 'electricity') {
                            $electricity = Electricity::where('service_id', $transactionDetails['provider'])->first();

                            if ($electricity) {
                                $mailData = [
                                    'transact' => $transactionDetails['order_id'],
                                    'network' => $electricity->provider,
                                    'amount' => $transactionData['amount'],
                                    'meternumber' => $transactionDetails['meternumber'],
                                ];
                                $transcriptId = Str::random(10);

                                // $electricitydata = electricity($transactionDetails['provider'], $transactionDetails['meternumber'], $transactionData['amount'], $transactionDetails['meter_email'], $transactionDetails['mobile'], $transcriptId, $transactionDetails['meterid']);
                                $electricAmount = (float) ($transactionDetails['requested_amount'] ?? $transactionData['amount']);
                                $electricitydata = payelect($transactionDetails['provider'], $transactionDetails['meternumber'], $electricAmount, $transactionDetails['mobile']);

                                if (isset($electricitydata['code']) && in_array((string) $electricitydata['code'], ['000', '099'], true) && is_array($electricitydata['content'] ?? null) && isset($electricitydata['content']['transactions']['status'])) {
                                    if ($electricitydata['code'] == '000' && $electricitydata['content']['transactions']['status']) {
                                        $transactionData['status'] = 'Approved';
                                    } elseif ((string) $electricitydata['code'] === '099') {
                                        $transactionData['status'] = 'Processing';
                                    } else {
                                        $transactionData['status'] = 'failure';
                                    }

                                    Transaction::create($transactionData);

                                    $vtpass = getBalance();
                                    ThirdWallet::query()->update([
                                        'electricity' => $vtpass['contents']['balance'],
                                        'electricity_date' => Carbon::now(),
                                    ]);

                                    $mailData = [
                                        'transact' => $transactionDetails['order_id'],
                                        'provider' => $electricity->provider,
                                        'token' => $electricitydata['token'],
                                        'amount' => $transactionData['amount'],
                                    ];

                                    if ($transactionData['status'] == 'Approved') {
                                        Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'].' Electricity Top Up Successful'));

                                        return view('settle.payment-success', compact('transactionDetails'));
                                    } elseif ($transactionData['status'] == 'Processing') {
                                        Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'].' Electricity Top Up Processing'));

                                        return view('settle.payment-pending', compact('transactionDetails'));
                                    } else {
                                        // Send a failure notification email
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                        // Refund the user and notify them
                                        $refund = refundUser($transactionDetails['reference']);
                                        if ($refund) {
                                            $transactionData['status'] = 'Refunded';
                                            $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                            Transaction::create($transactionData);
                                            Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['provider'].' Refund Successful'));
                                        } else {
                                            Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                        }

                                        // Show payment failure view
                                        return view('settle.servicesdown');
                                    }
                                } else {
                                    // Send a failure notification email
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                    // Refund the user and notify them
                                    $refund = refundUser($transactionDetails['reference']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    // Show payment failure view
                                    return view('settle.servicesdown');
                                }
                            }
                        } elseif ($transactionDetails['channel'] === 'wallet' && $user) {
                            // Wallet channel logic
                            $mailData = [
                                'transact' => $transactionDetails['transaction_date'],
                                'amount' => $transactionDetails['amount'], // Convert amount back to naira from kobo
                                'fname' => $user->fName,
                                'lname' => $user->lName,
                            ];

                            // Increment user's wallet balance
                            app(WalletCreditService::class)->credit('paystack', (string) $transactionDetails['reference'], $user, (float) $transactionDetails['amount'], [
                                'order_id' => $transactionData['order_id'] ?? $transactionDetails['order_id'] ?? null,
                                'status' => 'success',
                                'channel' => $transactionData['channel'] ?? 'wallet',
                                'type' => 'Wallet Top Up',
                                'customer' => $transactionDetails['customer'] ?? $user->number,
                                'paid_at' => $transactionDetails['transaction_date'] ?? now(),
                            ]);

                            // Send email notification
                            Mail::to($user->email)->send(new Mailer($mailData, 'template.wallet', 'Wallet Top Up Successful'));

                            return view('settle.payment-success', compact('transactionDetails'));
                        }
                    }
                }
            }

            // HTTP response code
            http_response_code(200);

            return response()->json(['message' => 'Webhook received'], 200);
        } catch (\Exception $e) {
            Log::error('Error in webHandle: '.$e->getMessage());

            return view('settle.servicesdown');
        }
    }

    public function AppHandle(Request $request)
    {
        // Instantiate WhatsAppService
        // $whatsAppService = app(WhatsAppService::class);

        // Validate request
        $request->validate([
            'number' => 'required|numeric|digits:11',
        ], [
            'number.required' => 'WhatsApp enabled number is required',
            'number.numeric' => 'WhatsApp enabled number must be numeric',
            'number.digits' => 'WhatsApp enabled number must be 11 digits',
        ]);

        // Check if the number starts with "0" and its length is 11
        if (substr($request->number, 0, 1) === '0' && strlen($request->number) === 11) {
            // Replace the "0" with "234" to get the international format
            $internationalNumber = '234'.substr($request->number, 1);
        } else {
            // If the number is not in the expected format, use the original number
            $internationalNumber = $request->number;
        }

        // Generate OTP
        $OTP = rand(123456, 999999);

        // Encrypt OTP and store it in the session
        session()->put('otp', $OTP);
        session()->put('otp_time', now()->addMinutes(15));
        session()->put('number', $internationalNumber);

        // Prepare mail data
        $mailData = [
            'OTP' => $OTP,
            'fname' => ucfirst(Auth::user()->fName),
            'lname' => ucfirst(Auth::user()->lName),
        ];

        // Send WhatsApp message with OTP
        sendWhatsAppMessage($internationalNumber, view('template.whatsapp.otp', compact('mailData'))->render());

        // $whatsAppService->whatsApp($internationalNumber, view('template.whatsapp.otp', compact('mailData'))->render());

        // Redirect with success message
        return redirect('account/whatsapp-otp')->with('success', 'OTP has been sent to your WhatsApp');
    }

    public function refundTransaction($reference)
    {
        $whatsAppService = app(WhatsAppService::class);
        $token = config('services.mobilenig.secret_key');
        $url = rtrim(config('services.mobilenig.base_url'), '/').'/query';
        $authorization = 'Bearer '.$token;

        try {
            $response = Http::withHeaders([
                'Authorization' => $authorization,
                'Content-Type' => 'application/json',
            ])->get($url, ['trans_id' => $reference]);
        } catch (\Exception $e) {
            Log::error('HTTP Request failed: '.$e->getMessage());

            return redirect()->back()->with('error', 'Failed to fetch transaction details. Please try again.');
        }

        $check = $response->json();
        $transaction = Transaction::where('reference', $reference)->first();

        if (! $transaction) {
            return redirect()->back()->with('error', 'Transaction not found.');
        }

        $user = User::with('wallet')->find($transaction->user_id);
        if (! $user) {
            return redirect()->back()->with('error', 'User associated with the transaction not found.');
        }

        $newStatus = $check['details']['status'] ?? null;
        if ($newStatus && $newStatus !== $transaction->status) {
            $transaction->update(['status' => $newStatus]);
        }

        if ($check['message'] === 'failure' && $newStatus === 'Cancelled') {
            $refund = DB::transaction(function () use ($transaction, $user) {
                $lockedTransaction = Transaction::whereKey($transaction->id)->lockForUpdate()->first();
                if (! $lockedTransaction || (int) $lockedTransaction->failed_count === 1) {
                    return null;
                }

                $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
                if (! $wallet) {
                    return null;
                }

                $wallet->increment('current_balance', $lockedTransaction->amount);
                $lockedTransaction->update(['failed_count' => 1]);
                $ledgerEntry = Transaction::create([
                    'user_id' => $user->id,
                    'order_id' => Str::random(10),
                    'email' => $user->email,
                    'status' => 'success',
                    'amount' => $lockedTransaction->amount,
                    'type' => 'Failed Transaction',
                    'reference' => Str::random(10),
                    'customer' => $user->number,
                    'paid_at' => now(),
                ]);

                return [
                    'amount' => $lockedTransaction->amount,
                    'reference' => $ledgerEntry->reference,
                ];
            });

            if ($refund) {
                $mailData = [
                    'amount' => $refund['amount'],
                    'reference' => $refund['reference'],
                ];

                $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.failed', compact('mailData'))->render());
                Mail::to($user->email)->send(new Mailer($mailData, 'template.failed', 'Failed Transaction'));

                return redirect()->back()->with('success', 'Transaction refunded successfully.');
            }

            return redirect()->back()->with('error', 'Refund already processed or wallet not found.');
        } elseif ($check['message'] === 'success' && $newStatus === 'Processing' && Carbon::parse($transaction->updated_at)->addMinutes(10)->isPast()) {
            if ($user) {
                $mailData = [
                    'amount' => $transaction->amount,
                    'type' => $transaction->type,
                    'reference' => $transaction->reference,
                ];

                $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.processing', compact('mailData'))->render());
                // Mail::to($user->email)->send(new Mailer($mailData, 'template.processing', 'Processing Transaction'));

                if ($user->telegram_id) {
                    $telegramMessage = view('template.telegram.processing', compact('mailData'))->render();
                    Telegram::sendMessage([
                        'chat_id' => $user->telegram_id,
                        'text' => $telegramMessage,
                    ]);
                }
            }

            return redirect()->back()->with('info', 'Transaction is still processing. User has been notified.');
        }

        return redirect()->back()->with('error', 'Transaction status did not require any action.');
    }

    public function xmas()
    {
        // $whatsAppService = app(WhatsAppService::class);

        $users = User::select('number', 'fname', 'lname', 'whatsappNumber')->get();

        foreach ($users as $user) {
            // Skip if whatsappNumber is empty
            if (empty($user->whatsappNumber)) {
                continue;
            }

            // Validate and format the phone number
            if (substr($user->number, 0, 1) === '0' && strlen($user->number) === 11) {
                // Replace the "0" with "234" to get the international format
                $internationalNumber = '234'.substr($user->number, 1);
            } else {
                // Use the original number if it's not in the expected format
                $internationalNumber = $user->number;
            }

            // Prepare mail data for WhatsApp message
            $mailData = [
                'fName' => ucfirst($user->fname),
                'lName' => ucfirst($user->lname),
            ];

            // Send the WhatsApp message
            $numbers = [$internationalNumber, $user->whatsappNumber];
            // $whatsAppService->whatsApp($numbers, view('template.whatsapp.back', compact('mailData'))->render());
            sendWhatsAppMessage($numbers, view('template.whatsapp.back', compact('mailData'))->render());

            // Add a delay to avoid spamming
            sleep(65);
        }

        // After all users have been processed, redirect back
        return redirect()->back()->with('success', 'Messages sent successfully.');
    }

    public function callHandle(Request $request)
    {
        $callbackToken = (string) config('africastalking.voice_callback_token', '');
        $providedToken = (string) ($request->query('token') ?? $request->header('X-Callback-Token', ''));

        if ($callbackToken === '') {
            Log::critical('Africa\'s Talking voice callback token is not configured');

            return response('Voice callback is not configured', 503);
        }

        if (! hash_equals($callbackToken, $providedToken)) {
            return response('Unauthorized', 403);
        }

        $sessionId = $request->input('sessionId');
        $callerNumber = $request->input('callerNumber');
        $callDestination = $request->input('destinationNumber');
        $callStartTime = $request->input('callStartTime');
        $isActive = $request->input('isActive');
        $whatsAppService = app(WhatsAppService::class);

        if ($isActive === '1') {
            // Convert +234 format to local format (remove +234)
            $localNumber = (substr($callerNumber, 0, 4) === '+234') ? '0'.substr($callerNumber, 4) : $callerNumber;
            $internationalNumber = (substr($localNumber, 0, 1) === '0') ? '234'.substr($localNumber, 1) : $localNumber;

            $apiNumber = DataDial::where('call_number', $localNumber)->first();
            $dbNumber = User::where('number', $localNumber)->first();

            if ($apiNumber) {
                $wallet = Wallet::where('user_id', $apiNumber->user_id)->first();
                $dataprice = Dataprice::where('service_id', $apiNumber->dataservice)->where('productCode', $apiNumber->dataproductcode)->first();

                if ($wallet && $dataprice) {
                    if ($wallet->current_balance >= $dataprice->price) {
                        // User has enough balance for the selected plan
                        $datatop = getdata($apiNumber->dataservice, $apiNumber->dataproductcode, $localNumber);
                        $wallet->decrement('current_balance', $dataprice->price);
                        $transcriptId = Str::random(10);
                        $transactionType = "{$dataprice->datasize} {$dataprice->network} Data Top Up";
                        $useremail = User::where('id', $apiNumber->user_id)->value('email');

                        if (isset($datatop['statuscode']) && $datatop['statuscode'] == '100') {
                            Transaction::create([
                                'order_id' => $transcriptId,
                                'user_id' => $apiNumber->user_id,
                                'email' => $useremail,
                                'status' => 'Processing',
                                'amount' => $dataprice->price,
                                'channel' => 'DataDial',
                                'type' => $transactionType,
                                'tracking' => $datatop['orderid'],
                                'customer' => $localNumber,
                                'paid_at' => now(),
                            ]);

                            // Update third-party wallet balance
                            if (isset($datatop['walletbalance'])) {
                                ThirdWallet::query()->update([
                                    'data' => $datatop['walletbalance'],
                                    'data_date' => Carbon::now(),
                                ]);
                            }

                            $mailData = [
                                'transact' => $transcriptId,
                                'network' => $dataprice->network,
                                'datasize' => $dataprice->datasize,
                                'validity' => $dataprice->validity,
                                'number' => $localNumber,
                                'amount' => $dataprice->price,
                            ];

                            // Send Mail to user
                            Mail::to($useremail)->send(new Mailer($mailData, 'template.data', $transactionType.' Successful'));
                            $whatsAppService->whatsApp($internationalNumber, view('template.whatsapp.datatopup', compact('mailData'))->render());
                            $response = '<?xml version="1.0" encoding="UTF-8"?><Response><Say>'.$dataprice->datasize.' '.$dataprice->network.' Data Top Up Successful</Say></Response>';
                        } elseif (empty($datatop) || ! isset($datatop['statuscode'])) {
                            $wallet->increment('current_balance', $dataprice->price);

                            Transaction::create([
                                'order_id' => $transcriptId,
                                'user_id' => $apiNumber->user_id,
                                'email' => $useremail,
                                'status' => 'Cancelled',
                                'amount' => $dataprice->price,
                                'channel' => 'DataDial',
                                'type' => $transactionType,
                                'customer' => $localNumber,
                                'paid_at' => now(),
                            ]);

                            $mailData = [
                                'transact' => $transcriptId,
                                'network' => $dataprice->network,
                                'number' => $localNumber,
                                'amount' => $dataprice->price,
                                'transactionType' => $transactionType,
                            ];

                            Mail::to($useremail)->send(new Mailer($mailData, 'template.fail', $mailData['transactionType'].' Failed'));
                            $whatsAppService->whatsApp($internationalNumber, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                            $response = '<?xml version="1.0" encoding="UTF-8"?><Response><Say>There was an error processing your request. Please try again.</Say></Response>';
                        } else {
                            $wallet->increment('current_balance', $dataprice->price);

                            Mail::to($useremail)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                            $whatsAppService->whatsApp($internationalNumber, view('template.whatsapp.servicesdown')->render());

                            $response = '<?xml version="1.0" encoding="UTF-8"?><Response><Say>The service is currently down. Please try again later.</Say></Response>';
                        }
                    } else {
                        // Find the best available plan within the wallet balance
                        $selectedPlan = Dataprice::where('service_id', $apiNumber->dataservice)->where('price', '<=', $wallet->current_balance)->orderBy('price', 'DESC')->first(); // Pick the highest affordable plan
                    }

                    if ($selectedPlan) {
                        // User gets an affordable plan
                        $datatop = getdata($selectedPlan->service_id, $selectedPlan->productCode, $localNumber);
                        $wallet->decrement('current_balance', $selectedPlan->price);
                        $transcriptId = Str::random(10);
                        $transactionType = "{$selectedPlan->datasize} {$selectedPlan->network} Data Top Up";
                        $useremail = User::where('id', $apiNumber->user_id)->value('email');

                        if (isset($datatop['statuscode']) && $datatop['statuscode'] == '100') {
                            Transaction::create([
                                'order_id' => $transcriptId,
                                'user_id' => $apiNumber->user_id,
                                'email' => $useremail,
                                'status' => 'Processing',
                                'amount' => $selectedPlan->price,
                                'channel' => 'DataDial',
                                'type' => $transactionType,
                                'tracking' => $datatop['orderid'],
                                'customer' => $localNumber,
                                'paid_at' => now(),
                            ]);

                            // Update third-party wallet balance
                            if (isset($datatop['walletbalance'])) {
                                ThirdWallet::query()->update([
                                    'data' => $datatop['walletbalance'],
                                    'data_date' => Carbon::now(),
                                ]);
                            }

                            $mailData = [
                                'transact' => $transcriptId,
                                'network' => $selectedPlan->network,
                                'datasize' => $selectedPlan->datasize,
                                'validity' => $selectedPlan->validity,
                                'number' => $localNumber,
                                'amount' => $selectedPlan->price,
                            ];

                            Mail::to($useremail)->send(new Mailer($mailData, 'template.data', $transactionType.' Successful'));
                            $whatsAppService->whatsApp($internationalNumber, view('template.whatsapp.datatopup', compact('mailData'))->render());
                            $response = '<?xml version="1.0" encoding="UTF-8"?><Response><Say>Your DataDial request has been processed for '.$selectedPlan->price.' Naira.</Say></Response>';
                        } elseif (empty($datatop) || ! isset($datatop['statuscode'])) {
                            $wallet->increment('current_balance', $selectedPlan->price);

                            Transaction::create([
                                'order_id' => $transcriptId,
                                'user_id' => $apiNumber->user_id,
                                'email' => $useremail,
                                'status' => 'Cancelled',
                                'amount' => $selectedPlan->price,
                                'channel' => 'DataDial',
                                'type' => $transactionType,
                                'customer' => $localNumber,
                                'paid_at' => now(),
                            ]);

                            $mailData = [
                                'transact' => $transcriptId,
                                'network' => $selectedPlan->network,
                                'number' => $localNumber,
                                'amount' => $selectedPlan->price,
                                'transactionType' => $transactionType,
                            ];

                            Mail::to($useremail)->send(new Mailer($mailData, 'template.fail', $mailData['transactionType'].' Failed'));
                            $whatsAppService->whatsApp($internationalNumber, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                            $response = '<?xml version="1.0" encoding="UTF-8"?><Response><Say>There was an error processing your request. Please try again.</Say></Response>';
                        } else {
                            $wallet->increment('current_balance', $selectedPlan->price);

                            Mail::to($useremail)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                            $whatsAppService->whatsApp($internationalNumber, view('template.whatsapp.servicesdown')->render());
                            $response = '<?xml version="1.0" encoding="UTF-8"?><Response><Say>The service is currently down. Please try again later.</Say></Response>';
                        }
                    } else {
                        // No plan is affordable
                        $response = '<?xml version="1.0" encoding="UTF-8"?><Response><Say>You do not have enough balance for any data plan. Please top up your wallet.</Say></Response>';
                    }
                } else {
                    // Issue with fetching wallet or data plan
                    $response = '<?xml version="1.0" encoding="UTF-8"?><Response><Say>We could not retrieve your wallet balance or data plan details. Please contact support.</Say></Response>';
                }
            } elseif ($dbNumber) {
                $fName = ucfirst($dbNumber->fName);
                $lName = ucfirst($dbNumber->lName);
                $response = '<?xml version="1.0" encoding="UTF-8"?><Response><Say>Hello '.$fName.' '.$lName.'! Your number is registered on Tellar. To activate DataDial, log in to your dashboard, go to your profile, and enable the feature.</Say></Response>';
            } else {
                $whatsAppService->whatsApp($internationalNumber, view('template.whatsapp.nonuser')->render());
                $response = '<?xml version="1.0" encoding="UTF-8"?><Response><Say>Hello! This number is not registered on Tellar. Please sign up to enjoy our features.</Say></Response>';
            }

            return response($response, 200)->header('Content-Type', 'application/xml');
        }

        return response()->json(['status' => 'success']);
    }

    public function clubHandle(Request $request)
    {
        // Validate input data
        $validated = $request->validate([
            'statuscode' => 'required|string|max:32',
            'orderid' => 'required|string|max:100',
            'requestid' => 'required|string|max:100',
            'orderstatus' => 'required|string|max:64',
        ]);

        // Extract data from the request
        $statusCode = $validated['statuscode'];
        $orderId = $validated['orderid'];
        $requestId = $validated['requestid'];
        $orderStatus = $validated['orderstatus'];

        // Find the transaction based on the order ID
        $transaction = Transaction::where('tracking', $orderId)->first();

        if (! $transaction) {
            Log::warning("Transaction not found for order ID: {$orderId}");

            return response()->json(['status' => 'error', 'message' => 'Transaction not found'], 404);
        }

        // Callbacks are not signed, so verify the order and final state directly
        // with ClubKonnect before changing our transaction record.
        $providerTransaction = getDataStatus($orderId);
        if (! is_array($providerTransaction)) {
            return response()->json(['status' => 'verification_pending'], 503);
        }

        $providerOrderId = (string) ($providerTransaction['orderid'] ?? $providerTransaction['ORDER_ID'] ?? '');
        if (strcasecmp($providerOrderId, $orderId) !== 0) {
            Log::warning('ClubKonnect callback could not be verified', [
                'transaction_id' => $transaction->id,
                'provider_status' => $providerTransaction['status'] ?? null,
            ]);

            return response()->json(['status' => 'verification_pending'], 503);
        }

        $verifiedStatus = strtoupper(trim((string) ($providerTransaction['status'] ?? '')));
        if ($verifiedStatus === 'ORDER_COMPLETED') {
            $transaction->update([
                'status' => 'Approved',
                'reference' => $requestId,
            ]);
        } elseif ($verifiedStatus === 'ORDER_ONHOLD') {
            $transaction->update([
                'status' => 'Processing',
                'reference' => $requestId,
            ]);
        } elseif (in_array($verifiedStatus, ['ORDER_CANCELLED', 'ORDER_REFUNDED'], true)) {
            $transaction->update([
                'status' => 'Cancelled',
                'reference' => $requestId,
            ]);
        } else {
            Log::info('ClubKonnect returned a non-final transaction status', [
                'transaction_id' => $transaction->id,
                'provider_status' => $verifiedStatus ?: 'unknown',
            ]);
        }

        return response()->json(['status' => 'success']);
    }

    public function dataDial(Request $request)
    {
        $validated = $request->validate([
            'call_number' => 'required|string|max:50',
            'top_up_number' => 'required|string|max:50',
            'network' => 'required|string|max:50',
            'data_plan' => 'required|string|max:50',
            'dataservice' => 'nullable|string|max:50',
            'dataproductcode' => 'nullable|string|max:50',
        ]);

        try {
            DataDial::create([
                'user_id' => Auth::id(), // Add the authenticated user ID
                'call_number' => $validated['call_number'],
                'data_number' => $validated['top_up_number'],
                'network' => $validated['network'],
                'data_plan' => $validated['data_plan'],
                'dataservice' => $validated['dataservice'] ?? '',
                'dataproductcode' => $validated['dataproductcode'] ?? '',
            ]);

            return response()->json(['message' => 'Data Dial entry saved successfully!'], 201);
        } catch (QueryException $e) {
            if ($e->getCode() == 23000) {
                // SQLSTATE code for integrity constraint violation
                return response()->json(['error' => 'A call number already exists.'], 409);
            }

            return response()->json(['error' => 'An error occurred. Please try again.'], 500);
        }
    }

    public function dataDialDelete($id)
    {
        $entry = DataDial::where('user_id', Auth::id())->find($id);

        if (! $entry) {
            return response()->json(['message' => 'Entry not found'], 404);
        }

        $entry->delete();

        return response()->json(['message' => 'Entry deleted successfully'], 200);
    }

    public function gtBankHandle(Request $request)
    {
        try {
            $validated = $request->validate([
                'reference' => 'required|string|max:190',
            ]);
            $reference = trim($validated['reference']);

            // Verify the transaction with Squad API
            $verificationUrl = config('services.squad.base_url').'/transaction/verify/'.rawurlencode($reference);
            $verificationResponse = Http::withToken(config('services.squad.secret_key'))->get($verificationUrl);
            $transactionDatas = $verificationResponse->json();
            $verifiedData = is_array($transactionDatas) ? ($transactionDatas['data'] ?? null) : null;
            $verifiedAmountMinor = is_array($verifiedData)
                ? ($verifiedData['merchant_amount'] ?? $verifiedData['transaction_amount'] ?? $verifiedData['amount'] ?? null)
                : null;
            $verificationMatches = $verificationResponse->successful()
                && is_array($transactionDatas)
                && (int) ($transactionDatas['status'] ?? 0) === 200
                && ($transactionDatas['success'] ?? false) === true
                && is_array($verifiedData)
                && hash_equals($reference, (string) ($verifiedData['transaction_ref'] ?? ''))
                && is_numeric($verifiedAmountMinor)
                && (float) $verifiedAmountMinor > 0;

            if ($verificationMatches
                && strtolower(trim((string) ($verifiedData['transaction_status'] ?? ''))) === 'pending') {
                $transactionDetails = [
                    'order_id' => $verifiedData['meta']['extra']['order_id'] ?? null,
                    'subject' => $verifiedData['meta']['extra']['subject'] ?? 'Payment Pending',
                    'transaction_date' => $verifiedData['created_at'] ?? now(),
                    'amount' => (float) $verifiedAmountMinor / 100,
                ];

                return view('settle.payment-pending', compact('transactionDetails'));
            }

            // Log response for debugging
            // Log::info('Squad Transaction Verification Response:', $transactionDatas);

            if ($verificationMatches
                && strtolower(trim((string) ($verifiedData['transaction_status'] ?? ''))) === 'success') {

                $transactionDetails = [
                    'order_id' => $verifiedData['meta']['extra']['order_id'] ?? null,
                    'subject' => $verifiedData['meta']['extra']['subject'] ?? null,
                    'transaction_date' => $verifiedData['created_at'] ?? null,
                    'amount' => (float) $verifiedAmountMinor / 100,
                    'status' => $verifiedData['transaction_status'],
                    'network' => $verifiedData['meta']['extra']['network'] ?? null,
                    'service' => $verifiedData['meta']['extra']['service_id'] ?? null,
                    'email' => $verifiedData['email'] ?? null,
                    'number' => $verifiedData['meta']['extra']['number'] ?? null,
                    'reference' => $verifiedData['transaction_ref'],
                    'customer_code' => $verifiedData['gateway_transaction_ref'] ?? null,
                    'pay_channel' => $verifiedData['transaction_type'] ?? null,
                    'channel' => $verifiedData['meta']['extra']['channel'] ?? null,
                    'meternumber' => $verifiedData['meta']['extra']['meternumber'] ?? null,
                    'provider' => $verifiedData['meta']['extra']['provider'] ?? null,
                    'mobile' => $verifiedData['meta']['extra']['mobile'] ?? null,
                    'meterid' => $verifiedData['meta']['extra']['meterid'] ?? null,
                    'meter_email' => $verifiedData['meta']['extra']['meter_email'] ?? null,
                ];

                $order_id = $transactionDetails['order_id'];

                if (! Transaction::where('order_id', $order_id)->exists()) {
                    if (($transactionDetails['channel'] ?? null) !== 'wallet'
                        && ! app(ServiceOrderGuard::class)->claim('squad', $order_id)) {
                        return view('settle.payment-pending', compact('transactionDetails'));
                    }
                    $transactionData = [
                        'order_id' => $order_id,
                        'email' => $transactionDetails['email'],
                        'status' => $transactionDetails['status'],
                        'amount' => $transactionDetails['amount'],
                        'channel' => 'web',
                        'type' => $transactionDetails['pay_channel'].'/'.$transactionDetails['subject'],
                        'reference' => $transactionDetails['reference'],
                        'customer' => $transactionDetails['customer_code'],
                        'paid_at' => $transactionDetails['transaction_date'],
                        'network' => $transactionDetails['network'],
                        'number' => $transactionDetails['number'],
                    ];

                    $metadataChannel = $transactionDetails['channel'];

                    if ($metadataChannel == 'wallet') {
                        $user = Auth::user() ?: User::where('email', $transactionDetails['email'])->first();
                        if (! $user) {
                            Log::warning('Squad wallet callback could not match a user', ['reference' => $transactionDetails['reference'] ?? null]);

                            return view('settle.payment-pending', compact('transactionDetails'));
                        }

                        $credited = app(WalletCreditService::class)->credit('squad', (string) ($transactionDetails['reference'] ?? ''), $user, (float) $transactionData['amount'], [
                            'order_id' => $order_id,
                            'status' => $transactionData['status'],
                            'channel' => 'web',
                            'type' => $transactionData['type'],
                            'customer' => $transactionData['customer'],
                            'paid_at' => $transactionData['paid_at'],
                        ]);

                        if ($credited) {
                            $mailData = [
                                'transact' => $order_id,
                                'amount' => $transactionData['amount'],
                                'fname' => $user->fName,
                                'lname' => $user->lName,
                            ];
                            Mail::to($user->email)->send(new Mailer($mailData, 'template.wallet', 'Wallet Top Up Successful'));
                        }

                        return view('settle.payment-success', compact('transactionDetails'));
                    } elseif ($metadataChannel == 'airtime') {

                        // Airtime top-up
                        $airtime = Airtimeprice::where('service_id', $transactionDetails['network'])->first();

                        if ($airtime) {
                            $mailData = [
                                'transact' => $order_id,
                                'network' => $airtime->network,
                                'amount' => $transactionData['amount'],
                                'number' => $transactionDetails['number'],
                            ];

                            $service_id = $airtime->service_id;
                            $service_type = $airtime->service_type;

                            $airtimedata = dataArtime('phoneNumber', $transactionDetails['number'], (float) $transactionData['amount'], $service_id, $service_type);

                            if ($airtimedata['message'] == 'success' && $airtimedata['details']['status']) {
                                $transactionData['status'] = 'Approved';
                            } elseif ($airtimedata['message'] == 'success' && ! $airtimedata['details']['status']) {
                                $transactionData['status'] = 'Processing';
                            } else {
                                $transactionData['status'] = 'failure';
                            }

                            Transaction::create($transactionData);

                            $airtimeBalance = airtimeBalance();

                            // Update third-party wallet balance
                            if (isset($airtimeBalance['details']['balance'])) {
                                ThirdWallet::query()->update([
                                    'airtime' => $airtimeBalance['details']['balance'],
                                    'airtime_date' => Carbon::now(),
                                ]);
                            }

                            if ($transactionData['status'] == 'Approved') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.airtime', $mailData['network'].' Airtime Top Up Successful'));

                                return view('settle.payment-success', compact('transactionDetails'));
                            } elseif ($transactionData['status'] == 'Processing') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.airtime', $mailData['network'].' Airtime Top Up Processing'));

                                return view('settle.payment-pending', compact('transactionDetails'));
                            } else {
                                // Send a failure notification email
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                // Refund the user and notify them
                                $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDatas['data']['transaction_amount']);
                                if ($refund) {
                                    $transactionData['status'] = 'Refunded';
                                    $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                    Transaction::create($transactionData);
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['network'].' Refund Successful'));
                                } else {
                                    Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                }

                                // Show payment failure view
                                return view('settle.servicesdown');
                            }
                        }
                    } elseif ($metadataChannel == 'data') {
                        // Data purchase
                        $dataprice = Dataprice::where('service_id', $transactionDetails['service'])->where('productCode', $transactionDetails['network'])->first();

                        if ($dataprice) {
                            $mailData = [
                                'transact' => $order_id,
                                'network' => $dataprice->network,
                                'amount' => $transactionData['amount'],
                                'datasize' => $dataprice->datasize,
                                'validity' => $dataprice->validity,
                                'number' => $transactionDetails['number'],
                            ];

                            $service_id = $dataprice->service_id;
                            $requestType = $dataprice->requestType;
                            $originalAmount = $dataprice->originalPrice;

                            // $data = dataArtime("beneficiary", $transactionDetails['number'], $transactionDetails['network'], $originalAmount, $service_id, $requestType);
                            $data = getdata($transactionDetails['service'], $transactionDetails['network'], $transactionDetails['number']);

                            // if (!$data || !isset($data['statuscode'])) {
                            //     Log::error("Data transaction failed: ", $data);
                            //     $transactionData['status'] = 'failure';
                            // } elseif ($data['statuscode'] == '100') {
                            //     $transactionData['status'] = 'Processing';
                            //     $transactionData['tracking'] = $data['orderid'];
                            // } else {
                            //     $transactionData['status'] = 'failure';
                            //     $transactionData['tracking'] = $data['orderid'];
                            // }
                            // elseif ($data['message'] == 'success' && !$data['details']['status']) {
                            //     $transactionData['status'] = 'Processing';
                            // }
                            // else {
                            //     $transactionData['status'] = 'failure';
                            // }

                            if (! $data || ! isset($data['statuscode'])) {
                                if (isset($data['error']) && str_contains($data['error'], 'cURL error 28')) {
                                    Log::error('Transaction failed due to timeout', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);

                                    // Mark transaction as failed due to timeout
                                    $transactionData['status'] = 'failure';

                                    // Send failure notification
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Service Down'));

                                    // Refund user
                                    $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDatas['data']['transaction_amount']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['datasize'].' '.$mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    return view('settle.servicesdown');
                                }

                                Log::error('Data transaction failed', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);
                                $transactionData['status'] = 'failure';
                            } elseif ($data['statuscode'] == '100') {
                                $transactionData['status'] = 'Processing';
                                $transactionData['tracking'] = $data['orderid'] ?? null;
                            } else {
                                $transactionData['status'] = 'failure';
                                $transactionData['tracking'] = $data['orderid'] ?? null;
                            }

                            Transaction::create($transactionData);

                            // Update third-party wallet balance
                            if (isset($data['walletbalance'])) {
                                ThirdWallet::query()->update([
                                    'data' => $data['walletbalance'],
                                    'data_date' => Carbon::now(),
                                ]);
                            }

                            if ($transactionData['status'] == 'Processing') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.data', $mailData['network'].' Data Top Up Successful'));

                                return view('settle.payment-success', compact('transactionDetails'));
                            }
                            // elseif ($transactionData['status'] == 'Processing') {
                            //     Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.data', $mailData['network'] . ' Data Top Up Processing'));
                            //     return view('settle.payment-pending', compact('transactionDetails'));
                            // }
                            else {
                                // Send a failure notification email
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                // Refund the user and notify them
                                $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDatas['data']['transaction_amount']);
                                if ($refund) {
                                    $transactionData['status'] = 'Refunded';
                                    $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                    Transaction::create($transactionData);
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['datasize'].' '.$mailData['network'].' Refund Successful'));
                                } else {
                                    Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                }

                                // Show payment failure view
                                return view('settle.servicesdown');
                            }
                        }
                    } elseif ($metadataChannel == 'electricity') {
                        $electricity = Electricity::where('service_id', $transactionDetails['provider'])->first();

                        if ($electricity) {
                            $mailData = [
                                'transact' => $order_id,
                                'network' => $electricity->provider,
                                'amount' => $transactionData['amount'],
                                'meternumber' => $transactionDetails['meternumber'],
                            ];
                            $transcriptId = Str::random(10);

                            $electricitydata = payelect($transactionDetails['provider'], $transactionDetails['meternumber'], $transactionData['amount'], $transactionDetails['mobile']);

                            if (isset($electricitydata['code']) && in_array((string) $electricitydata['code'], ['000', '099'], true) && is_array($electricitydata['content'] ?? null) && isset($electricitydata['content']['transactions']['status'])) {
                                if ($electricitydata['code'] == '000' && $electricitydata['content']['transactions']['status']) {
                                    $transactionData['status'] = 'Approved';
                                } elseif ((string) $electricitydata['code'] === '099') {
                                    $transactionData['status'] = 'Processing';
                                } else {
                                    $transactionData['status'] = 'failure';
                                }

                                Transaction::create($transactionData);

                                $vtpass = getBalance();
                                ThirdWallet::query()->update([
                                    'electricity' => $vtpass['contents']['balance'],
                                    'electricity_date' => Carbon::now(),
                                ]);

                                $mailData = [
                                    'transact' => $order_id,
                                    'provider' => $electricity->provider,
                                    'token' => $electricitydata['token'],
                                    'amount' => $transactionData['amount'],
                                ];

                                if ($transactionData['status'] == 'Approved') {
                                    Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'].' Electricity Top Up Successful'));

                                    return view('settle.payment-success', compact('transactionDetails'));
                                } elseif ($transactionData['status'] == 'Processing') {
                                    Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'].' Electricity Top Up Processing'));

                                    return view('settle.payment-pending', compact('transactionDetails'));
                                } else {
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                    return view('settle.payment-failure', compact('transactionDetails'));
                                }
                            } else {
                                // Send a failure notification email
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                // Refund the user and notify them
                                $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDatas['data']['transaction_amount']);
                                if ($refund) {
                                    $transactionData['status'] = 'Refunded';
                                    $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                    Transaction::create($transactionData);
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['network'].' Refund Successful'));
                                } else {
                                    Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                }

                                // Show payment failure view
                                return view('settle.servicesdown');
                            }
                        }
                    }

                    // if ($transactionDetails['pay_channel'] == 'card') {

                    // } else {
                    //     // Send a failure notification email
                    //     Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                    //     return view('settle.servicesdown');
                    // }
                } else {
                    // Handle duplicate transactions
                    $existingPayment = Transaction::where('order_id', $order_id)->first();
                    if ($existingPayment->status == 'failed') {
                        return view('settle.payment-failure', compact('transactionDetails'));
                    } elseif ($existingPayment->status == 'pending') {
                        return view('settle.payment-pending', compact('transactionDetails'));
                    } else {
                        return view('settle.payment-success', compact('transactionDetails'));
                    }
                }

                // // Ensure amount exists before processing refund
                // if (!empty($transactionDetails['amount'])) {
                //     gtBankRefund($transactionDetails['customer_code'],$transactionDetails['reference'],);
                //     Log::info('Refund processed successfully.');
                // } else {
                //     Log::warning('Refund not processed: Amount is missing.');
                // }

                // return view('settle.payment-success', compact('transactionDetails'));
            } else {
                // A rejected or incomplete verification must not expose provider data
                // or render the payment result without the view's expected fields.
                $transactionDetails = [
                    'status' => 'failed',
                    'reference' => $reference,
                    'amount' => 0,
                    'order_id' => null,
                    'subject' => 'Payment Failed',
                    'transaction_date' => now(),
                    'email' => null,
                ];

                return view('settle.payment-failure', compact('transactionDetails'));
            }
        } catch (\Exception $e) {
            Log::error('Error in gtBankHandle: '.$e->getMessage());

            return view('settle.servicesdown');
        }
    }

    public function gtwebHandle(Request $request)
    {
        try {

            $whatsAppService = app(WhatsAppService::class);

            $input = $request->getContent();
            $secretKey = (string) config('services.squad.secret_key', '');
            $signature = strtoupper(trim((string) $request->header('x-squad-encrypted-body', '')));

            if ($secretKey === ''
                || ! hash_equals(strtoupper(hash_hmac('sha512', $input, $secretKey)), $signature)) {
                return response()->json(['error' => 'Invalid signature'], 403);
            }

            // Parse event (which is JSON string) as object
            $event = json_decode($input);
            if (! is_object($event)) {
                return response()->json(['error' => 'Invalid webhook payload'], 400);
            }

            Log::info('Squad webhook received', ['event' => $event->Event ?? 'unknown']);

            // Check if the event type is 'charge.success'
            if (($event->Event ?? null) === 'charge_successful') {
                // Perform actions specific to 'charge.success' event
                // For example, you can retrieve information about the payment
                $payload = $event->Body ?? null;
                if (! is_object($payload)
                    || ! is_numeric($payload->amount ?? null)
                    || empty($payload->transaction_ref)) {
                    return response()->json(['error' => 'Invalid payment event'], 400);
                }

                $transactionDetails = [
                    'order_id' => $payload->meta->extra->order_id ?? null,
                    'subject' => $payload->meta->extra->subject ?? null,
                    'transaction_date' => $payload->created_at ?? null,
                    'amount' => $payload->amount / 100 ?? null,
                    'email' => $payload->email ?? null,
                    'reference' => $payload->transaction_ref ?? null,
                    'status' => $payload->transaction_status ?? null,
                    'customer' => $payload->gateway_ref ?? null,
                    'pay_channel' => $payload->transaction_type ?? null,
                    'channel' => $payload->meta->extra->channel ?? null,
                    'network' => $payload->meta->extra->network ?? null,
                    'service' => $payload->meta->extra->service_id ?? null,
                    'number' => $payload->meta->extra->number ?? null,
                    'meternumber' => $payload->meta->extra->meternumber ?? null,
                    'provider' => $payload->meta->extra->provider ?? null,
                    'meter_email' => $payload->meta->extra->meter_email ?? null,
                    'mobile' => $payload->meta->extra->mobile ?? null,
                    'meterid' => $payload->meta->extra->meterid ?? null,
                ];

                if (($transactionDetails['channel'] ?? null) !== 'wallet'
                    && ! in_array($transactionDetails['pay_channel'] ?? null, ['dedicated_nuban', 'virtual-account', 'wallet'], true)
                    && ! app(ServiceOrderGuard::class)->claim('squad', $transactionDetails['order_id'] ?? null)) {
                    return response()->json(['status' => 'duplicate_or_unclaimable_order'], 200);
                }

                Log::info($transactionDetails);

                // Find user by email
                $user = User::where('email', $transactionDetails['email'])->first();

                // Check if user exists
                if ($user && $transactionDetails['pay_channel'] === 'virtual-account') {
                    // Check if the transaction has already been processed
                    $existingTransaction = Transaction::where('reference', $transactionDetails['reference'])->first();

                    if (! $existingTransaction) {
                        $transactionId = Str::upper(Str::random(12));
                        app(WalletCreditService::class)->credit('squad', (string) $transactionDetails['reference'], $user, (float) $transactionDetails['amount'], [
                            'order_id' => $transactionId,
                            'status' => 'success',
                            'channel' => 'Bank Transfer',
                            'type' => 'Bank Transfer',
                            'customer' => $transactionDetails['customer'] ?? $user->number,
                            'paid_at' => $transactionDetails['transaction_date'],
                        ]);

                        // Prepare data for email
                        $mailData = [
                            'fName' => $user->fName,
                            'lName' => $user->lName,
                            'transact' => $transactionId,
                            'amount' => $transactionDetails['amount'],
                        ];

                        // Send notification
                        Mail::to($user->email)->send(new Mailer($mailData, 'template.transact', 'Transfer Successfully Completed'));

                        // Send WhatsApp message
                        $whatsAppMessage = view('template.whatsapp.transfer', compact('mailData'))->render();
                        $whatsAppService->whatsApp($user->whatsappNumber, $whatsAppMessage);

                        // Send Telegram message if the user has a telegram_id
                        if ($user && $user->telegram_id) {
                            $telegramMessage = view('template.telegram.transfer', compact('mailData'))->render();
                            Telegram::sendMessage([
                                'chat_id' => $user->telegram_id,
                                'text' => $telegramMessage,
                            ]);
                        }
                    }
                } elseif ($transactionDetails['pay_channel'] === 'transfer') {
                    $existingTransaction = Transaction::where('reference', $transactionDetails['reference'])->first();

                    $transactionData = [
                        'order_id' => $transactionDetails['order_id'],
                        'email' => $transactionDetails['email'],
                        'status' => $transactionDetails['status'],
                        'amount' => $transactionDetails['amount'],
                        'channel' => 'Dynamic Virtual Account',
                        'type' => 'Bank Transfer'.'/'.$transactionDetails['subject'],
                        'reference' => $transactionDetails['reference'],
                        'customer' => $transactionDetails['customer'],
                        'paid_at' => $transactionDetails['transaction_date'],
                    ];

                    if (! $existingTransaction) {
                        if ($transactionDetails['channel'] === 'data') {
                            // Data channel logic
                            $dataprice = Dataprice::where('service_id', $transactionDetails['service'])->where('productCode', $transactionDetails['network'])->first();

                            // Proceed with data logic...
                            if ($dataprice) {
                                $mailData = [
                                    'transact' => $transactionData['order_id'],
                                    'network' => $dataprice->network,
                                    'amount' => $transactionData['amount'],
                                    'datasize' => $dataprice->datasize,
                                    'validity' => $dataprice->validity,
                                    'number' => $transactionDetails['number'],
                                ];

                                $service_id = $dataprice->service_id;
                                $requestType = $dataprice->requestType;
                                $originalAmount = $dataprice->originalPrice;

                                // $data = dataArtime("beneficiary", $transactionDetails['number'], $transactionDetails['network'], $originalAmount, $service_id, $requestType);
                                $data = getdata($transactionDetails['service'], $transactionDetails['network'], $transactionDetails['number']);

                                // if ($data['message'] == 'success' && $data['details']['status']) {
                                //     $transactionData['status'] = 'Approved';
                                // } elseif ($data['message'] == 'success' && !$data['details']['status']) {
                                //     $transactionData['status'] = 'Processing';
                                // } else {
                                //     $transactionData['status'] = 'failure';
                                // }
                                // if (!$data || !isset($data['statuscode'])) {
                                //     Log::error("Data transaction failed: ", $data);
                                //     $transactionData['status'] = 'failure';
                                // } elseif ($data['statuscode'] == '100') {
                                //     $transactionData['status'] = 'Processing';
                                //     $transactionData['tracking'] = $data['orderid'];
                                // } else {
                                //     $transactionData['status'] = 'failure';
                                //     $transactionData['tracking'] = $data['orderid'];
                                // }
                                // elseif ($data['message'] == 'success' && !$data['details']['status']) {
                                //     $transactionData['status'] = 'Processing';
                                // }
                                // else {
                                //     $transactionData['status'] = 'failure';
                                // }

                                if (! $data || ! isset($data['statuscode'])) {
                                    if (isset($data['error']) && str_contains($data['error'], 'cURL error 28')) {
                                        Log::error('Transaction failed due to timeout', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);

                                        // Mark transaction as failed due to timeout
                                        $transactionData['status'] = 'failure';

                                        // Send failure notification
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Service Down'));

                                        // Refund the user and notify them
                                        $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                        if ($refund) {
                                            $transactionData['status'] = 'Refunded';
                                            $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                            Transaction::create($transactionData);
                                            Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['datasize'].' '.$mailData['network'].' Refund Successful'));
                                        } else {
                                            Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                        }

                                        return view('settle.servicesdown');
                                    }

                                    Log::error('Data transaction failed', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);
                                    $transactionData['status'] = 'failure';
                                } elseif ($data['statuscode'] == '100') {
                                    $transactionData['status'] = 'Processing';
                                    $transactionData['tracking'] = $data['orderid'] ?? null;
                                } else {
                                    $transactionData['status'] = 'failure';
                                    $transactionData['tracking'] = $data['orderid'] ?? null;
                                }

                                Transaction::create($transactionData);

                                // Transaction::create($transactionData);

                                // Update third wallet balance
                                if (isset($data['walletbalance'])) {
                                    ThirdWallet::query()->update([
                                        'data' => $data['walletbalance'],
                                        'data_date' => Carbon::now(),
                                    ]);
                                }

                                if ($transactionData['status'] == 'Processing') {
                                    Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.data', $mailData['network'].' Data Top Up Successful'));
                                    if ($transactionData['status'] == 'Approved') {
                                        return view('settle.payment-success', compact('transactionDetails'));
                                    } else {
                                        return view('settle.payment-pending', compact('transactionDetails'));
                                    }
                                } else {
                                    // Send a failure notification email
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                    // Refund the user and notify them
                                    $refund = refundUser($transactionDetails['reference']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['datasize'].' '.$mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    // Show payment failure view
                                    return view('settle.servicesdown');
                                }
                            }
                        } elseif ($transactionDetails['channel'] === 'airtime') {
                            // Airtime channel logic
                            $airtime = Airtimeprice::where('service_id', $transactionDetails['network'])->first();

                            // Proceed with airtime logic...
                            if ($airtime) {
                                $mailData = [
                                    'transact' => $transactionDetails['order_id'],
                                    'network' => $airtime->network,
                                    'amount' => $transactionDetails['amount'],
                                    'number' => $transactionDetails['customer'],
                                ];

                                $service_id = $airtime->service_id;
                                $service_type = $airtime->service_type;
                                $airtimeAmount = (float) ($transactionDetails['requested_amount'] ?? $transactionData['amount']);

                                $airtimedata = dataArtime('phoneNumber', $transactionDetails['number'], $airtimeAmount, $service_id, $service_type);

                                if ($airtimedata['message'] == 'success' && $airtimedata['details']['status']) {
                                    $transactionData['status'] = 'Approved';
                                } elseif ($airtimedata['message'] == 'success' && ! $airtimedata['details']['status']) {
                                    $transactionData['status'] = 'Processing';
                                } else {
                                    $transactionData['status'] = 'failure';
                                }

                                Transaction::create($transactionData);

                                $airtimeBalance = airtimeBalance();

                                // Update third-party wallet balance
                                if (isset($airtimeBalance['details']['balance'])) {
                                    ThirdWallet::query()->update([
                                        'airtime' => $airtimeBalance['details']['balance'],
                                        'airtime_date' => Carbon::now(),
                                    ]);
                                }

                                if ($transactionData['status'] == 'Approved' || $transactionData['status'] == 'Processing') {
                                    Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.airtime', $mailData['network'].' Airtime Top Up Successful'));
                                    if ($transactionData['status'] == 'Approved') {
                                        return view('settle.payment-success', compact('transactionDetails'));
                                    } else {
                                        return view('settle.payment-pending', compact('transactionDetails'));
                                    }
                                } else {
                                    // Send a failure notification email
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                    // Refund the user and notify them
                                    $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    // Show payment failure view
                                    return view('settle.servicesdown');
                                }
                            }
                        } elseif ($transactionDetails['channel'] === 'electricity') {
                            $electricity = Electricity::where('service_id', $transactionDetails['provider'])->first();

                            if ($electricity) {
                                $mailData = [
                                    'transact' => $transactionDetails['order_id'],
                                    'network' => $electricity->provider,
                                    'amount' => $transactionData['amount'],
                                    'meternumber' => $transactionDetails['meternumber'],
                                ];
                                $transcriptId = Str::random(10);

                                // $electricitydata = $electric = electricity($transactionDetails['provider'], $transactionDetails['meternumber'], $transactionData['amount'], $transactionDetails['meter_email'], $transactionDetails['mobile'], $transcriptId, $transactionDetails['meterid']);
                                $electricAmount = (float) ($transactionDetails['requested_amount'] ?? $transactionData['amount']);
                                $electricitydata = payelect($transactionDetails['provider'], $transactionDetails['meternumber'], $electricAmount, $transactionDetails['mobile']);

                                if (isset($electricitydata['code']) && in_array((string) $electricitydata['code'], ['000', '099'], true) && is_array($electricitydata['content'] ?? null) && isset($electricitydata['content']['transactions']['status'])) {
                                    if ($electricitydata['code'] == '000' && $electricitydata['content']['transactions']['status']) {
                                        $transactionData['status'] = 'Approved';
                                    } elseif ((string) $electricitydata['code'] === '099') {
                                        $transactionData['status'] = 'Processing';
                                    } else {
                                        $transactionData['status'] = 'failure';
                                    }

                                    Transaction::create($transactionData);

                                    $vtpass = getBalance();
                                    ThirdWallet::query()->update([
                                        'electricity' => $vtpass['contents']['balance'],
                                        'electricity_date' => Carbon::now(),
                                    ]);

                                    $mailData = [
                                        'transact' => $transactionDetails['order_id'],
                                        'provider' => $electricity->provider,
                                        'token' => $electricitydata['token'],
                                        'amount' => $transactionData['amount'],
                                    ];

                                    if ($transactionData['status'] == 'Approved') {
                                        Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'].' Electricity Top Up Successful'));

                                        return view('settle.payment-success', compact('transactionDetails'));
                                    } elseif ($transactionData['status'] == 'Processing') {
                                        Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'].' Electricity Top Up Processing'));

                                        return view('settle.payment-pending', compact('transactionDetails'));
                                    } else {
                                        // Send a failure notification email
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                        $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                        if ($refund) {
                                            $transactionData['status'] = 'Refunded';
                                            $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                            Transaction::create($transactionData);
                                            Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['provider'].' Refund Successful'));
                                        } else {
                                            Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                        }

                                        // Show payment failure view
                                        return view('settle.servicesdown');
                                    }
                                } else {
                                    // Send a failure notification email
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                    // Refund the user and notify them
                                    $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    // Show payment failure view
                                    return view('settle.servicesdown');
                                }
                            }
                        } elseif ($transactionDetails['channel'] === 'wallet' && $user) {
                            // Wallet channel logic
                            $mailData = [
                                'transact' => $transactionDetails['order_id'],
                                'amount' => $transactionDetails['amount'], // Convert amount back to naira from kobo
                                'fname' => $user->fName,
                                'lname' => $user->lName,
                            ];

                            // Increment user's wallet balance
                            app(WalletCreditService::class)->credit('squad', (string) $transactionDetails['reference'], $user, (float) $transactionDetails['amount'], [
                                'order_id' => $transactionData['order_id'] ?? $transactionDetails['order_id'] ?? null,
                                'status' => 'success',
                                'channel' => $transactionData['channel'] ?? 'wallet',
                                'type' => 'Wallet Top Up',
                                'customer' => $transactionDetails['customer'] ?? $user->number,
                                'paid_at' => $transactionDetails['transaction_date'] ?? now(),
                            ]);

                            // Send email notification
                            Mail::to($user->email)->send(new Mailer($mailData, 'template.wallet', 'Wallet Top Up Successful'));

                            return view('settle.payment-success', compact('transactionDetails'));
                        }
                    }
                } elseif ($transactionDetails['pay_channel'] === 'ussd') {
                    $existingTransaction = Transaction::where('reference', $transactionDetails['reference'])->first();

                    $transactionData = [
                        'order_id' => $transactionDetails['order_id'],
                        'email' => $transactionDetails['email'],
                        'status' => $transactionDetails['status'],
                        'amount' => $transactionDetails['amount'],
                        'channel' => 'ussd',
                        'type' => 'USSD'.'/'.$transactionDetails['subject'],
                        'reference' => $transactionDetails['reference'],
                        'customer' => $transactionDetails['customer'],
                        'paid_at' => $transactionDetails['transaction_date'],
                    ];

                    if (! $existingTransaction) {
                        if ($transactionDetails['channel'] === 'data') {
                            $dataprice = Dataprice::where('service_id', $transactionDetails['service'])->where('productCode', $transactionDetails['network'])->first();

                            $mailData = [
                                'transact' => $transactionDetails['order_id'],
                                'network' => $dataprice->network,
                                'amount' => $transactionDetails['amount'],
                                'datasize' => $dataprice->datasize,
                                'validity' => $dataprice->validity,
                                'number' => $transactionDetails['number'],
                            ];

                            $service_id = $dataprice->service_id;
                            $requestType = $dataprice->requestType;
                            $originalAmount = $dataprice->originalPrice;

                            // $data = dataArtime("beneficiary", $transactionDetails['number'], $transactionDetails['network'], $originalAmount, $service_id, $requestType);
                            $data = getdata($transactionDetails['service'], $transactionDetails['network'], $transactionDetails['number']);

                            // if ($data['message'] == 'success' && $data['details']['status']) {
                            //     $transactionData['status'] = 'Approved';
                            // } elseif ($data['message'] == 'success' && !$data['details']['status']) {
                            //     $transactionData['status'] = 'Processing';
                            // } else {
                            //     $transactionData['status'] = 'failure';
                            // }

                            // if (!$data || !isset($data['statuscode'])) {
                            //     Log::error("Data transaction failed: ", $data);
                            //     $transactionData['status'] = 'failure';
                            // } elseif ($data['statuscode'] == '100') {
                            //     $transactionData['status'] = 'Processing';
                            //     $transactionData['tracking'] = $data['orderid'];
                            // } else {
                            //     $transactionData['status'] = 'failure';
                            //     $transactionData['tracking'] = $data['orderid'];
                            // }
                            // elseif ($data['message'] == 'success' && !$data['details']['status']) {
                            //     $transactionData['status'] = 'Processing';
                            // }
                            // else {
                            //     $transactionData['status'] = 'failure';
                            // }

                            if (! $data || ! isset($data['statuscode'])) {
                                if (isset($data['error']) && str_contains($data['error'], 'cURL error 28')) {
                                    Log::error('Transaction failed due to timeout', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);

                                    // Mark transaction as failed due to timeout
                                    $transactionData['status'] = 'failure';

                                    // Send failure notification
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Service Down'));

                                    // Refund user
                                    $refund = refundUser($transactionDetails['reference']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['datasize'].' '.$mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    return view('settle.servicesdown');
                                }

                                Log::error('Data transaction failed', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);
                                $transactionData['status'] = 'failure';
                            } elseif ($data['statuscode'] == '100') {
                                $transactionData['status'] = 'Processing';
                                $transactionData['tracking'] = $data['orderid'] ?? null;
                            } else {
                                $transactionData['status'] = 'failure';
                                $transactionData['tracking'] = $data['orderid'] ?? null;
                            }

                            Transaction::create($transactionData);

                            // Update third wallet balance
                            if (isset($data['walletbalance'])) {
                                ThirdWallet::query()->update([
                                    'data' => $data['walletbalance'],
                                    'data_date' => Carbon::now(),
                                ]);
                            }

                            if ($transactionData['status'] == 'Processing') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.data', $mailData['network'].' Data Top Up Successful'));
                                if ($transactionData['status'] == 'Approved') {
                                    return view('settle.payment-success', compact('transactionDetails'));
                                } else {
                                    return view('settle.payment-pending', compact('transactionDetails'));
                                }
                            } else {
                                // Send a failure notification email
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                // Refund the user and notify them
                                $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                if ($refund) {
                                    $transactionData['status'] = 'Refunded';
                                    $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                    Transaction::create($transactionData);
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['datasize'].' '.$mailData['network'].' Refund Successful'));
                                } else {
                                    Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                }

                                // Show payment failure view
                                return view('settle.servicesdown');
                            }
                        } elseif ($transactionDetails['channel'] === 'airtime') {
                            $airtime = Airtimeprice::where('service_id', $transactionDetails['network'])->first();

                            $mailData = [
                                'transact' => $transactionDetails['order_id'],
                                'network' => $airtime->network,
                                'amount' => $transactionDetails['amount'],
                                'number' => $transactionDetails['number'],
                            ];

                            $service_id = $airtime->service_id;
                            $service_type = $airtime->service_type;

                            $airtimedata = dataArtime('phoneNumber', $transactionDetails['number'], (float) $transactionData['amount'], $service_id, $service_type);

                            if ($airtimedata['message'] == 'success' && $airtimedata['details']['status']) {
                                $transactionData['status'] = 'Approved';
                            } elseif ($airtimedata['message'] == 'success' && ! $airtimedata['details']['status']) {
                                $transactionData['status'] = 'Processing';
                            } else {
                                $transactionData['status'] = 'failure';
                            }

                            Transaction::create($transactionData);

                            $airtimeBalance = airtimeBalance();

                            // Update third-party wallet balance
                            if (isset($airtimeBalance['details']['balance'])) {
                                ThirdWallet::query()->update([
                                    'airtime' => $airtimeBalance['details']['balance'],
                                    'airtime_date' => Carbon::now(),
                                ]);
                            }

                            if ($transactionData['status'] == 'Approved' || $transactionData['status'] == 'Processing') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.airtime', $mailData['network'].' Airtime Top Up Successful'));
                                if ($transactionData['status'] == 'Approved') {
                                    return view('settle.payment-success', compact('transactionDetails'));
                                } else {
                                    return view('settle.payment-pending', compact('transactionDetails'));
                                }
                            } else {
                                // Send a failure notification email
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                // Refund the user and notify them
                                $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                if ($refund) {
                                    $transactionData['status'] = 'Refunded';
                                    $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                    Transaction::create($transactionData);
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['network'].' Refund Successful'));
                                } else {
                                    Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                }

                                // Show payment failure view
                                return view('settle.servicesdown');
                            }
                        } elseif ($transactionDetails['channel'] === 'electricity') {
                            $electricity = Electricity::where('service_id', $transactionDetails['provider'])->first();

                            if ($electricity) {
                                $mailData = [
                                    'transact' => $transactionDetails['order_id'],
                                    'network' => $electricity->provider,
                                    'amount' => $transactionData['amount'],
                                    'meternumber' => $transactionDetails['meternumber'],
                                ];
                                $transcriptId = Str::random(10);

                                // $electricitydata = electricity($transactionDetails['provider'], $transactionDetails['meternumber'], $transactionData['amount'], $transactionDetails['meter_email'], $transactionDetails['mobile'], $transcriptId, $transactionDetails['meterid']);
                                $electricAmount = (float) ($transactionDetails['requested_amount'] ?? $transactionData['amount']);
                                $electricitydata = payelect($transactionDetails['provider'], $transactionDetails['meternumber'], $electricAmount, $transactionDetails['mobile']);

                                if (isset($electricitydata['code']) && in_array((string) $electricitydata['code'], ['000', '099'], true) && is_array($electricitydata['content'] ?? null) && isset($electricitydata['content']['transactions']['status'])) {
                                    if ($electricitydata['code'] == '000' && $electricitydata['content']['transactions']['status']) {
                                        $transactionData['status'] = 'Approved';
                                    } elseif ((string) $electricitydata['code'] === '099') {
                                        $transactionData['status'] = 'Processing';
                                    } else {
                                        $transactionData['status'] = 'failure';
                                    }

                                    Transaction::create($transactionData);

                                    $vtpass = getBalance();
                                    ThirdWallet::query()->update([
                                        'electricity' => $vtpass['contents']['balance'],
                                        'electricity_date' => Carbon::now(),
                                    ]);

                                    $mailData = [
                                        'transact' => $transactionDetails['order_id'],
                                        'provider' => $electricity->provider,
                                        'token' => $electricitydata['token'],
                                        'amount' => $transactionData['amount'],
                                    ];

                                    if ($transactionData['status'] == 'Approved') {
                                        Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'].' Electricity Top Up Successful'));

                                        return view('settle.payment-success', compact('transactionDetails'));
                                    } elseif ($transactionData['status'] == 'Processing') {
                                        Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'].' Electricity Top Up Processing'));

                                        return view('settle.payment-pending', compact('transactionDetails'));
                                    } else {
                                        // Send a failure notification email
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                        // Refund the user and notify them
                                        $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                        if ($refund) {
                                            $transactionData['status'] = 'Refunded';
                                            $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                            Transaction::create($transactionData);
                                            Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['provider'].' Refund Successful'));
                                        } else {
                                            Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                        }

                                        // Show payment failure view
                                        return view('settle.servicesdown');
                                    }
                                } else {
                                    // Send a failure notification email
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                    // Refund the user and notify them
                                    $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    // Show payment failure view
                                    return view('settle.servicesdown');
                                }
                            }
                        } elseif ($transactionDetails['channel'] === 'wallet' && $user) {
                            // Wallet channel logic
                            $mailData = [
                                'transact' => $transactionDetails['transaction_date'],
                                'amount' => $transactionDetails['amount'], // Convert amount back to naira from kobo
                                'fname' => $user->fName,
                                'lname' => $user->lName,
                            ];

                            // Increment user's wallet balance
                            app(WalletCreditService::class)->credit('squad', (string) $transactionDetails['reference'], $user, (float) $transactionDetails['amount'], [
                                'order_id' => $transactionData['order_id'] ?? $transactionDetails['order_id'] ?? null,
                                'status' => 'success',
                                'channel' => $transactionData['channel'] ?? 'wallet',
                                'type' => 'Wallet Top Up',
                                'customer' => $transactionDetails['customer'] ?? $user->number,
                                'paid_at' => $transactionDetails['transaction_date'] ?? now(),
                            ]);

                            // Send email notification
                            Mail::to($user->email)->send(new Mailer($mailData, 'template.wallet', 'Wallet Top Up Successful'));

                            return view('settle.payment-success', compact('transactionDetails'));
                        }
                    }
                } elseif ($transactionDetails['pay_channel'] === 'bank') {
                    $existingTransaction = Transaction::where('reference', $transactionDetails['reference'])->first();

                    $transactionData = [
                        'order_id' => $transactionDetails['order_id'],
                        'email' => $transactionDetails['email'],
                        'status' => $transactionDetails['status'],
                        'amount' => $transactionDetails['amount'],
                        'channel' => 'bank',
                        'type' => 'Bank'.'/'.$transactionDetails['subject'],
                        'reference' => $transactionDetails['reference'],
                        'customer' => $transactionDetails['customer'],
                        'paid_at' => $transactionDetails['transaction_date'],
                    ];

                    if (! $existingTransaction) {
                        if ($transactionDetails['channel'] === 'data') {
                            $dataprice = Dataprice::where('service_id', $transactionDetails['service'])->where('productCode', $transactionDetails['network'])->first();

                            $mailData = [
                                'transact' => $transactionDetails['order_id'],
                                'network' => $dataprice->network,
                                'amount' => $transactionDetails['amount'],
                                'datasize' => $dataprice->datasize,
                                'validity' => $dataprice->validity,
                                'number' => $transactionDetails['number'],
                            ];

                            $service_id = $dataprice->service_id;
                            $requestType = $dataprice->requestType;
                            $originalAmount = $dataprice->originalPrice;

                            // $data = dataArtime("beneficiary", $transactionDetails['number'], $transactionDetails['network'], $originalAmount, $service_id, $requestType);
                            $data = getdata($transactionDetails['service'], $transactionDetails['network'], $transactionDetails['number']);

                            // if ($data['message'] == 'success' && $data['details']['status']) {
                            //     $transactionData['status'] = 'Approved';
                            // } elseif ($data['message'] == 'success' && !$data['details']['status']) {
                            //     $transactionData['status'] = 'Processing';
                            // } else {
                            //     $transactionData['status'] = 'failure';
                            // }

                            // if (!$data || !isset($data['statuscode'])) {
                            //     Log::error("Data transaction failed: ", $data);
                            //     $transactionData['status'] = 'failure';
                            // } elseif ($data['statuscode'] == '100') {
                            //     $transactionData['status'] = 'Processing';
                            //     $transactionData['tracking'] = $data['orderid'];
                            // } else {
                            //     $transactionData['status'] = 'failure';
                            //     $transactionData['tracking'] = $data['orderid'];
                            // }
                            // elseif ($data['message'] == 'success' && !$data['details']['status']) {
                            //     $transactionData['status'] = 'Processing';
                            // }
                            // else {
                            //     $transactionData['status'] = 'failure';
                            // }

                            if (! $data || ! isset($data['statuscode'])) {
                                if (isset($data['error']) && str_contains($data['error'], 'cURL error 28')) {
                                    Log::error('Transaction failed due to timeout', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);

                                    // Mark transaction as failed due to timeout
                                    $transactionData['status'] = 'failure';

                                    // Send failure notification
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Service Down'));

                                    // Refund user
                                    $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['datasize'].' '.$mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    return view('settle.servicesdown');
                                }

                                Log::error('Data transaction failed', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);
                                $transactionData['status'] = 'failure';
                            } elseif ($data['statuscode'] == '100') {
                                $transactionData['status'] = 'Processing';
                                $transactionData['tracking'] = $data['orderid'] ?? null;
                            } else {
                                $transactionData['status'] = 'failure';
                                $transactionData['tracking'] = $data['orderid'] ?? null;
                            }

                            Transaction::create($transactionData);

                            // Update third wallet balance
                            if (isset($data['walletbalance'])) {
                                ThirdWallet::query()->update([
                                    'data' => $data['walletbalance'],
                                    'data_date' => Carbon::now(),
                                ]);
                            }

                            if ($transactionData['status'] == 'Processing') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.data', $mailData['network'].' Data Top Up Successful'));
                                if ($transactionData['status'] == 'Approved') {
                                    return view('settle.payment-success', compact('transactionDetails'));
                                } else {
                                    return view('settle.payment-pending', compact('transactionDetails'));
                                }
                            } else {
                                // Send a failure notification email
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                // Refund the user and notify them
                                $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                if ($refund) {
                                    $transactionData['status'] = 'Refunded';
                                    $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                    Transaction::create($transactionData);
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['datasize'].' '.$mailData['network'].' Refund Successful'));
                                } else {
                                    Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                }

                                // Show payment failure view
                                return view('settle.servicesdown');
                            }
                        } elseif ($transactionDetails['channel'] === 'airtime') {
                            $airtime = Airtimeprice::where('service_id', $transactionDetails['network'])->first();

                            $mailData = [
                                'transact' => $transactionDetails['order_id'],
                                'network' => $airtime->network,
                                'amount' => $transactionDetails['amount'],
                                'number' => $transactionDetails['number'],
                            ];

                            $service_id = $airtime->service_id;
                            $service_type = $airtime->service_type;

                            $airtimedata = dataArtime('phoneNumber', $transactionDetails['number'], (float) $transactionData['amount'], $service_id, $service_type);

                            if ($airtimedata['message'] == 'success' && $airtimedata['details']['status']) {
                                $transactionData['status'] = 'Approved';
                            } elseif ($airtimedata['message'] == 'success' && ! $airtimedata['details']['status']) {
                                $transactionData['status'] = 'Processing';
                            } else {
                                $transactionData['status'] = 'failure';
                            }

                            Transaction::create($transactionData);

                            $airtimeBalance = airtimeBalance();

                            // Update third-party wallet balance
                            if (isset($airtimeBalance['details']['balance'])) {
                                ThirdWallet::query()->update([
                                    'airtime' => $airtimeBalance['details']['balance'],
                                    'airtime_date' => Carbon::now(),
                                ]);
                            }

                            if ($transactionData['status'] == 'Approved' || $transactionData['status'] == 'Processing') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.airtime', $mailData['network'].' Airtime Top Up Successful'));
                                if ($transactionData['status'] == 'Approved') {
                                    return view('settle.payment-success', compact('transactionDetails'));
                                } else {
                                    return view('settle.payment-pending', compact('transactionDetails'));
                                }
                            } else {
                                // Send a failure notification email
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                // Refund the user and notify them
                                $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                if ($refund) {
                                    $transactionData['status'] = 'Refunded';
                                    $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                    Transaction::create($transactionData);
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['network'].' Refund Successful'));
                                } else {
                                    Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                }

                                // Show payment failure view
                                return view('settle.servicesdown');
                            }
                        } elseif ($transactionDetails['channel'] === 'electricity') {
                            $electricity = Electricity::where('service_id', $transactionDetails['provider'])->first();

                            if ($electricity) {
                                $mailData = [
                                    'transact' => $transactionDetails['order_id'],
                                    'network' => $electricity->provider,
                                    'amount' => $transactionData['amount'],
                                    'meternumber' => $transactionDetails['meternumber'],
                                ];
                                $transcriptId = Str::random(10);

                                // $electricitydata = electricity($transactionDetails['provider'], $transactionDetails['meternumber'], $transactionData['amount'], $transactionDetails['meter_email'], $transactionDetails['mobile'], $transcriptId, $transactionDetails['meterid']);
                                $electricAmount = (float) ($transactionDetails['requested_amount'] ?? $transactionData['amount']);
                                $electricitydata = payelect($transactionDetails['provider'], $transactionDetails['meternumber'], $electricAmount, $transactionDetails['mobile']);

                                if (isset($electricitydata['code']) && in_array((string) $electricitydata['code'], ['000', '099'], true) && is_array($electricitydata['content'] ?? null) && isset($electricitydata['content']['transactions']['status'])) {
                                    if ($electricitydata['code'] == '000' && $electricitydata['content']['transactions']['status']) {
                                        $transactionData['status'] = 'Approved';
                                    } elseif ((string) $electricitydata['code'] === '099') {
                                        $transactionData['status'] = 'Processing';
                                    } else {
                                        $transactionData['status'] = 'failure';
                                    }

                                    Transaction::create($transactionData);

                                    $vtpass = getBalance();
                                    ThirdWallet::query()->update([
                                        'electricity' => $vtpass['contents']['balance'],
                                        'electricity_date' => Carbon::now(),
                                    ]);

                                    $mailData = [
                                        'transact' => $transactionDetails['order_id'],
                                        'provider' => $electricity->provider,
                                        'token' => $electricitydata['token'],
                                        'amount' => $transactionData['amount'],
                                    ];

                                    if ($transactionData['status'] == 'Approved') {
                                        Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'].' Electricity Top Up Successful'));

                                        return view('settle.payment-success', compact('transactionDetails'));
                                    } elseif ($transactionData['status'] == 'Processing') {
                                        Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'].' Electricity Top Up Processing'));

                                        return view('settle.payment-pending', compact('transactionDetails'));
                                    } else {
                                        // Send a failure notification email
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                        // Refund the user and notify them
                                        $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                        if ($refund) {
                                            $transactionData['status'] = 'Refunded';
                                            $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                            Transaction::create($transactionData);
                                            Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['provider'].' Refund Successful'));
                                        } else {
                                            Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                        }

                                        // Show payment failure view
                                        return view('settle.servicesdown');
                                    }
                                } else {
                                    // Send a failure notification email
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                    // Refund the user and notify them
                                    $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    // Show payment failure view
                                    return view('settle.servicesdown');
                                }
                            }
                        } elseif ($transactionDetails['channel'] === 'wallet' && $user) {
                            // Wallet channel logic
                            $mailData = [
                                'transact' => $transactionDetails['transaction_date'],
                                'amount' => $transactionDetails['amount'], // Convert amount back to naira from kobo
                                'fname' => $user->fName,
                                'lname' => $user->lName,
                            ];

                            // Increment user's wallet balance
                            app(WalletCreditService::class)->credit('squad', (string) $transactionDetails['reference'], $user, (float) $transactionDetails['amount'], [
                                'order_id' => $transactionData['order_id'] ?? $transactionDetails['order_id'] ?? null,
                                'status' => 'success',
                                'channel' => $transactionData['channel'] ?? 'wallet',
                                'type' => 'Wallet Top Up',
                                'customer' => $transactionDetails['customer'] ?? $user->number,
                                'paid_at' => $transactionDetails['transaction_date'] ?? now(),
                            ]);

                            // Send email notification
                            Mail::to($user->email)->send(new Mailer($mailData, 'template.wallet', 'Wallet Top Up Successful'));

                            return view('settle.payment-success', compact('transactionDetails'));
                        }
                    }
                } elseif ($transactionDetails['pay_channel'] === 'card') {
                    $existingTransaction = Transaction::where('reference', $transactionDetails['reference'])->first();

                    $transactionData = [
                        'order_id' => $transactionDetails['order_id'],
                        'email' => $transactionDetails['email'],
                        'status' => $transactionDetails['status'],
                        'amount' => $transactionDetails['amount'],
                        'channel' => 'card',
                        'type' => 'Card'.'/'.$transactionDetails['subject'],
                        'reference' => $transactionDetails['reference'],
                        'customer' => $transactionDetails['customer'],
                        'paid_at' => $transactionDetails['transaction_date'],
                    ];

                    if (! $existingTransaction) {
                        if ($transactionDetails['channel'] === 'data') {
                            $dataprice = Dataprice::where('service_id', $transactionDetails['service'])->where('productCode', $transactionDetails['network'])->first();

                            $mailData = [
                                'transact' => $transactionDetails['order_id'],
                                'network' => $dataprice->network,
                                'amount' => $transactionDetails['amount'],
                                'datasize' => $dataprice->datasize,
                                'validity' => $dataprice->validity,
                                'number' => $transactionDetails['number'],
                            ];

                            $service_id = $dataprice->service_id;
                            $requestType = $dataprice->requestType;
                            $originalAmount = $dataprice->originalPrice;

                            // $data = dataArtime("beneficiary", $transactionDetails['number'], $transactionDetails['network'], $originalAmount, $service_id, $requestType);
                            $data = getdata($transactionDetails['service'], $transactionDetails['network'], $transactionDetails['number']);

                            // if ($data['message'] == 'success' && $data['details']['status']) {
                            //     $transactionData['status'] = 'Approved';
                            // } elseif ($data['message'] == 'success' && !$data['details']['status']) {
                            //     $transactionData['status'] = 'Processing';
                            // } else {
                            //     $transactionData['status'] = 'failure';
                            // }

                            // if (!$data || !isset($data['statuscode'])) {
                            //     Log::error("Data transaction failed: ", $data);
                            //     $transactionData['status'] = 'failure';
                            // } elseif ($data['statuscode'] == '100') {
                            //     $transactionData['status'] = 'Processing';
                            //     $transactionData['tracking'] = $data['orderid'];
                            // } else {
                            //     $transactionData['status'] = 'failure';
                            //     $transactionData['tracking'] = $data['orderid'];
                            // }
                            // elseif ($data['message'] == 'success' && !$data['details']['status']) {
                            //     $transactionData['status'] = 'Processing';
                            // }
                            // else {
                            //     $transactionData['status'] = 'failure';
                            // }

                            if (! $data || ! isset($data['statuscode'])) {
                                if (isset($data['error']) && str_contains($data['error'], 'cURL error 28')) {
                                    Log::error('Transaction failed due to timeout', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);

                                    // Mark transaction as failed due to timeout
                                    $transactionData['status'] = 'failure';

                                    // Send failure notification
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Service Down'));

                                    // Refund user
                                    $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['datasize'].' '.$mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    return view('settle.servicesdown');
                                }

                                Log::error('Data transaction failed', ['provider_status' => is_array($data) ? ($data['statuscode'] ?? null) : null]);
                                $transactionData['status'] = 'failure';
                            } elseif ($data['statuscode'] == '100') {
                                $transactionData['status'] = 'Processing';
                                $transactionData['tracking'] = $data['orderid'] ?? null;
                            } else {
                                $transactionData['status'] = 'failure';
                                $transactionData['tracking'] = $data['orderid'] ?? null;
                            }

                            Transaction::create($transactionData);

                            // Update third wallet balance
                            if (isset($data['walletbalance'])) {
                                ThirdWallet::query()->update([
                                    'data' => $data['walletbalance'],
                                    'data_date' => Carbon::now(),
                                ]);
                            }

                            if ($transactionData['status'] == 'Processing') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.data', $mailData['network'].' Data Top Up Successful'));
                                if ($transactionData['status'] == 'Approved') {
                                    return view('settle.payment-success', compact('transactionDetails'));
                                } else {
                                    return view('settle.payment-pending', compact('transactionDetails'));
                                }
                            } else {
                                // Send a failure notification email
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                // Refund the user and notify them
                                $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                if ($refund) {
                                    $transactionData['status'] = 'Refunded';
                                    $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                    Transaction::create($transactionData);
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['datasize'].' '.$mailData['network'].' Refund Successful'));
                                } else {
                                    Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                }

                                // Show payment failure view
                                return view('settle.servicesdown');
                            }
                        } elseif ($transactionDetails['channel'] === 'airtime') {
                            $airtime = Airtimeprice::where('service_id', $transactionDetails['network'])->first();

                            $mailData = [
                                'transact' => $transactionDetails['order_id'],
                                'network' => $airtime->network,
                                'amount' => $transactionDetails['amount'],
                                'number' => $transactionDetails['number'],
                            ];

                            $service_id = $airtime->service_id;
                            $service_type = $airtime->service_type;

                            $airtimedata = dataArtime('phoneNumber', $transactionDetails['number'], (float) $transactionData['amount'], $service_id, $service_type);

                            if ($airtimedata['message'] == 'success' && $airtimedata['details']['status']) {
                                $transactionData['status'] = 'Approved';
                            } elseif ($airtimedata['message'] == 'success' && ! $airtimedata['details']['status']) {
                                $transactionData['status'] = 'Processing';
                            } else {
                                $transactionData['status'] = 'failure';
                            }

                            Transaction::create($transactionData);

                            $airtimeBalance = airtimeBalance();

                            // Update third-party wallet balance
                            if (isset($airtimeBalance['details']['balance'])) {
                                ThirdWallet::query()->update([
                                    'airtime' => $airtimeBalance['details']['balance'],
                                    'airtime_date' => Carbon::now(),
                                ]);
                            }

                            if ($transactionData['status'] == 'Approved' || $transactionData['status'] == 'Processing') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.airtime', $mailData['network'].' Airtime Top Up Successful'));
                                if ($transactionData['status'] == 'Approved') {
                                    return view('settle.payment-success', compact('transactionDetails'));
                                } else {
                                    return view('settle.payment-pending', compact('transactionDetails'));
                                }
                            } else {
                                // Send a failure notification email
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                // Refund the user and notify them
                                $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                if ($refund) {
                                    $transactionData['status'] = 'Refunded';
                                    $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                    Transaction::create($transactionData);
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['network'].' Refund Successful'));
                                } else {
                                    Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                }

                                // Show payment failure view
                                return view('settle.servicesdown');
                            }
                        } elseif ($transactionDetails['channel'] === 'electricity') {
                            $electricity = Electricity::where('service_id', $transactionDetails['provider'])->first();

                            if ($electricity) {
                                $mailData = [
                                    'transact' => $transactionDetails['order_id'],
                                    'network' => $electricity->provider,
                                    'amount' => $transactionData['amount'],
                                    'meternumber' => $transactionDetails['meternumber'],
                                ];
                                $transcriptId = Str::random(10);

                                // $electricitydata = electricity($transactionDetails['provider'], $transactionDetails['meternumber'], $transactionData['amount'], $transactionDetails['meter_email'], $transactionDetails['mobile'], $transcriptId, $transactionDetails['meterid']);
                                $electricAmount = (float) ($transactionDetails['requested_amount'] ?? $transactionData['amount']);
                                $electricitydata = payelect($transactionDetails['provider'], $transactionDetails['meternumber'], $electricAmount, $transactionDetails['mobile']);

                                if (isset($electricitydata['code']) && in_array((string) $electricitydata['code'], ['000', '099'], true) && is_array($electricitydata['content'] ?? null) && isset($electricitydata['content']['transactions']['status'])) {
                                    if ($electricitydata['code'] == '000' && $electricitydata['content']['transactions']['status']) {
                                        $transactionData['status'] = 'Approved';
                                    } elseif ((string) $electricitydata['code'] === '099') {
                                        $transactionData['status'] = 'Processing';
                                    } else {
                                        $transactionData['status'] = 'failure';
                                    }

                                    Transaction::create($transactionData);

                                    $vtpass = getBalance();
                                    ThirdWallet::query()->update([
                                        'electricity' => $vtpass['contents']['balance'],
                                        'electricity_date' => Carbon::now(),
                                    ]);

                                    $mailData = [
                                        'transact' => $transactionDetails['order_id'],
                                        'provider' => $electricity->provider,
                                        'token' => $electricitydata['token'],
                                        'amount' => $transactionData['amount'],
                                    ];

                                    if ($transactionData['status'] == 'Approved') {
                                        Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'].' Electricity Top Up Successful'));

                                        return view('settle.payment-success', compact('transactionDetails'));
                                    } elseif ($transactionData['status'] == 'Processing') {
                                        Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'].' Electricity Top Up Processing'));

                                        return view('settle.payment-pending', compact('transactionDetails'));
                                    } else {
                                        // Send a failure notification email
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                        // Refund the user and notify them
                                        $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                        if ($refund) {
                                            $transactionData['status'] = 'Refunded';
                                            $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                            Transaction::create($transactionData);
                                            Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['provider'].' Refund Successful'));
                                        } else {
                                            Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                        }

                                        // Show payment failure view
                                        return view('settle.servicesdown');
                                    }
                                } else {
                                    // Send a failure notification email
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                    // Refund the user and notify them
                                    $refund = gtBankRefund($transactionDetails['customer_code'], $transactionDetails['reference'], $transactionDetails['amount']);
                                    if ($refund) {
                                        $transactionData['status'] = 'Refunded';
                                        $transactionData['type'] = 'Refund/ '.$transactionDetails['subject'];
                                        Transaction::create($transactionData);
                                        Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.refund', $mailData['network'].' Refund Successful'));
                                    } else {
                                        Log::error('Refund failed for transaction reference: '.$transactionDetails['reference']);
                                    }

                                    // Show payment failure view
                                    return view('settle.servicesdown');
                                }
                            }
                        } elseif ($transactionDetails['channel'] === 'wallet' && $user) {
                            // Wallet channel logic
                            $mailData = [
                                'transact' => $transactionDetails['transaction_date'],
                                'amount' => $transactionDetails['amount'], // Convert amount back to naira from kobo
                                'fname' => $user->fName,
                                'lname' => $user->lName,
                            ];

                            // Increment user's wallet balance
                            app(WalletCreditService::class)->credit('squad', (string) $transactionDetails['reference'], $user, (float) $transactionDetails['amount'], [
                                'order_id' => $transactionData['order_id'] ?? $transactionDetails['order_id'] ?? null,
                                'status' => 'success',
                                'channel' => $transactionData['channel'] ?? 'wallet',
                                'type' => 'Wallet Top Up',
                                'customer' => $transactionDetails['customer'] ?? $user->number,
                                'paid_at' => $transactionDetails['transaction_date'] ?? now(),
                            ]);

                            // Send email notification
                            Mail::to($user->email)->send(new Mailer($mailData, 'template.wallet', 'Wallet Top Up Successful'));

                            return view('settle.payment-success', compact('transactionDetails'));
                        }
                    }
                }
            }

            // HTTP response code
            http_response_code(200);

            return response()->json(['message' => 'Webhook received'], 200);
        } catch (\Exception $e) {
            Log::error('Error in webHandle: '.$e->getMessage());

            return view('settle.servicesdown');
        }
    }

    public function support()
    {
        return view('support');
    }

    public function sendSupport(Request $request)
    {
        $request->validate([
            'subject' => 'required|string',
            'yourName' => 'required|string',
            'yourEmail' => 'required|email',
            'mobileNumber' => 'required|string',
            'yourProblem' => 'required|string',
            'g-recaptcha-response' => 'required|captcha',
        ]);

        $mailData = [
            'subject' => $request->subject,
            'name' => $request->yourName,
            'email' => $request->yourEmail,
            'mobile' => $request->mobileNumber,
            'message' => $request->yourProblem,
        ];

        // dd($mailData);

        // Send confirmation email to the user

        Mail::to($mailData['email'])->send(new Mailer($mailData, 'template.supportreceived', 'Support Request Received'));
        Mail::to('support@tellar.ng')->send(new Mailer($mailData, 'template.supportrequest', 'New Support Request From '.$mailData['name']));

        // return to view
        return view('template.supportfeedback');
    }

    // public function sim()
    // {
    //     // dd(getSim());
    //     // $data = getSim();
    //     // Log::info('Sim Respond' . json_encode($data));

    //     $data = getSim();
    //     $port = 0;

    //     // $sim = checkSimStatus($port);
    //     $sim = collect($data['info'] ?? [])->firstWhere('port', $port);

    //     Log::info("Sim Port {$port} Info: " . json_encode($sim));
    // }

    // public function ussd()
    // {
    //     // $text = '*456*1*2*100*08060000000*1*1234#';
    //     $number = '08140198204';
    //     $datasize = '100';
    //     $text = '*312*' . $number . '*' . $datasize . '#';
    //     // $text = '*123#';
    //     $port = 0;

    //     $data = sendUssd($text, $port);
    //     Log::info('USSD Respond: ' . json_encode($data));
    //     dd($data);
    // }

    // public function ussdReply()
    // {
    //     $port = 0;

    //     // sendUssd('*456*1*2*100*08060000000*1*1234#', $port);

    //     $reply = getUssdReply($port);

    //     $text = collect($reply['reply'] ?? [])->firstWhere('port', $port)['text'] ?? 'No reply found';

    //     Log::info("USSD Response Text from Port {$port}: {$text}");

    //     return response()->json([
    //         'port' => $port,
    //         'text' => $text
    //     ]);
    // }

    // public function sendRechargeCode()
    // {
    //     $port = 0; // The port your SIM is connected to
    //     $code = '*456*1*2*100*08060000000*1*1234#';

    //     // Step 1: Send USSD code
    //     $sendResponse = sendUssd($code, $port);
    //     Log::info("USSD Sent: " . json_encode($sendResponse));

    //     // If send fails, return error
    //     if (isset($sendResponse['error'])) {
    //         return response()->json([
    //             'status' => 'failed',
    //             'message' => 'Failed to send USSD',
    //             'error' => $sendResponse
    //         ]);
    //     }

    //     // Step 2: Wait for the USSD to process
    //     sleep(5); // 3–5 seconds usually works well

    //     // Step 3: Fetch USSD reply
    //     $reply = getUssdReply($port);
    //     Log::info("USSD Reply: " . json_encode($reply));

    //     // Extract the text from the reply
    //     $replyText = collect($reply['reply'] ?? [])
    //         ->firstWhere('port', $port)['text'] ?? 'No reply received';

    //     return response()->json([
    //         'status' => 'success',
    //         'sent_code' => $code,
    //         'reply' => $replyText
    //     ]);
    // }

    // public function ussdCancel()
    // {
    //     $port = 0;

    //     $endUssd = endUssdSession($port);

    //     return response()->json([
    //         'status' => 'success',
    //         'message' => 'USSD session ended successfully',
    //         'endUssd' => $endUssd
    //     ]);
    // }

    public function AI()
    {
        $apiKey = config('services.gemini.api_key');

        if (empty($apiKey)) {
            return ['status' => 'error', 'message' => 'API key not set in .env'];
        }

        // Use the best available models from your list
        $models = [
            'gemini-3.5-flash',        // Latest and fastest (May 2026)
            'gemini-2.5-flash',        // Stable and reliable
            'gemini-2.0-flash',        // Well-tested
            'gemini-flash-latest',     // Latest release
            'gemini-2.5-pro',          // More capable if needed
        ];

        foreach ($models as $model) {
            try {
                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                    'X-goog-api-key' => $apiKey,
                ])->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                    [
                        'contents' => [
                            ['parts' => [['text' => 'Say hello in JSON format: {"message": "Hello from Gemini"}']]],
                        ],
                        'generationConfig' => [
                            'temperature' => 0.2,
                            'maxOutputTokens' => 100,
                            'topP' => 0.95,
                            'topK' => 40,
                        ],
                    ]
                );

                if ($response->successful()) {
                    return [
                        'status' => 'success',
                        'model_used' => $model,
                        'response' => $response->json(),
                        'status_code' => $response->status(),
                    ];
                }

                // Log but continue to next model
                Log::warning("Model {$model} failed", [
                    'status' => $response->status(),
                ]);

                // If it's a 503, wait briefly
                if ($response->status() === 503) {
                    sleep(1);

                    continue;
                }
            } catch (\Exception $e) {
                Log::warning("Model {$model} request failed", ['exception' => $e::class]);

                continue;
            }
        }

        return [
            'status' => 'error',
            'message' => 'All models are currently unavailable',
            'status_code' => 503,
        ];
    }
}
