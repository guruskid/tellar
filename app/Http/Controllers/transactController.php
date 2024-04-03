<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Unicodeveloper\Paystack\Paystack;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Mail\Mailer;
use App\Models\Wallet;
use App\Models\Airtimeprice;
use App\Models\Transaction;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use App\Models\Dataprice;
use Illuminate\Support\Facades\Crypt;

class transactController extends Controller
{
    private function redirectToPayment($dataAmount, $dataEmail, $dataNumber, $dataNetwork, $subject, $channel)
    {
        $paystack = new Paystack();

        $transcriptId = Str::random(10); // Adjust the length as needed

        $transactionData = [
            'amount' => $dataAmount . '00',
            'email' => $dataEmail,
            'metadata' => json_encode([
                'order_id' => $transcriptId,
                'subject' => $subject,
                'number' => $dataNumber,
                'network' => $dataNetwork,
                'channel' => $channel,
            ]),
        ];

        $paystack->getAuthorizationUrl($transactionData);
        $paymentUrl = $paystack->url;

        return redirect($paymentUrl);
    }

    private function dataArtime($dataField, $dataValue, $dataNetwork, $originalAmount, $service_id, $requestType)
    {
        $token = env('MOBILENIG_API_KEY');
        $url = env('MOBILENIG_API_KEY_URL');
        $authorization = "Bearer " . $token;
        $content_type = "application/json";
        $transactionId = mt_rand(1000000000, 9999999999); // Generate a random 10-digit number
        $transcriptId = Carbon::now()->timezone('Africa/Lagos')->format('YmdHis');

        $data = [
            "service_id" => $service_id,
            "service_type" => $requestType,
            $dataField => $dataValue,
            "trans_id" => $transcriptId,
            "code" => $dataNetwork,
            "amount" => $originalAmount,
        ];

        $response = Http::withHeaders([
            'Authorization' => $authorization,
            'Content-Type' => $content_type
        ])->post($url, $data);

        return $response->json();
    }

    public function showOrder(Request $request, $type)
    {
        $number = $request->input('number');
        $network = $request->input('network');
        $amount = $request->input('amount');
        $email = $request->input('email');

        $dataNumber = $request->input('datanumeber');
        $dataNetwork = urlencode(Crypt::encrypt($request->input('datanetwork')));
        $dataAmount = $request->input('dataamount');
        $dataEmail = $request->input('dataemail');

        // Fetch Network information based on the selected network
        $dataNetworkName = ($type == 'airtime') ? null : DataPrice::where('productCode', Crypt::decrypt(urldecode($dataNetwork)))->value('network');
        $airtimeNetworkName = ($type == 'airtime') ? Airtimeprice::where('service_id', $network)->value('network') : null;

        // Check if all required fields are present
        if (($type == 'airtime' && ($number == null || $network == null || $amount == null || $email == null))
            || ($type == 'data' && ($dataNetwork == null || $dataNumber == null || $dataAmount == null || $dataEmail == null))
        ) {
            return redirect()->back();
        }

        $view = ($type == 'airtime') ? 'settle.airtime-order' : 'settle.data-order';

        // Prepare data array based on the order type
        $data = ($type == 'airtime') ? compact('number', 'network', 'amount', 'email', 'airtimeNetworkName') : compact('dataNetwork', 'dataNumber', 'dataAmount', 'dataEmail', 'dataNetworkName');

        // Return view with data
        // dd($data);
        return view($view, $data);
    }

