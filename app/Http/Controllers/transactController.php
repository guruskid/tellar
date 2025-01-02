<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Unicodeveloper\Paystack\Paystack;
use Illuminate\Support\Str;
use App\Mail\Mailer;
use App\Models\Wallet;
use App\Models\Airtimeprice;
use App\Models\Electricity;
use App\Models\Transaction;
use Illuminate\Support\Facades\Mail;
use App\Models\Dataprice;
use App\Models\ThirdWallet;
use Illuminate\Support\Facades\Crypt;
use App\Services\WhatsAppService;
use Telegram\Bot\Laravel\Facades\Telegram;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;

class transactController extends Controller
{
    private function redirectToPayment($dataAmount, $dataEmail, $metadata)
    {
        $paystack = new Paystack();

        $transactionData = [
            'amount' => $dataAmount . '00',
            'email' => $dataEmail,
            'metadata' => json_encode($metadata),
        ];

        $paystack->getAuthorizationUrl($transactionData);
        $paymentUrl = $paystack->url;

        return redirect($paymentUrl);
    }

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

            return view('settle.airtime-order', compact('number', 'network', 'amount', 'email', 'airtimeNetworkName'));
        } elseif ($type == 'data') {
            $dataNumber = $request->input('datanumeber');
            $dataNetwork = urlencode(Crypt::encrypt($request->input('datanetwork')));
            $dataAmount = $request->input('dataamount');
            $dataEmail = $request->input('dataemail');

            $dataNetworkName = DataPrice::where('productCode', Crypt::decrypt(urldecode($dataNetwork)))->value('network');

            if ($dataNetwork == null || $dataNumber == null || $dataAmount == null || $dataEmail == null) {
                return redirect()->back();
            }

            return view('settle.data-order', compact('dataNetwork', 'dataNumber', 'dataAmount', 'dataEmail', 'dataNetworkName'));
        } elseif ($type == 'electricity') {
            $meternumber = $request->input('meterNumber');
            $electricamount = $request->input('electricamount');
            $electricemail = $request->input('electricemail');
            $meterid = $request->input('meterid');
            $meterMobileNumber = $request->input('meterMobileNumber');

            $electricdb = Electricity::where('service_id', $request->input('electricselect'))->first();

            if ($electricdb === null || $meternumber === null || $electricamount === null || $electricemail === null) {
                return redirect()->back();
            }

            $electricselect = $electricdb->provider;

            return view('settle.electricity-order', compact('electricselect', 'meternumber', 'electricamount', 'meterMobileNumber', 'electricemail', 'meterid'));
        }

        return redirect()->back();
    }

    // public function processData($dataNumber, $dataNetwork, $dataAmount, $dataEmail)
    // {
    //     // Fetch Dataprice record
    //     $dataprice = Dataprice::where('productCode', Crypt::decrypt($dataNetwork))->first();

    //     // Define $provider with a default value
    //     $provider = ($dataprice) ? $dataprice->network : 'None';
    //     $datasize = $dataprice->datasize;

    //     // Check if user is authenticated
    //     if (Auth::check()) {
    //         // Check if user's wallet has sufficient balance
    //         if (Auth::user()->wallet->current_balance >= $dataAmount) {
    //             // Deduct the amount from the user's wallet
    //             Auth::user()->wallet->decrement('current_balance', $dataAmount);

    //             // Check if the transaction has already been processed
    //             if (session()->has('data_top_up_processed')) {
    //                 // Increment the wallet balance by the same amount
    //                 Auth::user()->wallet->increment('current_balance', $dataAmount);
    //                 // Transaction has already been processed, redirect to home page
    //                 session()->forget('data_top_up_processed');
    //                 return redirect()->route('home');
    //             }

    //             // Extract required information from Dataprice record
    //             $service_id = $dataprice->service_id;
    //             $requestType = $dataprice->requestType;
    //             $originalAmount = $dataprice->originalPrice;
    //             $transcriptId = Str::random(10);

    //             // Call the dataArtime method
    //             $data = dataArtime("beneficiary", $dataNumber, Crypt::decrypt($dataNetwork), $originalAmount, $service_id, $requestType);
    //             Log::info($data);
    //             // dd($data);
    //             // Check if 'status' key exists within 'details' array
    //             if (isset($data['details']['status'])) {
    //                 $status = $data['details']['status'];
    //             } else {
    //                 // 'status' key is missing, handle this case
    //                 $status = 'unknown';
    //                 // Log or handle the missing 'status' key
    //             }



    //             // Create transaction record
    //             $datadb = [
    //                 'user_id' => Auth::user()->id, // Replace with the actual user ID
    //                 'order_id' => $transcriptId,
    //                 'email' => $dataEmail,
    //                 'status' => $status,
    //                 'amount' => $dataAmount,
    //                 'channel' => 'web',
    //                 'type' => $datasize . ' ' . $provider . ' Data Top Up',
    //                 'reference' => isset($data['details']['trans_id']) ? $data['details']['trans_id'] : null,
    //                 'customer' => isset($data['details']['details']['beneficiary']) ? $data['details']['details']['beneficiary'] : null,
    //                 'paid_at' => now(),
    //             ];


    //             // Set session flag to indicate successful processing
    //             session()->put('data_top_up_processed', true);

    //             // Send email notification
    //             $mailData = [
    //                 'transact' => $datadb['order_id'],
    //                 'network' => $dataprice->network,
    //                 'amount' => $dataAmount,
    //                 'datasize' => $datasize,
    //                 'validity' => $dataprice->validity,
    //                 'number' => $dataNumber,
    //             ];

    //             // Determine the appropriate view based on dataArtime response
    //             if ($data['message'] == 'success' && $status) {
    //                 Transaction::create($datadb);

    //                 ThirdWallet::createOrUpdate([
    //                     'mobilenig' => $data['details']['wallet_balance'] ?? 0,
    //                 ]);

    //                 Mail::to($dataEmail)->send(new Mailer($mailData, 'template.data', $provider . ' Data Top Up Successful'));
    //                 session()->forget('data_top_up_processed');
    //                 return view('settle.data-payment-process', compact('data', 'dataAmount', 'transcriptId', 'provider'));
    //             } elseif ($data['message'] == 'failure') {
    //                 Auth::user()->wallet->increment('current_balance', $dataAmount);
    //                 session()->forget('data_top_up_processed');
    //                 return back();
    //             } else {
    //                 Transaction::create($datadb);
    //                 Auth::user()->wallet->increment('current_balance', $dataAmount);
    //                 session()->forget('data_top_up_processed');
    //                 return view('settle.data-payment-fail', compact('data', 'dataAmount', 'transcriptId', 'provider'));
    //             }
    //         } else {
    //             // User's wallet balance is insufficient
    //             return view('settle.insufficient');
    //         }
    //     } else {
    //         // User is not authenticated, redirect to payment page
    //         $metadata = [
    //             'number' => $dataNumber,
    //             'network' => Crypt::decrypt($dataNetwork),
    //             'order_id' => Str::random(10),
    //             'subject' => $datasize . ' ' . $provider . ' ' . "Data Top Up",
    //             'channel' => 'data',
    //         ];
    //         return $this->redirectToPayment($dataAmount, $dataEmail, $metadata);
    //     }
    // }

    public function processData($dataNumber, $dataNetwork, $dataAmount, $dataEmail)
    {
        try {
            // Fetch Dataprice record
            $decryptedNetwork = Crypt::decrypt($dataNetwork);
            $dataprice = Dataprice::where('productCode', $decryptedNetwork)->first();

            // Define $provider with a default value
            $provider = $dataprice->network ?? 'Unknown';
            $datasize = $dataprice->datasize ?? 'Unknown';

            // Check if user is authenticated
            if (Auth::check()) {
                $user = Auth::user();

                // Check if wallet exists and has sufficient balance
                $wallet = optional($user->wallet);

                if (!$wallet) {
                    return view('settle.servicesdown'); // Custom view for missing wallet
                }

                // Check if wallet has sufficient balance
                if ($wallet->current_balance < $dataAmount) {
                    return view('settle.insufficient'); // Insufficient funds
                }

                // Deduct the amount from the user's wallet
                $wallet->decrement('current_balance', $dataAmount);

                // Check for duplicate transaction
                if (session()->has('data_top_up_processed')) {
                    // Refund and prevent duplicate transaction
                    $wallet->increment('current_balance', $dataAmount);
                    session()->forget('data_top_up_processed');
                    return redirect()->route('home');
                }

                // Verify Dataprice record exists
                if (!$dataprice) {
                    $wallet->increment('current_balance', $dataAmount); // Refund
                    return view('settle.servicesdown'); // Custom error view
                }

                // Extract required details for transaction
                $service_id = $dataprice->service_id;
                $requestType = $dataprice->requestType;
                $originalAmount = $dataprice->originalPrice ?? $dataAmount;
                $transcriptId = Str::random(10);

                // Call the dataArtime method
                $data = $this->dataArtime("beneficiary", $dataNumber, $decryptedNetwork, $originalAmount, $service_id, $requestType);
                Log::info($data);

                // Validate API response
                if (!isset($data['details']) || !isset($data['details']['status'])) {
                    // Handle invalid API response
                    $wallet->increment('current_balance', $dataAmount); // Refund
                    return view('settle.servicesdown'); // Custom API error view
                }

                // Create transaction record
                $datadb = [
                    'user_id' => $user->id,
                    'order_id' => $transcriptId,
                    'email' => $dataEmail,
                    'status' => $data['details']['status'],
                    'amount' => $dataAmount,
                    'channel' => 'web',
                    'type' => $datasize . ' ' . $provider . ' Data Top Up',
                    'reference' => $data['details']['trans_id'],
                    'customer' => $data['details']['details']['beneficiary'] ?? $dataNumber,
                    'paid_at' => now(),
                ];

                Transaction::create($datadb);

                ThirdWallet::query()->update([
                    'mobilenig' => $data['details']['wallet_balance'],
                ]);

                // Set session flag
                session()->put('data_top_up_processed', true);

                // Prepare email data
                $mailData = [
                    'transact' => $datadb['order_id'],
                    'network' => $dataprice->network,
                    'amount' => $dataAmount,
                    'datasize' => $datasize,
                    'validity' => $dataprice->validity ?? 'Unknown',
                    'number' => $dataNumber,
                ];

                // Determine outcome based on response
                if ($data['message'] == 'success' && $data['details']['status'] === 'Processing') {
                    Mail::to($dataEmail)->send(new Mailer($mailData, 'template.data', $provider . ' Data Top Up Successful'));
                    session()->forget('data_top_up_processed');
                    return view('settle.data-payment-process', compact('data', 'dataAmount', 'transcriptId', 'provider'));
                } else {
                    $wallet->increment('current_balance', $dataAmount); // Refund on unknown error
                    session()->forget('data_top_up_processed');
                    return view('settle.data-payment-fail', compact('data', 'dataAmount', 'transcriptId', 'provider'));
                }
            } else {
                // Handle unauthenticated user
                $metadata = [
                    'number' => $dataNumber,
                    'network' => $decryptedNetwork,
                    'order_id' => Str::random(10),
                    'subject' => $datasize . ' ' . $provider . ' Data Top Up',
                    'channel' => 'data',
                ];
                return $this->redirectToPayment($dataAmount, $dataEmail, $metadata);
            }
        } catch (\Exception $e) {
            // Log::error('Data processing error: ' . $e->getMessage());
            return view('settle.servicesdown');
        }
    }



    // processing airtime
    // public function processAirtime($number, $network, $amount, $email)
    // {
    //     $airtime = Airtimeprice::where('service_id', $network)->first();

    //     // Define $provider with a default value
    //     $provider = ($airtime) ? $airtime->network : 'None';

    //     // Check if user is authenticated
    //     if (Auth::check()) {
    //         // Check if user's wallet exists and has sufficient balance
    //         if (optional(Auth::user()->wallet)->current_balance >= $amount) {
    //             // Deduct the amount from the user's wallet
    //             if (Auth::user()->role == 007) {
    //                 Auth::user()->wallet->decrement('current_balance', $amount * 0.985);
    //             } else {
    //                 Auth::user()->wallet->decrement('current_balance', $amount * 0.995);
    //             }

    //             // Check if the transaction has already been processed
    //             if (session()->has('airtime_top_up_processed')) {
    //                 // Increment the wallet balance by the same amount
    //                 Auth::user()->wallet->increment('current_balance', $amount);
    //                 // Transaction has already been processed, redirect to home page
    //                 session()->forget('airtime_top_up_processed');
    //                 return redirect()->route('home');
    //             }

    //             // Extract required information from Dataprice record
    //             $service_id = $airtime->service_id;
    //             $service_type = $airtime->service_type;
    //             $transcriptId = Str::random(10);

    //             // Call the dataArtime method
    //             $airtimedata = dataArtime("phoneNumber", $number, $network, $amount, $service_id, $service_type);
    //             Log::info($airtimedata);

    //             // Calculate the amount based on the user's role
    //             $amountToStore = Auth::user()->role == 007 ? $amount * 0.985 : $amount * 0.995;

    //             // Create transaction record
    //             $airtimedb = [
    //                 'user_id' => Auth::id(),
    //                 'order_id' => $transcriptId,
    //                 'email' => $email,
    //                 'status' => $airtimedata['details']['status'],
    //                 'amount' => $amountToStore,
    //                 'channel' => 'web',
    //                 'type' => $provider . ' Airtime Top Up',
    //                 'reference' => $airtimedata['details']['trans_id'],
    //                 'customer' => $airtimedata['details']['details']['phoneNumber'],
    //                 'paid_at' => now(),
    //             ];
    //             Transaction::create($airtimedb);

    //             ThirdWallet::createOrUpdate([
    //                 'mobilenig' => $airtimedata['details']['wallet_balance'],
    //             ]);

    //             // Set session flag to indicate successful processing
    //             session()->put('airtime_top_up_processed', true);

    //             // Send email notification
    //             $mailData = [
    //                 'transact' => $airtimedb['order_id'],
    //                 'network' => $airtime->network,
    //                 'amount' => $amount,
    //                 'number' => $number,
    //             ];

    //             if ($airtimedata['message'] == 'success' && $airtimedata['details']['status']) {
    //                 Mail::to($email)->send(new Mailer($mailData, 'template.airtime', $provider . ' Airtime Top Up Successful'));
    //                 session()->forget('airtime_top_up_processed');
    //                 return view('settle.airtime-payment-process', compact('airtimedata', 'amount', 'transcriptId', 'provider'));
    //             } else {
    //                 Auth::user()->wallet->increment('current_balance', $amount);
    //                 session()->forget('airtime_top_up_processed');
    //                 return view('settle.airtime-payment-fail', compact('airtimedata', 'amount', 'transcriptId', 'provider'));
    //             }
    //         } else {
    //             // User's wallet balance is insufficient
    //             return view('settle.insufficient');
    //         }
    //     } else {
    //         // User is not authenticated, redirect to payment page
    //         $metadata = [
    //             'number' => $number,
    //             'network' => $network,
    //             'order_id' => Str::random(10),
    //             'subject' => $provider . ' ' . "Airtime Top Up",
    //             'channel' => 'airtime',
    //         ];
    //         return $this->redirectToPayment($amount, $email, $metadata);
    //     }
    // }

    public function processAirtime($number, $network, $amount, $email)
    {
        try {
            $airtime = Airtimeprice::where('service_id', $network)->first();

            // Define $provider with a default value
            $provider = $airtime ? $airtime->network : 'Unknown';

            // Check if user is authenticated
            if (Auth::check()) {
                $user = Auth::user();

                // Ensure user's wallet exists
                $wallet = optional($user->wallet);

                if (!$wallet) {
                    return view('settle.servicesdown'); // Custom view for missing wallet
                }

                // Check if wallet has sufficient balance
                if ($wallet->current_balance < $amount) {
                    return view('settle.insufficient'); // Insufficient funds
                }

                // Calculate deduction based on user role
                $deductionRate = $user->role == 007 ? 0.985 : 0.995;
                $deductionAmount = $amount * $deductionRate;

                // Deduct from user's wallet
                $wallet->decrement('current_balance', $deductionAmount);

                // Check for duplicate transaction
                if (session()->has('airtime_top_up_processed')) {
                    // Refund the deducted amount
                    $wallet->increment('current_balance', $deductionAmount);

                    // Clear session and redirect
                    session()->forget('airtime_top_up_processed');
                    return redirect()->route('home');
                }

                // Verify Airtimeprice record exists
                if (!$airtime) {
                    $wallet->increment('current_balance', $deductionAmount); // Refund
                    return view('settle.servicesdown'); // Custom error view
                }

                // Extract details for transaction
                $service_id = $airtime->service_id;
                $service_type = $airtime->service_type;
                $transcriptId = Str::random(10);

                // Process airtime top-up
                $airtimedata = $this->dataArtime("phoneNumber", $number, $network, $amount, $service_id, $service_type);
                Log::info($airtimedata);

                if (!isset($airtimedata['details']) || !isset($airtimedata['details']['status'])) {
                    // Handle invalid API response
                    $wallet->increment('current_balance', $deductionAmount); // Refund
                    return view('settle.servicesdown'); // Custom API error view
                }

                // Calculate amount to store
                $amountToStore = $deductionAmount;

                // Create transaction record
                $airtimedb = [
                    'user_id' => $user->id,
                    'order_id' => $transcriptId,
                    'email' => $email,
                    'status' => $airtimedata['details']['status'],
                    'amount' => $amountToStore,
                    'channel' => 'web',
                    'type' => $provider . ' Airtime Top Up',
                    'reference' => $airtimedata['details']['trans_id'] ?? '',
                    'customer' => $airtimedata['details']['details']['phoneNumber'] ?? $number,
                    'paid_at' => now(),
                ];
                Transaction::create($airtimedb);

                // Update third wallet balance
                ThirdWallet::query()->update([
                    'mobilenig' => $airtimedata['details']['wallet_balance'],
                ]);

                // Set session flag
                session()->put('airtime_top_up_processed', true);

                // Prepare email data
                $mailData = [
                    'transact' => $airtimedb['order_id'],
                    'network' => $airtime->network,
                    'amount' => $amount,
                    'number' => $number,
                ];

                if ($airtimedata['message'] == 'success' && $airtimedata['details']['status'] == 'Processing') {
                    Mail::to($email)->send(new Mailer($mailData, 'template.airtime', $provider . ' Airtime Top Up Successful'));
                    session()->forget('airtime_top_up_processed');
                    return view('settle.airtime-payment-process', compact('airtimedata', 'amount', 'transcriptId', 'provider'));
                } else {
                    // Refund and handle failure
                    $wallet->increment('current_balance', $deductionAmount);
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
                return $this->redirectToPayment($amount, $email, $metadata);
            }
        } catch (\Exception $e) {
            // Log::error('Airtime processing error: ' . $e->getMessage());
            return view('settle.servicesdown');
        }
    }

    public function processElectricity($electricselect, $meternumber, $electricamount, $meterMobileNumber, $electricemail, $meterid)
    {
        try {

            $electricity = Electricity::where('provider', $electricselect)->first();

            $provider = ($electricity) ? $electricity->service_id : 'None';

            if (Auth::check()) {
                $user = Auth::user();

                // Ensure user's wallet exists
                $wallet = optional($user->wallet);

                if (!$wallet) {
                    return view('settle.servicesdown'); // Custom view for missing wallet
                }

                // Check if wallet has sufficient balance
                if ($wallet->current_balance < $electricamount) {
                    return view('settle.insufficient'); // Insufficient funds
                }

                // Deduct the amount from the user's wallet
                $wallet->decrement('current_balance', $electricamount);

                // Check for duplicate transaction
                if (session()->has('electricity_top_up_processed')) {
                    // Refund the deducted amount
                    $wallet->increment('current_balance', $electricamount);

                    // Clear session and redirect
                    session()->forget('electricity_top_up_processed');
                    return redirect()->route('home');
                }

                // Verify Airtimeprice record exists
                if (!$electricity) {
                    $wallet->increment('current_balance', $electricamount); // Refund
                    return view('settle.servicesdown'); // Custom error view
                }

                $service_id = $electricity->service_id;
                $transcriptId = Str::random(10);

                $electric = payelect($service_id, $meternumber, $electricamount, $meterMobileNumber);

                if (!isset($electric['code']) && $electric['code'] == "000" && is_array($electric['content']) && isset($electric['content']['transactions'])) {
                    // Handle invalid API response
                    $wallet->increment('current_balance', $electricamount); // Refund
                    return view('settle.servicesdown'); // Custom API error view
                }

                $eletricdb = [
                    'user_id' => $user->id,
                    'order_id' => $transcriptId,
                    'email' => $electricemail,
                    'status' => $electric['content']['transactions']['status'],
                    'amount' => $electricamount,
                    'channel' => 'web',
                    'type' => $electricselect . ' Electricity Top Up',
                    'reference' => $electric['content']['transactions']['transactionId'],
                    'customer' => isset($electric['customerNumber']) ? $electric['customerNumber'] : $electric['content']['transactions']['unique_element'],
                    'paid_at' => now(),
                ];

                Transaction::create($eletricdb);

                $vtpass = getBalance();
                ThirdWallet::query()->update([
                    'vtpass' => $vtpass['contents']['balance'],
                ]);

                // Set session flag
                session()->put('electricity_top_up_processed', true);

                $mailData = [
                    'transact' => $eletricdb['order_id'],
                    'provider' => $eletricdb['type'],
                    'token' => $electric['token'],
                    'amount' => $electricamount,
                    'date' => $electric['transaction_date']['date'],
                ];

                if ($electric['code'] == '000' && $electric['content']['transactions']['status'] == 'delivered') {
                    session()->forget('electricity_top_up_processed');
                    Mail::to($electricemail)->send(new Mailer($mailData, 'template.electricity', $electricselect . ' Electricity Top Up Successful'));
                    return view('settle.electricity-payment-success', compact('mailData', 'electricamount', 'transcriptId', 'meterMobileNumber', 'electricselect'));
                } elseif ($electric['code'] == '099' && $electric['content']['transactions']['status'] == 'pending') {
                    session()->forget('electricity_top_up_processed');
                    Mail::to($electricemail)->send(new Mailer($mailData, 'template.electricity', $electricselect . ' Electricity Top Up Processing'));
                    return view('settle.electricity-payment-process', compact('mailData', 'electricamount', 'transcriptId', 'meterMobileNumber', 'electricselect'));
                } else {
                    $wallet->increment('current_balance', $electricamount);
                    session()->forget('electricity_top_up_processed');
                    Mail::to($electricemail)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                    return view('settle.electricity-payment-fail', compact('mailData', 'electricamount', 'transcriptId', 'meterMobileNumber', 'electricselect'));
                }
            } else {
                $metadata = [
                    'meternumber' => $meternumber,
                    'provider' => $provider,
                    'order_id' => Str::random(10),
                    'subject' => $electricity->provider . ' ' . "Electricity Top Up",
                    'channel' => 'electricity',
                    'meter_email' => $electricemail,
                    'mobile' => $meterMobileNumber,
                    'meterid' => base64_decode($meterid)
                ];
                return $this->redirectToPayment($electricamount, $electricemail, $metadata);
            }
        } catch (\Exception $e) {
            // Log::error('Electricity processing error: ' . $e->getMessage());
            return view('settle.servicesdown');
        }
    }


    // public function processElectricity($electricselect, $meternumber, $electricamount, $meterMobileNumber, $electricemail, $meterid)
    // {
    //     $electricity = Electricity::where('provider', $electricselect)->first();

    //     $provider = ($electricity) ? $electricity->service_id : 'None';

    //     if (Auth::check()) {
    //         if (optional(Auth::user()->wallet)->current_balance >= $electricamount) {
    //             Auth::user()->wallet->decrement('current_balance', $electricamount);
    //             if (session()->has('electricity_top_up_processed')) {
    //                 Auth::user()->wallet->increment('current_balance', $electricamount);
    //                 session()->forget('electricity_top_up_processed');
    //                 return redirect()->route('home');
    //             }

    //             $service_id = $electricity->service_id;
    //             $transcriptId = Str::random(10);

    //             // $electric = electricity($service_id, $meternumber, $electricamount, $electricemail, $meterMobileNumber, $transcriptId, base64_decode($meterid));
    //             $electric = payelect($service_id, $meternumber, $electricamount, $meterMobileNumber);
    //             Log::info($electric);

    //             // Check if `$electric` contains the expected data structure
    //             if (isset($electric['code']) && $electric['code'] == "000" && is_array($electric['content']) && isset($electric['content']['transactions'])) {

    //                 $eletricdb = [
    //                     'user_id' => Auth::id(),
    //                     'order_id' => $transcriptId,
    //                     'email' => $electricemail,
    //                     'status' => $electric['content']['transactions']['status'],
    //                     'amount' => $electricamount,
    //                     'channel' => 'web',
    //                     'type' => $electricselect . ' Electricity Top Up',
    //                     'reference' => $electric['content']['transactions']['transactionId'],
    //                     // 'customer' => $electric['customerNumber'],
    //                     'customer' => isset($electric['customerNumber']) ? $electric['customerNumber'] : $electric['content']['transactions']['unique_element'],
    //                     'paid_at' => now(),
    //                 ];

    //                 Transaction::create($eletricdb);

    //                 $vtpass = getBalance();
    //                 ThirdWallet::query()->update([
    //                     'vtpass' => $vtpass['contents']['balance'],
    //                 ]);

    //                 session()->put('electricity_top_up_processed', true);

    //                 // Send email notification
    //                 $mailData = [
    //                     'transact' => $eletricdb['order_id'],
    //                     'provider' => $eletricdb['type'],
    //                     'token' => $electric['token'],
    //                     'amount' => $electricamount,
    //                     'date' => $electric['transaction_date']['date'],
    //                 ];

    //                 if ($electric['code'] == '000' && $electric['content']['transactions']['status'] == 'delivered') {
    //                     session()->forget('electricity_top_up_processed');
    //                     Mail::to($electricemail)->send(new Mailer($mailData, 'template.electricity', $electricselect . ' Electricity Top Up Successful'));
    //                     return view('settle.electricity-payment-success', compact('mailData', 'electricamount', 'transcriptId', 'meterMobileNumber', 'electricselect'));
    //                 } elseif ($electric['code'] == '099' && $electric['content']['transactions']['status'] == 'pending') {
    //                     session()->forget('electricity_top_up_processed');
    //                     Mail::to($electricemail)->send(new Mailer($mailData, 'template.electricity', $electricselect . ' Electricity Top Up Processing'));
    //                     return view('settle.electricity-payment-process', compact('mailData', 'electricamount', 'transcriptId', 'meterMobileNumber', 'electricselect'));
    //                 } else {
    //                     Auth::user()->wallet->increment('current_balance', $electricamount);
    //                     session()->forget('electricity_top_up_processed');
    //                     Mail::to($electricemail)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
    //                     return view('settle.electricity-payment-fail', compact('mailData', 'electricamount', 'transcriptId', 'meterMobileNumber', 'electricselect'));
    //                 }
    //             } else {
    //                 // Handle the case where `$electric` does not have the expected structure
    //                 Auth::user()->wallet->increment('current_balance', $electricamount);
    //                 session()->forget('electricity_top_up_processed');
    //                 Mail::to($electricemail)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
    //                 return view('settle.servicesdown');
    //             }
    //         } else {
    //             return view('settle.insufficient');
    //         }
    //     } else {
    //         $metadata = [
    //             'meternumber' => $meternumber,
    //             'provider' => $provider,
    //             'order_id' => Str::random(10),
    //             'subject' => $electricity->provider . ' ' . "Electricity Top Up",
    //             'channel' => 'electricity',
    //             'meter_email' => $electricemail,
    //             'mobile' => $meterMobileNumber,
    //             'meterid' => base64_decode($meterid)
    //         ];
    //         return $this->redirectToPayment($electricamount, $electricemail, $metadata);
    //     }
    // }


    public function handleGatewayCallback(Request $request)
    {
        $paystack = new Paystack();
        $trxref = $request->input('trxref');
        $transactionDatas = $paystack->getPaymentData($trxref);

        // Check if payment is successful
        if (isset($transactionDatas['data']['status']) && $transactionDatas['data']['status'] == 'success') {

            $transactionDetails = [
                'order_id' => $transactionDatas['data']['metadata']['order_id'] ?? null,
                'subject' => $transactionDatas['data']['metadata']['subject'] ?? null,
                'transaction_date' => $transactionDatas['data']['paid_at'] ?? null,
                'amount' => $transactionDatas['data']['amount'] / 100 ?? null,
                'status' => $transactionDatas['data']['status'] ?? null,
                'network' => $transactionDatas['data']['metadata']['network'] ?? null,
                'email' => $transactionDatas['data']['customer']['email'] ?? null,
                'number' => $transactionDatas['data']['metadata']['phone'] ?? null,
                'reference' => $transactionDatas['data']['reference'] ?? null,
                'customer_code' => $transactionDatas['data']['customer']['customer_code'] ?? null,
                'pay_channel' => $transactionDatas['data']['channel'] ?? null,
                'channel' => $transactionDatas['data']['metadata']['channel'] ?? null,
                'meternumber' => $transactionDatas['data']['metadata']['meternumber'] ?? null,
                'provider' => $transactionDatas['data']['metadata']['provider'] ?? null,
                'mobile' => $transactionDatas['data']['metadata']['mobile'] ?? null,
                'meterid' => $transactionDatas['data']['metadata']['meterid'] ?? null,
                'meter_email' => $transactionDatas['data']['metadata']['meter_email'] ?? null,
            ];

            $order_id = $transactionDetails['order_id'];

            // Check if the order_id already exists
            if (!Transaction::where('order_id', $order_id)->exists()) {
                $transactionData = [
                    'order_id'  => $order_id,
                    'email'     => $transactionDetails['email'],
                    'status'    => $transactionDetails['status'],
                    'amount'    => $transactionDetails['amount'],
                    'channel'   => 'web',
                    'type'      => 'Card' . '/' . $transactionDetails['subject'],
                    'reference' => $transactionDetails['reference'],
                    'customer'  => $transactionDetails['customer_code'],
                    'paid_at'   => $transactionDetails['transaction_date'],
                    'network'   => $transactionDetails['network'],
                    'number' => $transactionDetails['number'],
                ];

                if ($transactionDetails['pay_channel'] == 'card') {
                    $metadataChannel = $transactionDetails['channel'];

                    if ($metadataChannel == 'wallet' && Auth::check()) {
                        // Wallet top-up
                        $mailData = [
                            'transact' => $order_id,
                            'amount' => $transactionData['amount'],
                            'fname' => Auth::user()->fName,
                            'lname' => Auth::user()->lName,
                        ];

                        $user = Auth::user();
                        $user->wallet->increment('current_balance', $transactionData['amount']);
                        $transactionData['user_id'] = $user->id;
                        Transaction::create($transactionData);

                        Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.wallet', 'Wallet Top Up Successful'));

                        return view('settle.payment-success', compact('transactionDetails'));
                    } elseif ($metadataChannel == 'data') {
                        // Data purchase
                        $dataprice = Dataprice::where('productCode', $transactionDetails['network'])->first();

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

                            $data = dataArtime("beneficiary", $transactionDetails['number'], $transactionDetails['network'], $originalAmount, $service_id, $requestType);

                            if ($data['message'] == 'success' && $data['details']['status']) {
                                $transactionData['status'] = 'Approved';
                            } elseif ($data['message'] == 'success' && !$data['details']['status']) {
                                $transactionData['status'] = 'Processing';
                            } else {
                                $transactionData['status'] = 'failure';
                            }

                            Transaction::create($transactionData);

                            ThirdWallet::query()->update([
                                'mobilenig' => $data['details']['wallet_balance'],
                            ]);

                            if ($transactionData['status'] == 'Approved') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.data', $mailData['network'] . ' Data Top Up Successful'));
                                return view('settle.payment-success', compact('transactionDetails'));
                            } elseif ($transactionData['status'] == 'Processing') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.data', $mailData['network'] . ' Data Top Up Processing'));
                                return view('settle.payment-pending', compact('transactionDetails'));
                            } else {
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                                return view('settle.payment-failure', compact('transactionDetails'));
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

                            $airtimedata = dataArtime("phoneNumber", $transactionDetails['number'], $transactionDetails['network'], $transactionData['amount'], $service_id, $service_type);

                            if ($airtimedata['message'] == 'success' && $airtimedata['details']['status']) {
                                $transactionData['status'] = 'Approved';
                            } elseif ($airtimedata['message'] == 'success' && !$airtimedata['details']['status']) {
                                $transactionData['status'] = 'Processing';
                            } else {
                                $transactionData['status'] = 'failure';
                            }

                            Transaction::create($transactionData);

                            ThirdWallet::query()->update([
                                'mobilenig' => $airtimedata['details']['wallet_balance'],
                            ]);

                            if ($transactionData['status'] == 'Approved') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.airtime', $mailData['network'] . ' Airtime Top Up Successful'));
                                return view('settle.payment-success', compact('transactionDetails'));
                            } elseif ($transactionData['status'] == 'Processing') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.airtime', $mailData['network'] . ' Airtime Top Up Processing'));
                                return view('settle.payment-pending', compact('transactionDetails'));
                            } else {
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                                return view('settle.payment-failure', compact('transactionDetails'));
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

                            // $electricitydata = $electric = electricity($transactionDetails['provider'], $transactionDetails['meternumber'], $transactionData['amount'], $transactionDetails['meter_email'], $transactionDetails['mobile'], $transcriptId, $transactionDetails['meterid']);
                            $electricitydata = payelect($transactionDetails['provider'], $transactionDetails['meternumber'], $transactionData['amount'], $transactionDetails['mobile']);

                            if (isset($electricitydata['code']) && $electricitydata['code'] == '000' && is_array($electricitydata['content']) && isset($electricitydata['content']['transactions']['status'])) {
                                if ($electricitydata['code'] == '000' && $electricitydata['content']['transactions']['status']) {
                                    $transactionData['status'] = 'Approved';
                                } elseif ($electricitydata['code'] == '099' && ['content']['transactions']['status']) {
                                    $transactionData['status'] = 'Processing';
                                } else {
                                    $transactionData['status'] = 'failure';
                                }

                                Transaction::create($transactionData);

                                $vtpass = getBalance();
                                ThirdWallet::query()->update([
                                    'vtpass' => $vtpass['contents']['balance'],
                                ]);

                                $mailData = [
                                    'transact' => $order_id,
                                    'provider' => $electricity->provider,
                                    'token' => $electricitydata['token'],
                                    'amount' => $transactionData['amount'],
                                ];

                                if ($transactionData['status'] == 'Approved') {
                                    Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'] . ' Electricity Top Up Successful'));
                                    return view('settle.payment-success', compact('transactionDetails'));
                                } elseif ($transactionData['status'] == 'Processing') {
                                    Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'] . ' Electricity Top Up Processing'));
                                    return view('settle.payment-pending', compact('transactionDetails'));
                                } else {
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                                    return view('settle.payment-failure', compact('transactionDetails'));
                                }
                            } else {
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                                return view('settle.payment-failure', compact('transactionDetails'));
                            }
                        }
                    }
                }
            } else {
                // Order ID already exists
                $existingPayment = Transaction::where('order_id', $order_id)->first();
                if ($existingPayment->status == 'failed') {
                    return view('settle.payment-failure', compact('transactionDetails'));
                } elseif ($existingPayment->status == 'pending') {
                    return view('settle.payment-pending', compact('transactionDetails'));
                } else {
                    return view('settle.payment-success', compact('transactionDetails'));
                }
            }
        } else {
            // If payment status is not success, redirect to the failed page
            return view('settle.payment-failure', compact('transactionDetails'));
        }
    }

    public function showStatus()
    {
        $payment = Transaction::all();
        return view('transact.index', compact('payment'));
    }

    public function statusSearch(Request $request)
    {
        $request->validate(
            ['transid' => 'required|string'],
            [
                'transid.required' => 'Transaction ID, Phone number, or Email Address is required',
                'transid.string' => 'Transaction ID, Phone number, or Email Address is required',
            ]
        );

        $query = $request->input('transid');

        $transactions = Transaction::where(function ($q) use ($query) {
            $q->where('reference', $query)
                ->orWhere('email', $query)
                ->orWhere('order_id', $query);
            // ->orWhere('phone', $query);
        })->orderBy('created_at', 'desc')->get();
        return view('transact.details', compact('transactions'));
    }


    public function showAirtimePaymentSuccess()
    {
        return view('settle.airtime-payment-success');
    }

    public function showDataPaymentSuccess()
    {
        return view('settle.data-payment-success');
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
            'subject' => "Wallet Top Up",
            'channel' => 'wallet',
        ];
        return $this->redirectToPayment($amount, $email, $metadata);
    }
    public function webHandle(Request $request)
    {
        // Only a POST request with Paystack signature header gets our attention
        if ($request->method() !== 'POST' || !$request->hasHeader('X-Paystack-Signature')) {
            return response()->json(['message' => 'Invalid request'], 400);
        }

        // Retrieve the request's body
        $input = $request->getContent();
        $whatsAppService = app(WhatsAppService::class);

        // Define Paystack secret key
        $paystackSecretKey = env('PAYSTACK_SECRET_KEY'); // Make sure to set your secret key in config/services.php

        // Validate event to avoid timing attack
        if ($request->header('X-Paystack-Signature') !== hash_hmac('sha512', $input, $paystackSecretKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // Parse event (which is JSON string) as object
        $event = json_decode($input);

        // Check if the event type is 'charge.success'
        if ($event->event === 'charge.success') {
            // Perform actions specific to 'charge.success' event
            // For example, you can retrieve information about the payment
            $payload = $event->data;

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
                'number' => $payload->metadata->number ?? null,
                'meternumber' => $payload->metadata->meternumber ?? null,
                'provider' => $payload->metadata->provider ?? null,
                'meter_email' => $payload->metadata->meter_email ?? null,
                'mobile' => $payload->metadata->mobile ?? null,
                'meterid' => $payload->metadata->meterid ?? null,
            ];


            // Find user by email
            $user = User::where('email', $transactionDetails['email'])->first();

            // Check if user exists
            if ($user && $transactionDetails['pay_channel'] === 'dedicated_nuban') {
                // Check if the transaction has already been processed
                $existingTransaction = Transaction::where('reference', $transactionDetails['reference'])->first();

                if (!$existingTransaction) {
                    // Retrieve the wallet for the user
                    $wallet = Wallet::where('user_id', $user->id)->first();

                    // Add the amount to the user's wallet balance
                    $wallet->current_balance += $transactionDetails['amount'];
                    $wallet->save();

                    // Generate a random transaction ID
                    $transactionId = Str::random(10);

                    // Insert into the transaction table
                    Transaction::create([
                        'order_id' => $transactionId,
                        'email' => $transactionDetails['email'],
                        'status' => $transactionDetails['status'],
                        'amount' => $transactionDetails['amount'],
                        'channel' => 'Bank Transfer',
                        'type' => 'Bank Transfer', // You may adjust this as per your business logic
                        'reference' => $transactionDetails['reference'],
                        'customer' => $transactionDetails['customer'],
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
                    'type' => 'Bank Transfer' . '/' . $transactionDetails['subject'],
                    'reference' => $transactionDetails['reference'],
                    'customer' => $transactionDetails['customer'],
                    'paid_at' => $transactionDetails['transaction_date'],
                ];

                if (!$existingTransaction) {
                    if ($transactionDetails['channel'] === 'data') {
                        // Data channel logic
                        $dataprice = Dataprice::where('productCode', $transactionDetails['network'])->first();

                        // Proceed with data logic...
                        if ($dataprice) {
                            $mailData = [
                                'transact' => $transactionData['order_id'],
                                'network' => $dataprice->network,
                                'amount' => $transactionData['amount'],
                                'datasize' => $dataprice->datasize,
                                'validity' => $dataprice->validity,
                                'number' => $transactionData['customer'],
                            ];

                            $service_id = $dataprice->service_id;
                            $requestType = $dataprice->requestType;
                            $originalAmount = $dataprice->originalPrice;

                            $data = dataArtime("beneficiary", $transactionDetails['number'], $transactionDetails['network'], $originalAmount, $service_id, $requestType);

                            if ($data['message'] == 'success' && $data['details']['status']) {
                                $transactionData['status'] = 'Approved';
                            } elseif ($data['message'] == 'success' && !$data['details']['status']) {
                                $transactionData['status'] = 'Processing';
                            } else {
                                $transactionData['status'] = 'failure';
                            }

                            Transaction::create($transactionData);

                            // Update third wallet balance
                            ThirdWallet::query()->update([
                                'mobilenig' => $data['details']['wallet_balance'],
                            ]);

                            if ($transactionData['status'] == 'Approved' || $transactionData['status'] == 'Processing') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.data', $mailData['network'] . ' Data Top Up Successful'));
                                if ($transactionData['status'] == 'Approved') {
                                    return view('settle.payment-success', compact('transactionDetails'));
                                } else {
                                    return view('settle.payment-pending', compact('transactionDetails'));
                                }
                            } else {
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                                return view('settle.payment-failure', compact('transactionDetails'));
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

                            $airtimedata = dataArtime("phoneNumber", $transactionDetails['number'], $transactionDetails['network'], $transactionDetails['amount'], $service_id, $service_type);

                            if ($airtimedata['message'] == 'success' && $airtimedata['details']['status']) {
                                $transactionData['status'] = 'Approved';
                            } elseif ($airtimedata['message'] == 'success' && !$airtimedata['details']['status']) {
                                $transactionData['status'] = 'Processing';
                            } else {
                                $transactionData['status'] = 'failure';
                            }

                            Transaction::create($transactionData);

                            // Update third wallet balance
                            ThirdWallet::query()->update([
                                'mobilenig' => $airtimedata['details']['wallet_balance'],
                            ]);

                            if ($transactionData['status'] == 'Approved' || $transactionData['status'] == 'Processing') {
                                Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.airtime', $mailData['network'] . ' Airtime Top Up Successful'));
                                if ($transactionData['status'] == 'Approved') {
                                    return view('settle.payment-success', compact('transactionDetails'));
                                } else {
                                    return view('settle.payment-pending', compact('transactionDetails'));
                                }
                            } else {
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                                return view('settle.payment-failure', compact('transactionDetails'));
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
                            $electricitydata = payelect($transactionDetails['provider'], $transactionDetails['meternumber'], $transactionData['amount'], $transactionDetails['mobile']);

                            if (isset($electricitydata['code']) && $electricitydata['code'] == '000' && is_array($electricitydata['content']) && isset($electricitydata['content']['transactions']['status'])) {
                                if ($electricitydata['code'] == '000' && $electricitydata['content']['transactions']['status']) {
                                    $transactionData['status'] = 'Approved';
                                } elseif ($electricitydata['code'] == '099' && ['content']['transactions']['status']) {
                                    $transactionData['status'] = 'Processing';
                                } else {
                                    $transactionData['status'] = 'failure';
                                }

                                Transaction::create($transactionData);

                                $vtpass = getBalance();
                                ThirdWallet::query()->update([
                                    'vtpass' => $vtpass['contents']['balance'],
                                ]);

                                $mailData = [
                                    'transact' => $transactionDetails['order_id'],
                                    'provider' => $electricity->provider,
                                    'token' => $electricitydata['token'],
                                    'amount' => $transactionData['amount'],
                                ];

                                if ($transactionData['status'] == 'Approved') {
                                    Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'] . ' Electricity Top Up Successful'));
                                    return view('settle.payment-success', compact('transactionDetails'));
                                } elseif ($transactionData['status'] == 'Processing') {
                                    Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'] . ' Electricity Top Up Processing'));
                                    return view('settle.payment-pending', compact('transactionDetails'));
                                } else {
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                                    return view('settle.payment-failure', compact('transactionDetails'));
                                }
                            } else {
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                                return view('settle.payment-failure', compact('transactionDetails'));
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
                        $wallet = Wallet::where('user_id', $user->id)->first();
                        $wallet->increment('current_balance', $transactionDetails['amount']);

                        // Create a transaction record for wallet top-up
                        $transactionData['type'] = 'Wallet Top Up';
                        $transactionData['user_id'] = $user->id;
                        Transaction::create($transactionData);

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
                    'type' => 'USSD' . '/' . $transactionDetails['subject'],
                    'reference' => $transactionDetails['reference'],
                    'customer' => $transactionDetails['customer'],
                    'paid_at' => $transactionDetails['transaction_date'],
                ];

                if (!$existingTransaction) {
                    if ($transactionDetails['channel'] === 'data') {
                        $dataprice = Dataprice::where('productCode', $transactionDetails['network'])->first();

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

                        $data = dataArtime("beneficiary", $transactionDetails['number'], $transactionDetails['network'], $originalAmount, $service_id, $requestType);

                        if ($data['message'] == 'success' && $data['details']['status']) {
                            $transactionData['status'] = 'Approved';
                        } elseif ($data['message'] == 'success' && !$data['details']['status']) {
                            $transactionData['status'] = 'Processing';
                        } else {
                            $transactionData['status'] = 'failure';
                        }

                        Transaction::create($transactionData);

                        // Update third wallet balance
                        ThirdWallet::query()->update([
                            'mobilenig' => $data['details']['wallet_balance'],
                        ]);

                        if ($transactionData['status'] == 'Approved' || $transactionData['status'] == 'Processing') {
                            Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.data', $mailData['network'] . ' Data Top Up Successful'));
                            if ($transactionData['status'] == 'Approved') {
                                return view('settle.payment-success', compact('transactionDetails'));
                            } else {
                                return view('settle.payment-pending', compact('transactionDetails'));
                            }
                        } else {
                            Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                            return view('settle.payment-failure', compact('transactionDetails'));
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

                        $airtimedata = dataArtime("phoneNumber", $transactionDetails['number'], $transactionDetails['network'], $transactionDetails['amount'], $service_id, $service_type);

                        if ($airtimedata['message'] == 'success' && $airtimedata['details']['status']) {
                            $transactionData['status'] = 'Approved';
                        } elseif ($airtimedata['message'] == 'success' && !$airtimedata['details']['status']) {
                            $transactionData['status'] = 'Processing';
                        } else {
                            $transactionData['status'] = 'failure';
                        }

                        Transaction::create($transactionData);

                        // Update third wallet balance
                        ThirdWallet::query()->update([
                            'mobilenig' => $airtimedata['details']['wallet_balance'],
                        ]);

                        if ($transactionData['status'] == 'Approved' || $transactionData['status'] == 'Processing') {
                            Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.airtime', $mailData['network'] . ' Airtime Top Up Successful'));
                            if ($transactionData['status'] == 'Approved') {
                                return view('settle.payment-success', compact('transactionDetails'));
                            } else {
                                return view('settle.payment-pending', compact('transactionDetails'));
                            }
                        } else {
                            Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                            return view('settle.payment-failure', compact('transactionDetails'));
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
                            $electricitydata = payelect($transactionDetails['provider'], $transactionDetails['meternumber'], $transactionData['amount'], $transactionDetails['mobile']);

                            if (isset($electricitydata['code']) && $electricitydata['code'] == '000' && is_array($electricitydata['content']) && isset($electricitydata['content']['transactions']['status'])) {
                                if ($electricitydata['code'] == '000' && $electricitydata['content']['transactions']['status']) {
                                    $transactionData['status'] = 'Approved';
                                } elseif ($electricitydata['code'] == '099' && ['content']['transactions']['status']) {
                                    $transactionData['status'] = 'Processing';
                                } else {
                                    $transactionData['status'] = 'failure';
                                }

                                Transaction::create($transactionData);

                                $vtpass = getBalance();
                                ThirdWallet::query()->update([
                                    'vtpass' => $vtpass['contents']['balance'],
                                ]);

                                $mailData = [
                                    'transact' => $transactionDetails['order_id'],
                                    'provider' => $electricity->provider,
                                    'token' => $electricitydata['token'],
                                    'amount' => $transactionData['amount'],
                                ];

                                if ($transactionData['status'] == 'Approved') {
                                    Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'] . ' Electricity Top Up Successful'));
                                    return view('settle.payment-success', compact('transactionDetails'));
                                } elseif ($transactionData['status'] == 'Processing') {
                                    Mail::to($transactionDetails['email'])->send(new Mailer($mailData, 'template.electricity', $mailData['provider'] . ' Electricity Top Up Processing'));
                                    return view('settle.payment-pending', compact('transactionDetails'));
                                } else {
                                    Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                                    return view('settle.payment-failure', compact('transactionDetails'));
                                }
                            } else {
                                Mail::to($transactionDetails['email'])->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                                return view('settle.payment-failure', compact('transactionDetails'));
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
                        $wallet = Wallet::where('user_id', $user->id)->first();
                        $wallet->increment('current_balance', $transactionDetails['amount']);

                        // Create a transaction record for wallet top-up
                        $transactionData['type'] = 'Wallet Top Up';
                        $transactionData['user_id'] = $user->id;
                        Transaction::create($transactionData);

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
    }

    public function AppHandle(Request $request)
    {
        // Instantiate WhatsAppService
        $whatsAppService = app(WhatsAppService::class);

        // Validate request
        $request->validate([
            'number' => 'required|numeric|digits:11',
        ], [
            'number.required' => 'WhatsApp enabled number is required',
            'number.numeric' => 'WhatsApp enabled number must be numeric',
            'number.digits' => 'WhatsApp enabled number must be 11 digits',
        ]);

        // Check if the number starts with "0" and its length is 11
        if (substr($request->number, 0, 1) === "0" && strlen($request->number) === 11) {
            // Replace the "0" with "234" to get the international format
            $internationalNumber = "234" . substr($request->number, 1);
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
        $whatsAppService->whatsApp($internationalNumber, view('template.whatsapp.otp', compact('mailData'))->render());

        // Redirect with success message
        return redirect('account/whatsapp-otp')->with('success', 'OTP has been sent to your WhatsApp');
    }

    public function refundTransaction($reference)
    {
        $whatsAppService = app(WhatsAppService::class);
        $token = env('MOBILENIG_API_KEY');
        $url = env('MOBILENIG_API_KEY_URL') . '/query';
        $authorization = "Bearer " . $token;

        try {
            $response = Http::withHeaders([
                'Authorization' => $authorization,
                'Content-Type' => 'application/json',
            ])->get($url, ['trans_id' => $reference]);
        } catch (\Exception $e) {
            Log::error('HTTP Request failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to fetch transaction details. Please try again.');
        }

        $check = $response->json();
        $transaction = Transaction::where('reference', $reference)->first();

        if (!$transaction) {
            return redirect()->back()->with('error', 'Transaction not found.');
        }

        $user = User::with('wallet')->find($transaction->user_id);
        if (!$user) {
            return redirect()->back()->with('error', 'User associated with the transaction not found.');
        }

        $newStatus = $check['details']['status'] ?? null;
        if ($newStatus && $newStatus !== $transaction->status) {
            $transaction->update(['status' => $newStatus]);
        }

        if ($check['message'] === 'failure' && $newStatus === 'Cancelled') {
            if ($user->wallet && $transaction->failed_count != 1) {
                $user->wallet->increment('current_balance', $transaction->amount);
                $transaction->update(['failed_count' => 1]);

                $trans = [
                    'user_id' => $user->id,
                    'order_id' => Str::random(10),
                    'email' => $user->email,
                    'status' => 'success',
                    'amount' => $transaction->amount,
                    'type' => 'Failed Transaction',
                    'reference' => Str::random(10),
                    'customer' => $user->number,
                    'paid_at' => now(),
                ];

                Transaction::create($trans);

                $mailData = [
                    'amount' => $transaction->amount,
                    'reference' => $trans['reference'],
                ];

                $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.failed', compact('mailData'))->render());
                Mail::to($user->email)->send(new Mailer($mailData, 'template.failed', 'Failed Transaction'));

                return redirect()->back()->with('success', 'Transaction refunded successfully.');
            } else {
                return redirect()->back()->with('error', 'Refund already processed or wallet not found.');
            }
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
        $whatsAppService = app(WhatsAppService::class);

        // Retrieve relevant user data (phone number, first name, last name)
        $users = User::select('number', 'fname', 'lname', 'whatsappNumber')->get();

        foreach ($users as $user) {
            // Validate and format the phone number
            if (substr($user->number, 0, 1) === "0" && strlen($user->number) === 11) {
                // Replace the "0" with "234" to get the international format
                $internationalNumber = "234" . substr($user->number, 1);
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
            $whatsAppService->whatsApp($numbers, view('template.whatsapp.newyear', compact('mailData'))->render());

            // Add a delay to avoid spamming
            sleep(15);
        }

        // After all users have been processed, redirect back
        return redirect()->back()->with('success', 'Messages sent successfully.');
    }

    public function newUsers()
    {
        $whatsAppService = app(WhatsAppService::class);

        // Load the Excel file
        $filePath = storage_path('app/public/Camp-3.xlsx'); // Adjust the path as needed
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        foreach ($rows as $row) {
            $number = $row[0]; // Assuming the numbers are in the first column

            // Validate and format the phone number
            $number = $this->validatePhoneNumber($number); // Implement this function as needed
            if (!$number) {
                continue; // Skip invalid numbers
            }

            // Send the WhatsApp message
            // Log::info($number);
            $whatsAppService->whatsApp($number, view('template.whatsapp.promo')->render());

            // Add a delay to avoid spamming
            sleep(20);
        }
    }

    // Helper function to validate and format phone numbers
    private function validatePhoneNumber($number)
    {
        // Add validation logic, e.g., check if the number is valid and in the correct format
        $number = preg_replace('/\D/', '', $number); // Remove non-numeric characters
        if (strlen($number) < 10 || strlen($number) > 15) {
            return false; // Invalid number
        }

        return $number;
    }
}
