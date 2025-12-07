<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dataprice;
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

class Data extends Controller
{
    public function processData($dataNumber, $dataNetwork, $dataAmount, $dataEmail, $dataService)
    {
        try {

            if (session()->has('data_top_up_processed')) {
                session()->forget('data_top_up_processed');
                return redirect()->route('home');
            }

            // Decrypt the network and fetch Dataprice record
            // $decryptedNetwork = Crypt::decrypt($dataNetwork);
            // $dataprice = Dataprice::where('productCode', $decryptedNetwork)->first();
            $dataprice = Dataprice::where('service_id', $dataService)->where('productCode', Crypt::decrypt($dataNetwork))->first();

            if (!$dataprice) {
                return view('settle.servicesdown');
            }

            // $provider = $dataprice->network ?? 'Unknown';
            // $datasize = $dataprice->datasize ?? 'Unknown';
            // $prov = Dataprice::where('service_id', $dataService)->first();
            $provider = $dataprice->network;
            $datasize = $dataprice->datasize;

            if (Auth::check()) {
                $user = Auth::user();
                $wallet = $user->wallet;

                // Check if the user has a wallet and sufficient balance
                if (!$wallet) {
                    return view('settle.servicesdown');
                }

                if ($wallet->current_balance < $dataAmount) {
                    return view('settle.insufficient');
                }

                // 🚀 Set session to prevent duplicate processing
                session()->put('data_top_up_processed', true);

                $service_id = $dataprice->service_id;
                $requestType = $dataprice->requestType;
                $originalAmount = $dataprice->originalPrice;
                $transcriptId = Str::random(10);

                // Call the dataArtime method
                // dd('Network ' . $dataService . ' Network' . Crypt::decrypt($dataNetwork) . ' Numbeer' . $dataNumber);
                // $data = dataArtime("beneficiary", $dataNumber, Crypt::decrypt($dataNetwork), $originalAmount, $service_id, $requestType);
                $data = getdata($dataService, Crypt::decrypt($dataNetwork), $dataNumber);
                // Log::info($data);

                // Validate API response
                if (empty($data) || !isset($data['statuscode'])) {
                    Log::error('Invalid response structure from Data:', $data ?? []);
                    return view('settle.servicesdown');
                }

                // Prepare transaction data
                $datadb = [
                    'user_id' => $user->id,
                    'order_id' => $transcriptId,
                    'email' => $dataEmail,
                    'status' => 'Processing',
                    'amount' => $dataAmount,
                    'channel' => 'web',
                    'type' => $datasize . ' ' . $provider . ' Data Top Up',
                    'tracking' => $data['orderid'],
                    'customer' => $data['mobilenumber'] ?? $dataNumber,
                    'paid_at' => now(),
                ];

                Transaction::create($datadb);

                // Update third-party wallet balance
                if (isset($data['walletbalance'])) {
                    ThirdWallet::query()->update([
                        'data' => $data['walletbalance'],
                        'data_date' => Carbon::now(),
                    ]);
                }

                // Prepare email data
                $mailData = [
                    'transact' => $datadb['order_id'],
                    'network' => $provider,
                    'amount' => $dataAmount,
                    'datasize' => $datasize,
                    'validity' => $dataprice->validity ?? '30 Days',
                    'number' => $dataNumber,
                ];

                if ($data['statuscode'] == '100') {
                    $wallet->decrement('current_balance', $dataAmount);
                    Mail::to($dataEmail)->send(new Mailer($mailData, 'template.data', $provider . ' Data Top Up Successful'));
                    session()->forget('data_top_up_processed');
                    return view('settle.data-payment-success', compact('data', 'dataAmount', 'transcriptId', 'provider', 'mailData'));
                }
                // else if ($data['message'] === 'success' && $data['details']['status'] === 'Processing') {
                //     Mail::to($dataEmail)->send(new Mailer($mailData, 'template.data', $provider . ' Data Top Up Processing'));
                //     session()->forget('data_top_up_processed');
                //     return view('settle.data-payment-process', compact('data', 'dataAmount', 'transcriptId', 'provider'));
                // } 
                else {
                    // $wallet->increment('current_balance', $dataAmount);
                    session()->forget('data_top_up_processed');
                    Log::info('API response:', $data);
                    return view('settle.data-payment-fail', compact('data', 'dataAmount', 'transcriptId', 'provider'));
                }
            } else {
                // Handle unauthenticated users
                $metadata = [
                    'number' => $dataNumber,
                    'network' => Crypt::decrypt($dataNetwork),
                    'order_id' => Str::random(10),
                    'service_id' => $dataService,
                    'subject' => $datasize . ' ' . $provider . ' Data Top Up',
                    'channel' => 'data',
                ];
                return redirectToPayment($dataAmount, $dataEmail, $metadata);
                // return  redirect(gtBank($dataAmount, $dataEmail, $metadata));
            }
        } catch (\Exception $e) {
            Log::error('Error processing data top-up: ' . $e->getMessage());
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

        // Build custom display text
        $formatted = $plans->map(function ($item) {

            return [
                'price' => $item->price,
                'network' => $item->network,
                'provider' => $item->service_id,
                'dataplan' => $item->productCode,
                'data' => $item->network . ' ' . $item->datasize . ' - ' . $item->validity . ' (₦ ' . $item->price . ')'
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data plans retrieved successfully',
            'data' => $formatted
        ]);
    }




    public function apiData(Request $request)
    {
        try {
            $request->validate([
                'number'        => 'required|string|digits:11',
                'provider'       => 'required|string',
                'dataplan'      => 'required|string',
                'amount'        => 'required|numeric|min:100',
                'email'         => 'required|email',
            ]);

            $number      = $request->input('number');
            $provider     = $request->input('provider');
            $dataplan    = $request->input('dataplan');
            $amount      = $request->input('amount');
            $email       = $request->input('email');

            // 🔍 Find the plan from DB
            $dataprice = Dataprice::where('service_id', $provider)
                ->where('productCode', $dataplan)
                ->first();

            if (!$dataprice) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service temporarily unavailable',
                ], 503);
            }

            $datasize     = $dataprice->datasize;
            $network      = $dataprice->network;
            // $requestType  = $dataprice->requestType;
            // $originalAmt  = $dataprice->originalPrice;
            $transcriptId = Str::upper(Str::random(10));

            // 🔑 Check for user authentication using token
            $token = $request->bearerToken();
            $user = null;

            if ($token) {
                $accessToken = PersonalAccessToken::findToken($token);
                if ($accessToken) {
                    $user = $accessToken->tokenable; // Authenticated user
                }
            }

            // -------------------------
            // CASE 1: Logged-in user → Pay with Wallet
            // -------------------------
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

                // 🔥 Call vendor API
                $response = getdata($provider, $dataplan, $number);

                if (empty($response) || !isset($response['statuscode'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Third-party service failed',
                    ], 502);
                }

                // ✅ Create transaction record
                $transaction = Transaction::create([
                    'user_id'   => $user->id,
                    'order_id'  => $transcriptId,
                    'email'     => $email,
                    'status'    => 'Processing',
                    'amount'    => $amount,
                    'channel'   => 'api',
                    'type'      => $datasize . ' ' . $network . ' Data Top Up',
                    'reference' => $response['orderid'] ?? null,
                    'customer'  => $response['mobilenumber'] ?? $number,
                    'paid_at'   => now(),
                ]);

                // ✅ Deduct from wallet if success
                if ($response['statuscode'] == '100') {
                    $wallet->decrement('current_balance', $amount);
                }

                // ✅ Send mail
                $mailData = [
                    'transact' => $transaction->order_id,
                    'network'  => $network,
                    'amount'   => $amount,
                    'datasize' => $datasize,
                    'validity' => $dataprice->validity ?? '30 Days',
                    'number'   => $number,
                ];
                Mail::to($email)->send(new Mailer($mailData, 'template.data', $provider . ' Data Purchase'));

                return response()->json([
                    'success' => true,
                    'message' => 'Data purchase successful',
                    'transaction' => $transaction,
                ], 200);
            }

            // -------------------------
            // CASE 2: Guest → Paystack Payment
            // -------------------------
            $metadata = [
                'number'   => $number,
                'network'  => $network,
                'order_id' => $transcriptId,
                'service_id' => $provider,
                'subject'  => $datasize . ' ' . $network . ' Data Top Up',
                'channel'  => 'data',
            ];

            $paymentUrl = redirectToPayment($amount, $email, $metadata);

            if (!$paymentUrl) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to initialize payment.',
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Proceed to payment gateway',
                'payment_url' => $paymentUrl,
            ], 200);
        } catch (\Exception $e) {
            Log::error('API Data error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage(),
            ], 500);
        }
    }
}