    public function processData($dataNumber, $dataNetwork, $dataAmount, $dataEmail)
    {
        // Fetch Dataprice record
        $dataprice = Dataprice::where('productCode', Crypt::decrypt($dataNetwork))->first();

        // Define $provider with a default value
        $provider = ($dataprice) ? $dataprice->network : 'None';

        // Check if user is authenticated
        if (Auth::check()) {
            // Check if user's wallet has sufficient balance
            if (Auth::user()->wallet->current_balance >= $dataAmount) {
                // Deduct the amount from the user's wallet
                Auth::user()->wallet->decrement('current_balance', $dataAmount);

                // Check if the transaction has already been processed
                if (session()->has('data_top_up_processed')) {
                    // Increment the wallet balance by the same amount
                    Auth::user()->wallet->increment('current_balance', $dataAmount);
                    // Transaction has already been processed, redirect to home page
                    session()->forget('data_top_up_processed');
                    return redirect()->route('home');
                }

                // Extract required information from Dataprice record
                $service_id = $dataprice->service_id;
                $requestType = $dataprice->requestType;
                $originalAmount = $dataprice->originalPrice;
                $transcriptId = Str::random(10);

                // Call the dataArtime method
                $data = $this->dataArtime("beneficiary", $dataNumber, Crypt::decrypt($dataNetwork), $originalAmount, $service_id, $requestType);

                // Create transaction record
                $datadb = [
                    'user_id' => Auth::user()->id, // Replace with the actual user ID
                    'order_id' => $transcriptId,
                    'email' => $dataEmail,
                    'status' => $data['details']['status'],
                    'amount' => $dataAmount,
                    'type' => $provider . ' Data Top Up',
                    'reference' => $data['details']['trans_id'],
                    'customer' => $data['details']['details']['beneficiary'],
                    'paid_at' => now(),
                ];
                Transaction::create($datadb);

                // Set session flag to indicate successful processing
                session()->put('data_top_up_processed', true);

                // Send email notification
                $mailData = [
                    'transact' => $datadb['order_id'],
                    'network' => $dataprice->network,
                    'amount' => $dataAmount,
                    'datasize' => $dataprice->datasize,
                    'validity' => $dataprice->validity,
                    'number' => $dataNumber,
                ];

                // Determine the appropriate view based on dataArtime response
                if ($data['message'] == 'success' && $data['details']['status']) {
                    Mail::to($dataEmail)->send(new Mailer($mailData, 'template.data', $provider . ' Data Top Up Successful'));
                    return view('settle.data-payment-process', compact('data', 'dataAmount', 'transcriptId', 'provider'));
                } else {
                    // VTPass recharge failed
                    Auth::user()->wallet->increment('current_balance', $dataAmount);
                    return view('settle.data-payment-fail', compact('data', 'dataAmount', 'transcriptId', 'provider'));
                }
            } else {
                // User's wallet balance is insufficient
                return view('settle.insufficient');
            }
        } else {
            // User is not authenticated, redirect to payment page
            return $this->redirectToPayment($dataAmount, $dataEmail, $dataNumber, Crypt::decrypt($dataNetwork), "{$provider} Data Top Up", 'data');
        }
    }

    // processing airtime
    public function processAirtime($number, $network, $amount, $email)
    {
        $airtime = Airtimeprice::where('service_id', $network)->first();

        // Define $provider with a default value
        $provider = ($airtime) ? $airtime->network : 'None';

        // Check if user is authenticated
        if (Auth::check()) {
            // Check if user's wallet exists and has sufficient balance
            if (optional(Auth::user()->wallet)->current_balance >= $amount) {
                // Deduct the amount from the user's wallet
                Auth::user()->wallet->decrement('current_balance', $amount);

                // Check if the transaction has already been processed
                if (session()->has('airtime_top_up_processed')) {
                    // Increment the wallet balance by the same amount
                    Auth::user()->wallet->increment('current_balance', $amount);
                    // Transaction has already been processed, redirect to home page
                    session()->forget('airtime_top_up_processed');
                    return redirect()->route('home');
                }

                // Extract required information from Dataprice record
                $service_id = $airtime->service_id;
                $service_type = $airtime->service_type;
                $transcriptId = Str::random(10);

                // Call the dataArtime method
                $airtimedata = $this->dataArtime("phoneNumber", $number, $network, $amount, $service_id, $service_type);

                // Create transaction record
                $airtimedb = [
                    'user_id' => Auth::id(),
                    'order_id' => $transcriptId,
                    'email' => $email,
                    'status' => $airtimedata['details']['status'],
                    'amount' => $amount,
                    'type' => $provider . ' Airtime Top Up',
                    'reference' => $airtimedata['details']['trans_id'],
                    'customer' => $airtimedata['details']['details']['phoneNumber'],
                    'paid_at' => now(),
                ];
                Transaction::create($airtimedb);

                // Set session flag to indicate successful processing
                session()->put('airtime_top_up_processed', true);

                // Send email notification
                $mailData = [
                    'transact' => $airtimedb['order_id'],
                    'network' => $airtime->network,
                    'amount' => $amount,
                    'number' => $number,
                ];

                if ($airtimedata['message'] == 'success' && $airtimedata['details']['status']) {
                    Mail::to($email)->send(new Mailer($mailData, 'template.airtime', $provider . ' Airtime Top Up Successful'));
                    return view('settle.airtime-payment-process', compact('airtimedata', 'amount', 'transcriptId', 'provider'));
                } else {
                    // VTPass recharge failed
                    Auth::user()->wallet->increment('current_balance', $amount);
                    return view('settle.airtime-payment-fail', compact('airtimedata', 'amount', 'transcriptId', 'provider'));
                }
            } else {
                // User's wallet balance is insufficient
                return view('settle.insufficient');
            }
        } else {
            // User is not authenticated, redirect to payment page
            return $this->redirectToPayment($amount, $email, $number, $network, "{$provider} Airtime Top Up", 'airtime');
        }
    }

