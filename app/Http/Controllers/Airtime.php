<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Airtimeprice;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Transaction;
use App\Models\ThirdWallet;
use Carbon\Carbon;
use App\Mail\Mailer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\PersonalAccessToken;

class Airtime extends Controller
{
    public function processAirtime($number, $network, $amount, $email)
    {
        try {

            if (session()->has('airtime_top_up_processed')) {
                session()->forget('airtime_top_up_processed');
                return redirect()->route('home');
            }

            // Fetch Airtime details
            $airtime = Airtimeprice::where('service_id', $network)->first();
            if (!$airtime) {
                return view('settle.servicesdown'); // Service down view
            }

            // Define provider
            $provider = $airtime->network;

            // Check if user is authenticated
            if (Auth::check()) {
                $user = Auth::user();

                // Ensure user's wallet exists
                $wallet = $user->wallet;

                if (!$wallet) {
                    return view('settle.servicesdown'); // Custom view for missing wallet
                }

                // Check if wallet has sufficient balance
                if ($wallet->current_balance < $amount) {
                    return view('settle.insufficient'); // Insufficient funds
                }

                // Extract details for transaction
                $service_id = $airtime->service_id;
                $service_type = $airtime->service_type;
                $transcriptId = Str::random(10);


                // Process airtime top-up
                $airtimedata = dataArtime("phoneNumber", $number, $network, $amount, $service_id, $service_type);
                Log::info('Airtime API response: ' . json_encode($airtimedata));

                // Validate API response
                if (!isset($airtimedata['details']) || !isset($airtimedata['details']['status'])) {
                    return view('settle.servicesdown'); // Custom API error view
                }

                // Fetch initial balance before deduction
                // $initialBalance = $wallet->current_balance;

                // Deduct from user's wallet after all validations and successful API response
                $deductionAmount = $user->role == 007 ? $amount * 0.985 : $amount * 0.995;
                // $deductionAmount = $amount * $deductionRate;

                // Deduct wallet balance only if API request was successful
                // if ($airtimedata['message'] === 'success') {
                //     $wallet->decrement('current_balance', $deductionAmount);
                // }

                // Create transaction record
                $airtimedb = [
                    'user_id' => $user->id,
                    'order_id' => $transcriptId,
                    'email' => $email,
                    'status' => $airtimedata['details']['status'],
                    'amount' => $amount,
                    'channel' => 'web',
                    'type' => $provider . ' Airtime Top Up',
                    'reference' => $airtimedata['details']['trans_id'],
                    'customer' => $airtimedata['details']['details']['phoneNumber'] ?? $number,
                    'paid_at' => now(),
                ];
                Transaction::create($airtimedb);

                // Set session flag
                session()->put('airtime_top_up_processed', true);

                $airtimeBalance = airtimeBalance();

                // Update third-party wallet balance
                if (isset($airtimeBalance['details']['balance'])) {
                    ThirdWallet::query()->update([
                        'airtime' => $airtimeBalance['details']['balance'],
                        'airtime_date' => Carbon::now(),
                    ]);
                }

                // Prepare email data
                $mailData = [
                    'transact' => $airtimedb['order_id'],
                    'network' => $airtime->network,
                    'amount' => $amount,
                    'number' => $number,
                ];

                if ($airtimedata['message'] == 'success' && $airtimedata['details']['status'] == 'Approved') {
                    $wallet->decrement('current_balance', $deductionAmount);
                    Mail::to($email)->send(new Mailer($mailData, 'template.airtime', $provider . ' Airtime Top Up Successful'));
                    session()->forget('airtime_top_up_processed');
                    return view('settle.airtime-payment-success', compact('airtimedata', 'amount', 'transcriptId', 'provider'));
                } else if ($airtimedata['message'] == 'success' && $airtimedata['details']['status'] == 'Processing') {
                    $wallet->decrement('current_balance', $deductionAmount);
                    Mail::to($email)->send(new Mailer($mailData, 'template.airtime', $provider . ' Airtime Top Up Processing'));
                    session()->forget('airtime_top_up_processed');
                    return view('settle.airtime-payment-process', compact('airtimedata', 'amount', 'transcriptId', 'provider'));
                } else {
                    // Refund and handle failure
                    // $wallet->increment('current_balance', $deductionAmount);
                    session()->forget('airtime_top_up_processed');
                    return view('settle.airtime-payment-fail', compact('airtimedata', 'amount', 'transcriptId', 'provider'));
                }
            } else {
                // Handle unauthenticated user
                $metadata = [
                    'number' => $number,
                    'network' => $network,
                    'order_id' => Str::random(10),
                    'subject' => $provider . ' Airtime Top Up',
                    'channel' => 'airtime',
                ];
                return redirectToPayment($amount, $email, $metadata);
                // return redirect(gtBank($amount, $email, $metadata));
            }
        } catch (\Exception $e) {
            Log::error('Airtime processing error: ' . $e->getMessage());
            return view('settle.servicesdown');
        }
    }

