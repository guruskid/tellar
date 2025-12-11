<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Electricity as Elect;
use App\Models\Transaction;
use App\Models\ThirdWallet;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\Mailer;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\PersonalAccessToken;

class Electricity extends Controller
{
    public function electvent(Request $request)
    {
        $meternumber = $request->input('meternumber');
        $serviceId = $request->input('service_id');

        // Assuming you have a function or logic to fetch the electricity vent details
        // $vent = electricity_vent($serviceId, $meternumber);
        $vent = getelect($meternumber, $serviceId);

        if ($vent) {
            return response()->json([
                'success' => true,
                'data' => $vent
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Invalid meter number or service ID'
            ]);
        }
    }
    public function processElectricity($electricselect, $meternumber, $electricamount, $meterMobileNumber, $electricemail, $meterid)
    {
        try {
            if (session()->has('electricity_top_up_processed')) {
                session()->forget('electricity_top_up_processed');
                return redirect()->route('home');
            }

            $electricity = Elect::where('provider', $electricselect)->first();
            if (!$electricity) {
                return view('settle.servicesdown'); // Provider not found
            }

            $provider = $electricity->service_id;

            if (Auth::check()) {
                $user = Auth::user();

                // Ensure user's wallet exists
                $wallet = $user->wallet;
                if (!$wallet) {
                    return view('settle.servicesdown'); // Custom view for missing wallet
                }

                // Check if wallet has sufficient balance
                if ($wallet->current_balance < $electricamount) {
                    return view('settle.insufficient'); // Insufficient funds
                }

                session()->put('electricity_top_up_processed', true);

                $service_id = $electricity->service_id;
                $transcriptId = Str::random(10);

                $electric = payelect($service_id, $meternumber, $electricamount, $meterMobileNumber);

                // Validate API response
                if (!is_array($electric) || !isset($electric['code'], $electric['content'])) {
                    return view('settle.servicesdown'); // Custom API error view
                }

                $transactionData = $electric['content']['transactions'] ?? null;
                if (!isset($electric['code'], $transactionData['status'], $transactionData['transactionId'])) {
                    return view('settle.servicesdown'); // Custom API error view
                }

                // Prepare transaction data for database
                $eletricdb = [
                    'user_id' => $user->id,
                    'order_id' => $transcriptId,
                    'email' => $electricemail,
                    'status' => $transactionData['status'],
                    'amount' => $electricamount,
                    'channel' => 'web',
                    'type' => $electricselect . ' Electricity Top Up',
                    'reference' => $transactionData['transactionId'],
                    'customer' => $electric['customerNumber'] ?? $transactionData['unique_element'],
                    'paid_at' => now(),
                ];

                Transaction::create($eletricdb);

                $vtpass = getBalance();
                ThirdWallet::query()->update([
                    'electricity' => $vtpass['contents']['balance'],
                    'electricity_date' => Carbon::now(),
                ]);

                $mailData = [
                    'transact' => $eletricdb['order_id'],
                    'provider' => $eletricdb['type'],
                    'token' => $electric['token'] ?? 'N/A',
                    'amount' => $electricamount,
                    'date' => $transactionData['transaction_date']['date'] ?? now(),
                ];

                if ($electric['code'] == '000' && $transactionData['status'] == 'delivered') {
                    $wallet->decrement('current_balance', $electricamount);
                    Mail::to($electricemail)->send(new Mailer($mailData, 'template.electricity', $electricselect . ' Electricity Top Up Successful'));
                    session()->forget('electricity_top_up_processed');
                    return view('settle.electricity-payment-success', compact('mailData', 'electricamount', 'transcriptId', 'meterMobileNumber', 'electricselect'));
                } elseif ($electric['code'] == '099' && $transactionData['status'] == 'pending') {
                    $wallet->decrement('current_balance', $electricamount);
                    Mail::to($electricemail)->send(new Mailer($mailData, 'template.electricity', $electricselect . ' Electricity Top Up Processing'));
                    session()->forget('electricity_top_up_processed');
                    return view('settle.electricity-payment-process', compact('mailData', 'electricamount', 'transcriptId', 'meterMobileNumber', 'electricselect'));
                } else {
                    // $wallet->increment('current_balance', $electricamount); // Refund
                    session()->forget('electricity_top_up_processed');
                    Mail::to($electricemail)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                    return view('settle.electricity-payment-fail', compact('mailData', 'electricamount', 'transcriptId', 'meterMobileNumber', 'electricselect'));
                }
            } else {
                // Handle unauthenticated user
                $metadata = [
                    'meternumber' => $meternumber,
                    'provider' => $provider,
                    'order_id' => Str::random(10),
                    'subject' => $electricity->provider . ' ' . "Electricity Top Up",
                    'channel' => 'electricity',
                    'meter_email' => $electricemail,
                    'mobile' => $meterMobileNumber,
                    'meterid' => base64_decode($meterid),
                ];
                return redirectToPayment($electricamount, $electricemail, $metadata);
                // return redirect(gtBank($electricamount, $electricemail, $metadata));
            }
        } catch (\Exception $e) {
            Log::error('Electricity processing error: ' . $e->getMessage());
            return view('settle.servicesdown');
        }
    }

    public function apiElectricity(Request $request)
    {
        try {

            // ======================================
            // 1. VALIDATE INPUT
            // ======================================
            $meternumber = $request->input('meternumber');
            $electricselect = $request->input('provider');
            $electricamount = $request->input('amount');
            $meterMobileNumber = $request->input('mobile');
            $electricemail = $request->input('email');
            $meterid = $request->input('meterid');

            Log::info('API Electricity Request: ', $request->all());


            // ======================================
            // 2. CONFIRM SERVICE EXISTS
            // ======================================
            $electricity = Elect::where('service_id', $electricselect)->first();
            $provider = $electricity->provider;

            if (!$electricity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service currently unavailable.'
                ], 503);
            }