    public function handleGatewayCallback(Request $request)
    {
        $paystack = new Paystack();
        $transactionDetails = $paystack->getPaymentData($request->input('trxref'));
        // dd($transactionDetails);
        // Check if the payment is successful
        if (isset($transactionDetails['data']['status']) && $transactionDetails['data']['status'] == 'success') {
            $order_id = $transactionDetails['data']['metadata']['order_id'];

            // Check if the order_id already exists
            if (!Transaction::where('order_id', $order_id)->exists()) {
                // Proceed with inserting payment data
                $transactionData = [
                    'order_id'  => $order_id,
                    'email'     => $transactionDetails['data']['customer']['email'],
                    'status'    => $transactionDetails['data']['status'],
                    'amount'    => $transactionDetails['data']['amount'] / 100,
                    'type'      => $transactionDetails['data']['metadata']['subject'],
                    'reference' => $transactionDetails['data']['reference'],
                    'customer'  => $transactionDetails['data']['customer']['customer_code'],
                    'paid_at'   => $transactionDetails['data']['paid_at'],
                ];

                if ($transactionDetails['data']['channel'] == 'card') {
                    // Insert data only if payment channel is card
                    $metadataChannel = $transactionDetails['data']['metadata']['channel'];
                    if ($metadataChannel == 'wallet') {
                        $mailData = [
                            'transact' => $order_id,
                            'amount' => $transactionDetails['data']['amount'] / 100,
                        ];
                        if (Auth::check()) {
                            $user = Auth::user();
                            $user->wallet->increment('current_balance', $transactionDetails['data']['amount'] / 100); // Convert amount back to naira from kobo
                            $transactionData['user_id'] = $user->id;
                            Transaction::create($transactionData);

                            Mail::to($transactionDetails['data']['customer']['email'])->send(new Mailer($mailData, 'template.wallet', 'Wallet Top Up Successful'));
                        }
                    } elseif ($metadataChannel == 'data') {
                        $dataprice = Dataprice::where('productCode', $transactionDetails['data']['metadata']['network'])->first();

                        // dd($dataprice);

                        // Send email notification
                        $mailData = [
                            'transact' => $order_id,
                            'network' => $dataprice->network,
                            'amount' => $transactionDetails['data']['amount'] / 100,
                            'datasize' => $dataprice->datasize,
                            'validity' => $dataprice->validity,
                            'number' => $transactionDetails['data']['metadata']['number'],
                        ];

                        if ($dataprice) {
                            $service_id = $dataprice->service_id;
                            $requestType = $dataprice->requestType;
                            $originalAmount = $dataprice->originalPrice;

                            $data = $this->dataArtime("beneficiary", $transactionDetails['data']['metadata']['number'], $transactionDetails['data']['metadata']['network'], $originalAmount, $service_id, $requestType);

                            if ($data['message'] == 'success' && $data['details']['status']) {
                                $transactionData['status'] = 'Approved';
                            } elseif ($data['message'] == 'success' && !$data['details']['status']) {
                                $transactionData['status'] = 'Processing';
                            } else {
                                $transactionData['status'] = 'failure';
                            }

                            Transaction::create($transactionData);

                            if ($transactionData['status'] == 'Approved') {
                                Mail::to($transactionDetails['data']['customer']['email'])->send(new Mailer($mailData, 'template.data', $mailData['network'] . ' Data Top Up Successful'));
                                return view('settle.payment-success', compact('transactionDetails'));
                            } elseif ($transactionData['status'] == 'Processing') {
                                Mail::to($transactionDetails['data']['customer']['email'])->send(new Mailer($mailData, 'template.data', $mailData['network'] . ' Data Top Up Successful'));
                                return view('settle.payment-pending', compact('transactionDetails'));
                            } else {
                                return view('settle.payment-failure', compact('transactionDetails'));
                            }
                        }
                    } elseif ($metadataChannel == 'airtime') {

                        $airtime = Airtimeprice::where('service_id', $transactionDetails['data']['metadata']['network'])->first();
                        // dd($airtime);

                        // Send email notification
                        $mailData = [
                            'transact' => $order_id,
                            'network' => $airtime->network,
                            'amount' => $transactionDetails['data']['amount'] / 100,
                            'number' => $transactionDetails['data']['metadata']['number'],
                        ];

                        if ($airtime) {
                            $service_id = $airtime->service_id;
                            $service_type = $airtime->service_type;

                            $airtimedata = $this->dataArtime("phoneNumber", $transactionDetails['data']['metadata']['number'], $transactionDetails['data']['metadata']['network'], $transactionDetails['data']['amount'] / 100, $service_id, $service_type);

                            if ($airtimedata['message'] == 'success' && $airtimedata['details']['status']) {
                                $transactionData['status'] = 'Approved';
                            } elseif ($airtimedata['message'] == 'success' && !$airtimedata['details']['status']) {
                                $transactionData['status'] = 'Processing';
                            } else {
                                $transactionData['status'] = 'failure';
                            }

                            Transaction::create($transactionData);

                            if ($transactionData['status'] == 'Approved') {
                                Mail::to($transactionDetails['data']['customer']['email'])->send(new Mailer($mailData, 'template.airtime', $mailData['network'] . ' Airtime Top Up Successful'));
                                return view('settle.payment-success', compact('transactionDetails'));
                            } elseif ($transactionData['status'] == 'Processing') {
                                Mail::to($transactionDetails['data']['customer']['email'])->send(new Mailer($mailData, 'template.airtime', $mailData['network'] . ' Airtime Top Up Successful'));
                                return view('settle.payment-pending', compact('transactionDetails'));
                            } else {
                                return view('settle.payment-failure', compact('transactionDetails'));
                            }
                        }
                    }
                }
            } else {
                // Order ID already exists
                $existingPayment = Transaction::where('order_id', $order_id)->first();
                if ($existingPayment->status == 'failed') {
                    // Order ID exists with status failed, redirect to failed page
                    return view('settle.payment-failure', compact('transactionDetails'));
                } elseif ($existingPayment->status == 'pending') {
                    // Order ID exists with status pending, redirect to pending page
                    return view('settle.payment-pending', compact('transactionDetails'));
                } else {
                    // Order ID exists with status other than failed or pending, return success view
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
        $number = null; // If you don't have a specific number for wallet top-up
        $network = null; // If it's not applicable for wallet top-up

        return $this->redirectToPayment($amount, $email, $number, $network, 'Wallet Top Up', 'wallet');
    }

    public function topUpWallet(Request $request)
    {
        $request->validate([
            'topUpAmount' => 'required|numeric',
        ], [
            'topUpAmount.required' => 'Top up amount is required',
            'topUpAmount.numeric' => 'Top up amount is required',
        ]);

        $amount = $request->input('topUpAmount');
        $email = Auth::user()->email;
        $number = null; // If you don't have a specific number for wallet top-up
        $network = null; // If it's not applicable for wallet top-up

        return $this->redirectToPayment($amount, $email, $number, $network, 'Wallet Top Up', 'wallet');
    }
    public function webHandle(Request $request)
    {
        // Only a POST request with Paystack signature header gets our attention
        if ($request->method() !== 'POST' || !$request->hasHeader('X-Paystack-Signature')) {
            return response()->json(['message' => 'Invalid request'], 400);
        }

        // Retrieve the request's body
        $input = $request->getContent();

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

            // Find user by email
            $user = User::where('email', $payload->customer->email)->first();

            // Check if user exists
            if ($user && $payload->channel === 'dedicated_nuban') {
                // Check if the transaction has already been processed
                $existingTransaction = Transaction::where('reference', $payload->reference)->first();

                if (!$existingTransaction) {
                    // Retrieve the wallet for the user
                    $wallet = Wallet::where('user_id', $user->id)->first();

                    // Add the amount to the user's wallet balance
                    $wallet->current_balance += $payload->amount / 100;
                    $wallet->save();

                    // Generate a random transaction ID
                    $transactionId = Str::random(10);

                    // Insert into the transaction table
                    Transaction::create([
                        'order_id' => $transactionId,
                        'email' => $payload->customer->email,
                        'status' => $payload->status,
                        'amount' => $payload->amount / 100,
                        'type' => 'Bank Transfer', // You may adjust this as per your business logic
                        'reference' => $payload->reference,
                        'customer' => $payload->customer->customer_code,
                        'paid_at' => $payload->paid_at,
                    ]);

                    // Prepare data for email
                    $mailData = [
                        'fName' => $user->fName,
                        'lName' => $user->lName,
                        'transact' => $transactionId,
                        'amount' => $payload->amount / 100,
                    ];

                    // Send email notification
                    Mail::to($user->email)->send(new Mailer($mailData, 'template.transact', 'Transfer Successfully Completed'));
                }
            }
        }

        // HTTP response code
        http_response_code(200);

        return response()->json(['message' => 'Webhook received'], 200);
    }
}
