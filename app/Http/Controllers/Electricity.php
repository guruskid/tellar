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
            $meternumber = $request->input('meternumber');
            $electricselect = $request->input('provider');
            $electricamount = $request->input('amount');
            $meterMobileNumber = $request->input('mobile');
            $electricemail = $request->input('email');
            $meterid = $request->input('meterid');

            if (session()->has('electricity_top_up_processed')) {
                session()->forget('electricity_top_up_processed');
                return response()->json(['success' => false, 'message' => 'Duplicate request prevented'], 400);
            }

            $electricity = Elect::where('provider', $electricselect)->first();
            if (!$electricity) {
                return response()->json(['success' => false, 'message' => 'Service currently unavailable'], 503);
            }

            $provider = $electricity->service_id;

            if (Auth::check()) {
                $user = Auth::user();
                $wallet = $user->wallet;

                if (!$wallet) {
                    return response()->json(['success' => false, 'message' => 'Wallet not found'], 404);
                }

                if ($wallet->current_balance < $electricamount) {
                    return response()->json(['success' => false, 'message' => 'Insufficient wallet balance'], 402);
                }

                session()->put('electricity_top_up_processed', true);

                $transcriptId = Str::random(10);
                $electric = payelect($provider, $meternumber, $electricamount, $meterMobileNumber);

                if (!is_array($electric) || !isset($electric['code'], $electric['content'])) {
                    return response()->json(['success' => false, 'message' => 'Invalid API response'], 502);
                }

                $transactionData = $electric['content']['transactions'] ?? null;
                if (!isset($electric['code'], $transactionData['status'], $transactionData['transactionId'])) {
                    return response()->json(['success' => false, 'message' => 'Incomplete transaction response'], 502);
                }

                // Save to DB
                $eletricdb = [
                    'user_id' => $user->id,
                    'order_id' => $transcriptId,
                    'email' => $electricemail,
                    'status' => $transactionData['status'],
                    'amount' => $electricamount,
                    'channel' => 'api',
                    'type' => $electricselect . ' Electricity Top Up',
                    'reference' => $transactionData['transactionId'],
                    'customer' => $electric['customerNumber'] ?? $transactionData['unique_element'],
                    'paid_at' => now(),
                ];

                Transaction::create($eletricdb);

                // Update VTpass wallet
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

                    return response()->json([
                        'success' => true,
                        'message' => 'Electricity top-up successful',
                        'data' => [
                            'transaction' => $mailData,
                            'reference' => $transcriptId,
                        ],
                    ]);
                } elseif ($electric['code'] == '099' && $transactionData['status'] == 'pending') {
                    $wallet->decrement('current_balance', $electricamount);
                    Mail::to($electricemail)->send(new Mailer($mailData, 'template.electricity', $electricselect . ' Electricity Top Up Processing'));
                    session()->forget('electricity_top_up_processed');

                    return response()->json([
                        'success' => true,
                        'message' => 'Electricity top-up is processing',
                        'data' => [
                            'transaction' => $mailData,
                            'reference' => $transcriptId,
                        ],
                    ]);
                } else {
                    session()->forget('electricity_top_up_processed');
                    Mail::to($electricemail)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                    return response()->json([
                        'success' => false,
                        'message' => 'Electricity top-up failed',
                        'data' => [
                            'transaction' => $mailData,
                            'reference' => $transcriptId,
                        ],
                    ]);
                }
            } else {
                // Unauthenticated user — redirect to Paystack or GTBank
                $metadata = [
                    'meternumber' => $meternumber,
                    'provider' => $provider,
                    'order_id' => Str::random(10),
                    'subject' => $electricity->provider . ' Electricity Top Up',
                    'channel' => 'electricity',
                    'meter_email' => $electricemail,
                    'mobile' => $meterMobileNumber,
                    'meterid' => base64_decode($meterid),
                ];

                $paymentUrl = redirectToPayment($electricamount, $electricemail, $metadata);

                return response()->json([
                    'success' => true,
                    'message' => 'Proceed to payment gateway',
                    'payment_url' => $paymentUrl,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Electricity API error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Something went wrong'], 500);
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