            // ======================================
            // 3. AUTHENTICATION (Token or Session)
            // ======================================
            $user = null;

            // Bearer token via Laravel Sanctum
            if ($request->bearerToken()) {
                $accessToken = PersonalAccessToken::findToken($request->bearerToken());
                if ($accessToken) {
                    $user = $accessToken->tokenable;
                }
            }

            // If normal Laravel login
            if (!$user && Auth::check()) {
                $user = Auth::user();
            }


            // ======================================
            // 4. AUTHENTICATED USER → WALLET FLOW
            // ======================================
            if ($user) {

                $wallet = $user->wallet;

                if (!$wallet) {
                    return response()->json(['success' => false, 'message' => 'Wallet not found'], 404);
                }

                if ($wallet->current_balance < $electricamount) {
                    return response()->json(['success' => false, 'message' => 'Insufficient wallet balance'], 402);
                }

                $orderId = Str::random(10);

                // Call VTpass or Vendor
                $electric = payelect($electricselect, $meternumber, $electricamount, $meterMobileNumber);
                Log::info('API Electricity Vendor Response: ', $electric);

                if (!isset($electric['code'])) {
                    return response()->json(['success' => false, 'message' => 'Invalid vendor response'], 502);
                }

                $transaction = $electric['content']['transactions'] ?? null;

                if (!$transaction || !isset($transaction['status'], $transaction['transactionId'])) {
                    return response()->json(['success' => false, 'message' => 'Incomplete vendor response'], 502);
                }

                // Save transaction
                $saveData = [
                    'user_id'   => $user->id,
                    'order_id'  => $orderId,
                    'email'     => $electricemail,
                    'status'    => $transaction['status'],
                    'amount'    => $electricamount,
                    'channel'   => 'api',
                    'type'      => $provider . ' Electricity Top Up',
                    'reference' => $transaction['transactionId'],
                    'customer'  => $electric['customerNumber'] ?? ($transaction['unique_element'] ?? ''),
                    'paid_at'   => now(),
                ];

                Transaction::create($saveData);

                // Update vendor wallet
                $vtpass = getBalance();
                ThirdWallet::query()->update([
                    'electricity'      => $vtpass['contents']['balance'] ?? 0,
                    'electricity_date' => now(),
                ]);

                // Email payload
                $mailData = [
                    'transact' => $orderId,
                    'provider' => $saveData['type'],
                    'token'    => $electric['token'] ?? 'N/A',
                    'amount'   => $electricamount,
                    'date'     => $transaction['transaction_date']['date'] ?? now(),
                ];


                // ======================================
                // SUCCESS
                // ======================================
                if ($electric['code'] == '000' && $transaction['status'] == 'delivered') {

                    $wallet->decrement('current_balance', $electricamount);

                    Mail::to($electricemail)
                        ->send(new Mailer($mailData, 'template.electricity', $saveData['type'] . ' Successful'));

                    return response()->json([
                        'success' => true,
                        'message' => 'Electricity top-up successful',
                        'data' => [
                            'transaction' => $mailData,
                            'reference'   => $orderId,
                        ]
                    ], 200);
                }


                // ======================================
                // PENDING
                // ======================================
                if ($electric['code'] == '099' && $transaction['status'] == 'pending') {

                    $wallet->decrement('current_balance', $electricamount);

                    Mail::to($electricemail)
                        ->send(new Mailer($mailData, 'template.electricity', $saveData['type'] . ' Processing'));

                    return response()->json([
                        'success' => true,
                        'message' => 'Electricity top-up is processing',
                        'data' => [
                            'transaction' => $mailData,
                            'reference'   => $orderId,
                        ]
                    ], 200);
                }


                // ======================================
                // FAILED
                // ======================================
                Mail::to($electricemail)->send(new Mailer(
                    null,
                    'template.servicesdown',
                    'Services Down'
                ));

                return response()->json([
                    'success' => false,
                    'message' => 'Electricity top-up failed',
                    'data' => [
                        'transaction' => $mailData,
                        'reference'   => $orderId,
                    ]
                ], 400);
            }


            // ======================================
            // 5. UNAUTHENTICATED → REDIRECT TO PAYMENT
            // ======================================
            $metadata = [
                'meternumber' => $meternumber,
                'provider'    => $provider,
                'order_id'    => Str::random(10),
                'subject'     => $provider . ' Electricity Top Up',
                'channel'     => 'electricity',
                'meter_email' => $electricemail,
                'mobile'      => $meterMobileNumber,
                'meterid'     => $meterid,
            ];

            $paymentUrl = redirectToPayment($electricamount, $electricemail, $metadata);

            if (!$paymentUrl) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to initialize payment'
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Proceed to payment gateway',
                'payment_url' => $paymentUrl
            ], 200);
        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage(),
            ], 500);
        }
    }


    public function getElectricityProviders()
    {
        $providers = Elect::select([
            'provider',
            'service_id',
            'region',
        ])->get(); // <-- Fetch the data

        $formattedProviders = $providers->map(function ($provider) {
            return [
                'provider' => $provider->service_id,
                'plan' => $provider->provider . ($provider->region ? ' (' . $provider->region . ')' : '')
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $formattedProviders
        ]);
    }
}