    public function apiAirtime(Request $request)
    {
        try {
            $request->validate([
                'number'  => 'required|string|digits:11',
                'network' => 'required|string',
                'amount'  => 'required|numeric|min:50',
                'email'   => 'required|email',
            ]);

            Log::info('API Airtime request:', $request->all());

            $number  = $request->input('number');
            $network = $request->input('network');
            $amount  = $request->input('amount');
            $email   = $request->input('email');

            // ✅ Fetch airtime service
            $airtime = Airtimeprice::where('service_id', $network)->first();
            if (!$airtime) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service temporarily unavailable',
                ], 503);
            }

            $provider     = $airtime->network;
            $service_id   = $airtime->service_id;
            $service_type = $airtime->service_type;
            $orderId      = Str::upper(Str::random(10));

            // ✅ Check user login via bearer token
            $token = $request->bearerToken();
            $user  = null;

            if ($token) {
                $accessToken = PersonalAccessToken::findToken($token);
                if ($accessToken) {
                    $user = $accessToken->tokenable;
                }
            }

            // ----------------------------------
            // CASE 1: LOGGED-IN USER (WALLET)
            // ----------------------------------
            if ($user) {
                $wallet = $user->wallet;

                if (!$wallet) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Wallet not found for this user',
                    ], 404);
                }

                if ($wallet->current_balance < $amount) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Insufficient wallet balance',
                    ], 400);
                }

                // Call your airtime vendor API
                $airtimedata = dataArtime("phoneNumber", $number, $network, $amount, $service_id, $service_type);
                Log::info('Airtime API response: ' . json_encode($airtimedata));

                if (!isset($airtimedata['message']) || !isset($airtimedata['details']['status'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Third-party service failed',
                    ], 502);
                }

                // Deduction rate (Agent vs Regular)
                $deductionAmount = $user->role == '007'
                    ? $amount * 0.985  // agent 1.5% discount
                    : $amount * 0.995; // regular 0.5% discount

                // Record transaction
                $transaction = Transaction::create([
                    'user_id'   => $user->id,
                    'order_id'  => $orderId,
                    'email'     => $email,
                    'status'    => $airtimedata['details']['status'],
                    'amount'    => $amount,
                    'channel'   => 'api',
                    'type'      => $provider . ' Airtime Top Up',
                    'reference' => $airtimedata['details']['trans_id'] ?? null,
                    'customer'  => $airtimedata['details']['details']['phoneNumber'] ?? $number,
                    'paid_at'   => now(),
                ]);

                // Deduct wallet if success
                if ($airtimedata['message'] === 'success') {
                    $wallet->decrement('current_balance', $deductionAmount);
                }

                // Send confirmation email
                $mailData = [
                    'transact' => $transaction->order_id,
                    'network'  => $provider,
                    'amount'   => $amount,
                    'number'   => $number,
                ];
                Mail::to($email)->send(new Mailer($mailData, 'template.airtime', $provider . ' Airtime Purchase'));

                return response()->json([
                    'success' => true,
                    'message' => 'Airtime purchase successful via wallet',
                    'transaction' => $transaction,
                ], 200);
            }

            // ----------------------------------
            // CASE 2: NON-LOGGED-IN USER (GATEWAY)
            // ----------------------------------
            $metadata = [
                'number'   => $number,
                'network'  => $network,
                'order_id' => $orderId,
                'subject'  => $provider . ' Airtime Top Up',
                'channel'  => 'airtime',
            ];

            $paymentUrl = redirectToPayment($amount, $email, $metadata);
            // $paymentUrl = gtBank($amount, $email, $metadata);

            return response()->json([
                'success' => true,
                'message' => 'Proceed to payment gateway',
                'payment_url' => $paymentUrl,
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
