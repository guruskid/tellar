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
use App\Models\WhatsappApi;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use App\Models\Dataprice;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use App\Services\WhatsAppService;
use App\Models\Account;
use App\Models\Custodial;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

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
                // dd($data);
                // Check if 'status' key exists within 'details' array
                if (isset($data['details']['status'])) {
                    $status = $data['details']['status'];
                } else {
                    // 'status' key is missing, handle this case
                    $status = 'unknown';
                    // Log or handle the missing 'status' key
                }



                // Create transaction record
                $datadb = [
                    'user_id' => Auth::user()->id, // Replace with the actual user ID
                    'order_id' => $transcriptId,
                    'email' => $dataEmail,
                    'status' => $status,
                    'amount' => $dataAmount,
                    'type' => $provider . ' Data Top Up',
                    'reference' => isset($data['details']['trans_id']) ? $data['details']['trans_id'] : null,
                    'customer' => isset($data['details']['details']['beneficiary']) ? $data['details']['details']['beneficiary'] : null,
                    'paid_at' => now(),
                ];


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
                if ($data['message'] == 'success' && $status) {
                    Transaction::create($datadb);
                    Mail::to($dataEmail)->send(new Mailer($mailData, 'template.data', $provider . ' Data Top Up Successful'));
                    return view('settle.data-payment-process', compact('data', 'dataAmount', 'transcriptId', 'provider'));
                } elseif ($data['message'] == 'failure') {
                    Auth::user()->wallet->increment('current_balance', $dataAmount);
                    return back();
                } else {
                    // VTPass recharge failed
                    Transaction::create($datadb);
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
                if (Auth::user()->role == 007) {
                    Auth::user()->wallet->decrement('current_balance', $amount * 0.985);
                } else {
                    Auth::user()->wallet->decrement('current_balance', $amount);
                }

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

                // Calculate the amount based on the user's role
                $amountToStore = Auth::user()->role == 007 ? $amount * 0.985 : $amount;

                // Create transaction record
                $airtimedb = [
                    'user_id' => Auth::id(),
                    'order_id' => $transcriptId,
                    'email' => $email,
                    'status' => $airtimedata['details']['status'],
                    'amount' => $amountToStore,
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

        // Check if payment is successful
        if (isset($transactionDetails['data']['status']) && $transactionDetails['data']['status'] == 'success') {
            $order_id = $transactionDetails['data']['metadata']['order_id'];

            // Check if the order_id already exists
            if (!Transaction::where('order_id', $order_id)->exists()) {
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
                    $metadataChannel = $transactionDetails['data']['metadata']['channel'];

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

                        Mail::to($transactionDetails['data']['customer']['email'])->send(new Mailer($mailData, 'template.wallet', 'Wallet Top Up Successful'));
                    } elseif ($metadataChannel == 'data') {
                        // Data purchase
                        $dataprice = Dataprice::where('productCode', $transactionDetails['data']['metadata']['network'])->first();

                        if ($dataprice) {
                            $mailData = [
                                'transact' => $order_id,
                                'network' => $dataprice->network,
                                'amount' => $transactionData['amount'],
                                'datasize' => $dataprice->datasize,
                                'validity' => $dataprice->validity,
                                'number' => $transactionDetails['data']['metadata']['number'],
                            ];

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
                        // Airtime top-up
                        $airtime = Airtimeprice::where('service_id', $transactionDetails['data']['metadata']['network'])->first();

                        if ($airtime) {
                            $mailData = [
                                'transact' => $order_id,
                                'network' => $airtime->network,
                                'amount' => $transactionData['amount'],
                                'number' => $transactionDetails['data']['metadata']['number'],
                            ];

                            $service_id = $airtime->service_id;
                            $service_type = $airtime->service_type;

                            $airtimedata = $this->dataArtime("phoneNumber", $transactionDetails['data']['metadata']['number'], $transactionDetails['data']['metadata']['network'], $transactionData['amount'], $service_id, $service_type);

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
        $whatsAppService = app(WhatsAppService::class);

        // Log::info($input);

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
                    $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.transfer', compact('mailData'))->render());
                }
            } elseif ($payload->channel === 'bank_transfer') {
                $existingTransaction = Transaction::where('reference', $payload->reference)->first();

                $transactionData = [
                    'order_id' => $event->data->metadata->order_id,
                    'email' => $event->data->customer->email,
                    'status' => $event->data->status,
                    'amount' => $event->data->amount / 100,
                    'type' => 'Bank Transfer',
                    'reference' => $event->data->reference,
                    'customer' => $event->data->customer->customer_code,
                    'paid_at' => $event->data->paid_at,
                ];

                if (!$existingTransaction) {
                    if ($event->data->metadata->channel === 'data') {
                        // Data channel logic
                        $dataprice = Dataprice::where('productCode', $event->data->metadata->network)->first();

                        // Proceed with data logic...
                        if ($dataprice) {
                            $mailData = [
                                'transact' => $event->data->metadata->order_id,
                                'network' => $dataprice->network,
                                'amount' => $event->data->amount / 100,
                                'datasize' => $dataprice->datasize,
                                'validity' => $dataprice->validity,
                                'number' => $event->data->metadata->number,
                            ];

                            $service_id = $dataprice->service_id;
                            $requestType = $dataprice->requestType;
                            $originalAmount = $dataprice->originalPrice;

                            $data = $this->dataArtime("beneficiary", $event->data->metadata->number, $event->data->metadata->network, $originalAmount, $service_id, $requestType);

                            if ($data['message'] == 'success' && $data['details']['status']) {
                                $transactionData['status'] = 'Approved';
                            } elseif ($data['message'] == 'success' && !$data['details']['status']) {
                                $transactionData['status'] = 'Processing';
                            } else {
                                $transactionData['status'] = 'failure';
                            }

                            Transaction::create($transactionData);

                            if ($transactionData['status'] == 'Approved' || $transactionData['status'] == 'Processing') {
                                Mail::to($event->data->customer->email)->send(new Mailer($mailData, 'template.data', $mailData['network'] . ' Data Top Up Successful'));
                                if ($transactionData['status'] == 'Approved') {
                                    return view('settle.payment-success', compact('transactionData'));
                                } else {
                                    return view('settle.payment-pending', compact('transactionData'));
                                }
                            } else {
                                return view('settle.payment-failure', compact('transactionData'));
                            }
                        }
                    } elseif ($event->data->metadata->channel === 'airtime') {
                        // Airtime channel logic
                        $airtime = Airtimeprice::where('service_id', $event->data->metadata->network)->first();

                        // Proceed with airtime logic...
                        if ($airtime) {
                            $mailData = [
                                'transact' => $event->data->metadata->order_id,
                                'network' => $airtime->network,
                                'amount' => $event->data->amount / 100,
                                'number' => $event->data->metadata->number,
                            ];

                            $service_id = $airtime->service_id;
                            $service_type = $airtime->service_type;

                            $airtimedata = $this->dataArtime("phoneNumber", $event->data->metadata->number, $event->data->metadata->network, $event->data->amount / 100, $service_id, $service_type);

                            if ($airtimedata['message'] == 'success' && $airtimedata['details']['status']) {
                                $transactionData['status'] = 'Approved';
                            } elseif ($airtimedata['message'] == 'success' && !$airtimedata['details']['status']) {
                                $transactionData['status'] = 'Processing';
                            } else {
                                $transactionData['status'] = 'failure';
                            }

                            Transaction::create($transactionData);

                            if ($transactionData['status'] == 'Approved' || $transactionData['status'] == 'Processing') {
                                Mail::to($event->data->customer->email)->send(new Mailer($mailData, 'template.airtime', $mailData['network'] . ' Airtime Top Up Successful'));
                                if ($transactionData['status'] == 'Approved') {
                                    return view('settle.payment-success', compact('transactionData'));
                                } else {
                                    return view('settle.payment-pending', compact('transactionData'));
                                }
                            } else {
                                return view('settle.payment-failure', compact('transactionData'));
                            }
                        }
                    } elseif ($event->data->metadata->channel === 'wallet' && $user) {
                        // Wallet channel logic
                        $mailData = [
                            'transact' => $event->data->metadata->order_id,
                            'amount' => $event->data->amount / 100, // Convert amount back to naira from kobo
                            'fname' => $user->fName,
                            'lname' => $user->lName,
                        ];

                        // Increment user's wallet balance
                        $wallet = Wallet::where('user_id', $user->id)->first();
                        $wallet->increment('current_balance', $event->data->amount / 100);

                        // Create a transaction record for wallet top-up
                        $transactionData['type'] = 'Wallet Top Up';
                        $transactionData['user_id'] = $user->id;
                        Transaction::create($transactionData);

                        // Send email notification
                        Mail::to($user->email)->send(new Mailer($mailData, 'template.wallet', 'Wallet Top Up Successful'));

                        return view('settle.payment-success', compact('transactionData'));
                    }
                }
            } elseif ($payload->channel === 'ussd') {
                $existingTransaction = Transaction::where('reference', $payload->reference)->first();

                $transactionData = [
                    'order_id' => $event->data->metadata->order_id,
                    'email' => $event->data->customer->email,
                    'status' => $event->data->status,
                    'amount' => $event->data->amount / 100,
                    'type' => 'Bank Transfer',
                    'reference' => $event->data->reference,
                    'customer' => $event->data->customer->customer_code,
                    'paid_at' => $event->data->paid_at,
                ];

                if (!$existingTransaction) {
                    if ($event->data->metadata->channel === 'data') {
                        $dataprice = Dataprice::where('productCode', $event->data->metadata->network)->first();

                        $mailData = [
                            'transact' => $event->data->metadata->order_id,
                            'network' => $dataprice->network,
                            'amount' => $event->data->amount / 100,
                            'datasize' => $dataprice->datasize,
                            'validity' => $dataprice->validity,
                            'number' => $event->data->metadata->number,
                        ];

                        $service_id = $dataprice->service_id;
                        $requestType = $dataprice->requestType;
                        $originalAmount = $dataprice->originalPrice;

                        $data = $this->dataArtime("beneficiary", $event->data->metadata->number, $event->data->metadata->network, $originalAmount, $service_id, $requestType);

                        if ($data['message'] == 'success' && $data['details']['status']) {
                            $transactionData['status'] = 'Approved';
                        } elseif ($data['message'] == 'success' && !$data['details']['status']) {
                            $transactionData['status'] = 'Processing';
                        } else {
                            $transactionData['status'] = 'failure';
                        }

                        Transaction::create($transactionData);

                        if ($transactionData['status'] == 'Approved' || $transactionData['status'] == 'Processing') {
                            Mail::to($event->data->customer->email)->send(new Mailer($mailData, 'template.data', $mailData['network'] . ' Data Top Up Successful'));
                            if ($transactionData['status'] == 'Approved') {
                                return view('settle.payment-success', compact('transactionDetails'));
                            } else {
                                return view('settle.payment-pending', compact('transactionDetails'));
                            }
                        } else {
                            return view('settle.payment-failure', compact('transactionDetails'));
                        }
                    } elseif ($event->data->metadata->channel === 'airtime') {
                        $airtime = Airtimeprice::where('service_id', $event->data->metadata->network)->first();

                        $mailData = [
                            'transact' => $event->data->metadata->order_id,
                            'network' => $airtime->network,
                            'amount' => $event->data->amount / 100,
                            'number' => $event->data->metadata->number,
                        ];

                        $service_id = $airtime->service_id;
                        $service_type = $airtime->service_type;

                        $airtimedata = $this->dataArtime("phoneNumber", $event->data->metadata->number, $event->data->metadata->network, $event->data->amount / 100, $service_id, $service_type);

                        if ($airtimedata['message'] == 'success' && $airtimedata['details']['status']) {
                            $transactionData['status'] = 'Approved';
                        } elseif ($airtimedata['message'] == 'success' && !$airtimedata['details']['status']) {
                            $transactionData['status'] = 'Processing';
                        } else {
                            $transactionData['status'] = 'failure';
                        }

                        Transaction::create($transactionData);

                        if ($transactionData['status'] == 'Approved' || $transactionData['status'] == 'Processing') {
                            Mail::to($event->data->customer->email)->send(new Mailer($mailData, 'template.airtime', $mailData['network'] . ' Airtime Top Up Successful'));
                            if ($transactionData['status'] == 'Approved') {
                                return view('settle.payment-success', compact('transactionDetails'));
                            } else {
                                return view('settle.payment-pending', compact('transactionDetails'));
                            }
                        } else {
                            return view('settle.payment-failure', compact('transactionDetails'));
                        }
                    } elseif ($event->data->metadata->channel === 'wallet' && $user) {
                        // Wallet channel logic
                        $mailData = [
                            'transact' => $event->data->metadata->order_id,
                            'amount' => $event->data->amount / 100, // Convert amount back to naira from kobo
                            'fname' => $user->fName,
                            'lname' => $user->lName,
                        ];

                        // Increment user's wallet balance
                        $wallet = Wallet::where('user_id', $user->id)->first();
                        $wallet->increment('current_balance', $event->data->amount / 100);

                        // Create a transaction record for wallet top-up
                        $transactionData['type'] = 'Wallet Top Up';
                        $transactionData['user_id'] = $user->id;
                        Transaction::create($transactionData);

                        // Send email notification
                        Mail::to($user->email)->send(new Mailer($mailData, 'template.wallet', 'Wallet Top Up Successful'));

                        return view('settle.payment-success', compact('transactionData'));
                    }
                }
            }
        }

        // HTTP response code
        http_response_code(200);

        return response()->json(['message' => 'Webhook received'], 200);
    }

    public function whatsAppHandle(Request $request)
    {
        // Validate incoming request
        $request->validate([
            'from' => 'required|string', // Assuming 'from' is required
            'message' => 'required|string' // Assuming 'message' is required
        ]);

        $whatsAppService = app(WhatsAppService::class);
        $data = $request->json()->all();
        $number = $data['from'];

        // Find user based on WhatsApp number
        $whatsappuser = User::where('whatsappNumber', $number)->first();
        $whatsappapi = WhatsappApi::where('whatsappNumber', $number)->first();
        // $transactions = Transaction::where('email', $whatsappuser->email)->get();

        if (isset($data['message'])) {
            $message = $data['message'];
            $messageLength = strlen($message);

            if (strtolower($message) === 'hello') {
                if ($whatsappuser) {
                    WhatsappApi::updateOrCreate([
                        'whatsappNumber' => $number,
                        'initial_greeting' => $message,
                    ]);
                    $responseMessage = view('template.whatsapp.first', [
                        'firstName' => ucfirst($whatsappuser->fName),
                        'lastName' => ucfirst($whatsappuser->lName),
                        'referral' => env('APP_URL') . '/auth/signup/' . $whatsappuser->referral
                    ])->render();
                    $whatsAppService->whatsApp($number, $responseMessage);
                } else {
                    $whatsAppService->whatsApp($number, view('template.whatsapp.nonuser')->render());
                }
            } elseif ($message === '1' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello') {
                $wallet = Wallet::where('user_id', $whatsappuser->id)->first();
                if ($wallet) {
                    if ($wallet->current_balance < 100) {
                        $walletBalance = $wallet->current_balance;
                        $whatsAppService->whatsApp($number, view('template.whatsapp.lowbalance', compact('walletBalance'))->render());

                        // End user session
                        WhatsappApi::where('whatsappNumber', $number)->delete();
                    } else {
                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            ['type' => 'airtime', 'response' => $message]
                        );
                        $whatsAppService->whatsApp($number, view('template.whatsapp.airtime')->render());
                    }
                } else {
                    $whatsAppService->whatsApp($number, "No wallet attached to this number");
                }
            } elseif ($message === '7' && $whatsappapi && $whatsappapi->type === 'airtime' && $whatsappapi->response === '1') {
                $wallet = Wallet::where('user_id', $whatsappuser->id)->first();
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['responseChoice' => 'self', 'choice' => $message]
                );

                $responseMessage = view('template.whatsapp.selfairtime', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                    'walletBalance' => $wallet->current_balance,
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif (is_numeric($message) && ($messageLength >= 3 && $messageLength <= 5) && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello' && $whatsappapi->type === 'airtime' && $whatsappapi->response === '1' && $whatsappapi->responseChoice === 'self' && $whatsappapi->choice === '7') {
                $amount = (float)$message;
                if ($amount >= 100 && $amount <= 10000) {
                    WhatsappApi::updateOrCreate(
                        ['whatsappNumber' => $number],
                        ['amount' => $amount]
                    );

                    $responseMessage = view('template.whatsapp.selfairtimeamount', [
                        'firstName' => ucfirst($whatsappuser->fName),
                        'lastName' => ucfirst($whatsappuser->lName),
                        'amount' => $amount,
                    ])->render();
                    $whatsAppService->whatsApp($number, $responseMessage);
                } else {
                    // Send error message for amount out of range
                    $whatsAppService->whatsApp($number, 'The amount must be between 100 and 10000.');
                }
            } elseif (in_array($message, ['9', '10', '11', '12']) && $whatsappapi && $whatsappapi->amount && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'airtime') {

                if ($message == '9') {
                    $networkName = 'MTN';
                } elseif ($message == '10') {
                    $networkName = 'Airtel';
                } elseif ($message == '11') {
                    $networkName = 'Glo';
                } elseif ($message == '12') {
                    $networkName = '9 Mobile';
                }

                // Fetch data based on the selected network
                $networkData = Airtimeprice::where('network', $networkName)->first();

                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    [
                        'network' => $networkName,
                        'service_id' => $networkData->service_id,
                        'requestType' => $networkData->service_type
                    ]
                );
                $responseMessage = view('template.whatsapp.selfconfirm', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                    'network' => $networkName,
                    'amount' => $whatsappapi->amount,
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif ($message == '8' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello') {
                // $whatsAppService->whatsApp($number, 'working on the third part')->render();
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['type' => 'airtime', 'response' => $message]
                );
                $responseMessage = view('template.whatsapp.thirdairtime', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif (is_numeric($message) && strlen($message) === 11 && $whatsappapi && $whatsappapi->type === 'airtime' && $whatsappapi->response === '8') {
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['responseChoice' => 'third', 'thirdnumber' => $message,]
                );

                $responseMessage = view('template.whatsapp.thirdairtimenetwork', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif (in_array($message, ['13', '14', '15', '16']) && $whatsappapi && $whatsappapi->thirdnumber && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'airtime' && $whatsappapi->responseChoice === 'third') {
                if ($message == '13') {
                    $networkName = 'MTN';
                } elseif ($message == '14') {
                    $networkName = 'Airtel';
                } elseif ($message == '15') {
                    $networkName = 'Glo';
                } elseif ($message == '16') {
                    $networkName = '9 Mobile';
                }

                // Fetch data based on the selected network
                $networkData = Airtimeprice::where('network', $networkName)->first();

                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    [
                        'network' => $networkName,
                        'service_id' => $networkData->service_id,
                        'requestType' => $networkData->service_type
                    ]
                );

                $responseMessage = view('template.whatsapp.thirdairtimeamount', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif (is_numeric($message) && ($messageLength >= 3 && $messageLength <= 5) && $whatsappapi && $whatsappapi->network && $whatsappapi->thirdnumber && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'airtime' && $whatsappapi->responseChoice === 'third') {
                $amount = (float)$message;
                // $whatsAppService->whatsApp($number, $amount);
                if ($amount >= 100 && $amount <= 10000) {
                    WhatsappApi::updateOrCreate(
                        ['whatsappNumber' => $number],
                        ['amount' => $amount]
                    );

                    $responseMessage = view('template.whatsapp.thirdconfirm', [
                        'firstName' => ucfirst($whatsappuser->fName),
                        'lastName' => ucfirst($whatsappuser->lName),
                        'amount' => $amount,
                        'selectedNetwork' => $whatsappapi->network,
                    ])->render();
                    $whatsAppService->whatsApp($number, $responseMessage);
                } else {
                    // Send error message for amount out of range
                    $whatsAppService->whatsApp($number, 'The amount must be between 100 and 10000.');
                }
            } elseif (strtolower($message) === 'confirm' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->network && ($whatsappapi->productCode || $whatsappapi->amount)) {

                if ($whatsappapi->type == 'airtime') {
                    $networkData = Airtimeprice::where('network', $whatsappapi->network)->first();
                    $wallet = Wallet::where('user_id', $whatsappuser->id)->first();
                    $service_id = $networkData->service_id;
                    $serviceType = $networkData->service_type;
                    $network = $whatsappapi->network;
                    $price = $whatsappapi->amount;

                    // Determine the recipient number based on the response choice
                    if ($whatsappapi->responseChoice == 'self') {
                        $recipientNumber = $whatsappuser->number;
                    } elseif ($whatsappapi->responseChoice == 'third') {
                        $recipientNumber = $whatsappapi->thirdnumber;
                    }

                    if (!$networkData || !$wallet) {
                        return; // Handle missing data or wallet
                    }

                    if ($wallet->current_balance < $price) {
                        // End user session
                        WhatsappApi::where('whatsappNumber', $number)->delete();
                        $whatsAppService->whatsApp($number, "Insufficient funds. Your wallet balance is not enough to complete the transaction.");
                    } else {
                        if ($whatsappuser->role = 007) {
                            $wallet->decrement('current_balance', $price * 0.985);
                        } else {
                            $wallet->decrement('current_balance', $price);
                        }
                        $airtimedata = $this->dataArtime("phoneNumber", $recipientNumber, $network, $price, $service_id, $serviceType);
                        $transcriptId = Str::random(10);
                        $transactionType = $network . ' Airtime Top Up';

                        if (isset($airtimedata['message']) && $airtimedata['message'] == 'success' && isset($airtimedata['details']['status']) && $airtimedata['details']['status']) {
                            $amountToStore = $whatsappuser->role == 007 ? $price * 0.985 : $price;
                            Transaction::create([
                                'order_id' => $transcriptId,
                                'user_id' => $whatsappuser->id,
                                'email' => $whatsappuser->email,
                                'status' => $airtimedata['details']['status'],
                                'amount' => $amountToStore,
                                'type' => $transactionType,
                                'reference' => $airtimedata['details']['trans_id'],
                                'customer' => $recipientNumber,
                                'paid_at' => now(),
                            ]);

                            $mailData = [
                                'transact' => $transcriptId,
                                'network' => $network,
                                'number' => $recipientNumber,
                                'amount' => $price,
                            ];

                            // End user session
                            WhatsappApi::where('whatsappNumber', $number)->delete();

                            // Send Mail to user
                            Mail::to($whatsappuser->email)->send(new Mailer($mailData, 'template.airtime', $transactionType . ' Successful'));

                            // Check if the number starts with "0" and its length is 11
                            if (substr($recipientNumber, 0, 1) === "0" && strlen($recipientNumber) === 11) {
                                // Replace the "0" with "234" to get the international format
                                $internationalNumber = "234" . substr($recipientNumber, 1);
                            } else {
                                // If the number is not in the expected format, use the original number
                                $internationalNumber = $recipientNumber;
                            }

                            // Send WhatsApp message
                            if ($whatsappapi->responseChoice == 'third') {
                                $numbers = [$number, $internationalNumber];
                                $whatsAppService->whatsApp($numbers, view('template.whatsapp.airtimetopup', compact('mailData'))->render());
                            } else {
                                $whatsAppService->whatsApp($number, view('template.whatsapp.airtimetopup', compact('mailData'))->render());
                            }
                        } elseif (isset($airtimedata['message']) && $airtimedata['message'] == 'failure' && isset($airtimedata['details']['status']) && $airtimedata['details']['status']) {
                            // Wallet balance added on a failure
                            $wallet->increment('current_balance', $price);


                            Transaction::create([
                                'order_id' => $transcriptId,
                                'user_id' => $whatsappuser->id,
                                'email' => $whatsappuser->email,
                                'status' => $airtimedata['details']['status'],
                                'amount' => $price,
                                'type' => $transactionType,
                                'reference' => $airtimedata['details']['trans_id'],
                                'customer' => $recipientNumber,
                                'paid_at' => now(),
                            ]);

                            $mailData = [
                                'transact' => $transcriptId,
                                'network' => $network,
                                'number' => $recipientNumber,
                                'amount' => $price,
                            ];

                            // End user session
                            WhatsappApi::where('whatsappNumber', $number)->delete();

                            // Send Mail to user
                            Mail::to($whatsappuser->email)->send(new Mailer($mailData, 'template.fail', $transactionType . ' Failed'));

                            // Check if the number starts with "0" and its length is 11
                            if (substr($recipientNumber, 0, 1) === "0" && strlen($recipientNumber) === 11) {
                                // Replace the "0" with "234" to get the international format
                                $internationalNumber = "234" . substr($recipientNumber, 1);
                            } else {
                                // If the number is not in the expected format, use the original number
                                $internationalNumber = $recipientNumber;
                            }

                            // Send WhatsApp message
                            if ($whatsappapi->responseChoice == 'third') {
                                $numbers = [$number, $internationalNumber];
                                $whatsAppService->whatsApp($numbers, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                            } else {
                                $whatsAppService->whatsApp($number, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                            }
                        }
                    }
                } elseif ($whatsappapi->type == 'data') {
                    $networkData = Dataprice::where('productCode', $whatsappapi->productCode)->first();
                    $wallet = Wallet::where('user_id', $whatsappuser->id)->first();
                    $originalAmount = $networkData->originalPrice;
                    if ($whatsappuser->role == 007) {
                        $price = $networkData->agentPrice;
                    } else {
                        $price = $networkData->price;
                    }
                    $service_id = $networkData->service_id;
                    $requestType = $networkData->requestType;
                    $network = $whatsappapi->network;

                    // Define recipient number based on response choice
                    if ($whatsappapi->responseChoice == 'self') {
                        $recipientNumber = $whatsappuser->number;
                    } elseif ($whatsappapi->responseChoice == 'third') {
                        $recipientNumber = $whatsappapi->thirdnumber;
                    }

                    // Check wallet balance
                    if ($wallet->current_balance < $price) {
                        // End user session
                        WhatsappApi::where('whatsappNumber', $number)->delete();
                        // If wallet balance is less than the transaction amount, show an error message
                        $whatsAppService->whatsApp($number, "Insufficient funds. Your wallet balance is not enough to complete the transaction.");
                    } else {
                        $wallet->decrement('current_balance', $price);
                        $data = $this->dataArtime("beneficiary", $recipientNumber, $whatsappapi->productCode, $originalAmount, $service_id, $requestType);
                        $transcriptId = Str::random(10);
                        $transactionType = $network . ' Data Top Up';

                        if (isset($data['message']) && $data['message'] == 'success' && isset($data['details']['status']) && $data['details']['status']) {
                            Transaction::create([
                                'order_id' => $transcriptId,
                                'user_id' => $whatsappuser->id,
                                'email' => $whatsappuser->email,
                                'status' => $data['details']['status'] ?? null,
                                'amount' => $price,
                                'type' => $transactionType,
                                'reference' => $data['details']['trans_id'],
                                'customer' => $recipientNumber,
                                'paid_at' => now(),
                            ]);

                            if ($whatsappapi->responseChoice == 'third' && $whatsappuser->role == 007) {
                                $mailData = [
                                    'transact' => $transcriptId,
                                    'network' => $network,
                                    'datasize' => $networkData->datasize,
                                    'validity' => $networkData->validity,
                                    'number' => $recipientNumber,
                                    'amount' => $networkData->price,
                                ];
                            } else {
                                $mailData = [
                                    'transact' => $transcriptId,
                                    'network' => $network,
                                    'datasize' => $networkData->datasize,
                                    'validity' => $networkData->validity,
                                    'number' => $recipientNumber,
                                    'amount' => $price,
                                ];
                            }

                            //End user session
                            WhatsappApi::where('whatsappNumber', $number)->delete();

                            // Send Mail to user
                            Mail::to($whatsappuser->email)->send(new Mailer($mailData, 'template.data', $transactionType . ' Successful'));

                            // Check if the number starts with "0" and its length is 11
                            if (substr($recipientNumber, 0, 1) === "0" && strlen($recipientNumber) === 11) {
                                // Replace the "0" with "234" to get the international format
                                $internationalNumber = "234" . substr($recipientNumber, 1);
                            } else {
                                // If the number is not in the expected format, use the original number
                                $internationalNumber = $recipientNumber;
                            }

                            // Send WhatsApp message
                            if ($whatsappapi->responseChoice == 'third') {
                                $numbers = [$number, $internationalNumber];
                                $whatsAppService->whatsApp($numbers, view('template.whatsapp.datatopup', compact('mailData'))->render());
                            } else {
                                $whatsAppService->whatsApp($number, view('template.whatsapp.datatopup', compact('mailData'))->render());
                            }
                        } elseif (isset($data['message']) && $data['message'] == 'failure' && isset($data['details']['status']) && $data['details']['status']) {
                            // Wallet balance added on a failure
                            $wallet->increment('current_balance', $price);


                            Transaction::create([
                                'order_id' => $transcriptId,
                                'user_id' => $whatsappuser->id,
                                'email' => $whatsappuser->email,
                                'status' => $data['details']['status'],
                                'amount' => $price,
                                'type' => $transactionType,
                                'reference' => $data['details']['trans_id'],
                                'customer' => $recipientNumber,
                                'paid_at' => now(),
                            ]);

                            $mailData = [
                                'transact' => $transcriptId,
                                'network' => $network,
                                'number' => $recipientNumber,
                                'amount' => $price,
                            ];

                            // End user session
                            WhatsappApi::where('whatsappNumber', $number)->delete();

                            // Send Mail to user
                            Mail::to($whatsappuser->email)->send(new Mailer($mailData, 'template.fail', $transactionType . ' Failed'));

                            // Check if the number starts with "0" and its length is 11
                            if (substr($recipientNumber, 0, 1) === "0" && strlen($recipientNumber) === 11) {
                                // Replace the "0" with "234" to get the international format
                                $internationalNumber = "234" . substr($recipientNumber, 1);
                            } else {
                                // If the number is not in the expected format, use the original number
                                $internationalNumber = $recipientNumber;
                            }

                            // Send WhatsApp message
                            if ($whatsappapi->responseChoice == 'third') {
                                $numbers = [$number, $internationalNumber];
                                $whatsAppService->whatsApp($numbers, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                            } else {
                                $whatsAppService->whatsApp($number, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                            }
                        } else {
                            // Wallet Increase
                            $wallet->increment('current_balance', $price);
                            // End user session
                            WhatsappApi::where('whatsappNumber', $number)->delete();

                            $whatsAppService->whatsApp($number, view('template.whatsapp.servicesdown')->render());
                        }
                    }
                }
            } elseif ($message === '2' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello') {
                $wallet = Wallet::where('user_id', $whatsappuser->id)->first();
                if ($wallet) {
                    if ($wallet->current_balance < 100) {
                        $walletBalance = $wallet->current_balance;
                        $whatsAppService->whatsApp($number, view('template.whatsapp.lowbalance', compact('walletBalance'))->render());

                        // End user session
                        WhatsappApi::where('whatsappNumber', $number)->delete();
                    } else {
                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            ['type' => 'data', 'response' => $message]
                        );
                        $whatsAppService->whatsApp($number, view('template.whatsapp.data')->render());
                    }
                } else {
                    $whatsAppService->whatsApp($number, "No wallet attached to this number");
                }
            } elseif ($message == '17' && $whatsappapi && $whatsappapi->type === 'data' && $whatsappapi->response === '2') {
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['responseChoice' => 'self', 'choice' => $message]
                );

                $responseMessage = view('template.whatsapp.selfdata', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif (in_array($message, ['19', '20', '21', '22']) && $whatsappapi && $whatsappapi->choice && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'data' && $whatsappapi->responseChoice === 'self') {
                // Fetch all data associated with the MTN network
                // Check if the user chose MTN network (option 19)
                if ($message == '19') {
                    $networkName = 'MTN';
                } elseif ($message == '20') { // Check if the user chose Airtel network (option 20)
                    $networkName = 'Airtel';
                } elseif ($message == '21') { // Check if the user chose Glo network (option 21)
                    $networkName = 'Glo';
                } elseif ($message == '22') { // Check if the user chose 9mobile network (option 22)
                    $networkName = '9 Mobile';
                }

                // Fetch data based on the selected network
                $networkData = Dataprice::where('network', $networkName)->get();
                $wallet = Wallet::where('user_id', $whatsappuser->id)->first();

                // Check if data was found for the selected network
                if ($networkData->isNotEmpty()) {
                    // Initialize an empty string to hold the concatenated data
                    $message = '';

                    // Iterate over each record and concatenate the data
                    foreach ($networkData as $key => $data) {
                        // Access and use the data
                        $datasize = $data->datasize;
                        $validity = $data->validity;
                        if ($whatsappuser->role = 007) {
                            $price = $data->agentPrice;
                        } else {
                            $price = $data->price;
                        }
                        $network = $data->network;
                        $walletBalance = $wallet->current_balance;
                        $service_id = $data->service_id;
                        $requestType = $data->requestType;

                        // Concatenate the data with a label number
                        $message .= ($key + 23) . ". *$datasize - $validity NGN $price*\n";
                    }
                    WhatsappApi::updateOrCreate(
                        ['whatsappNumber' => $number],
                        [
                            'network' => $network,
                            'service_id' => $service_id,
                            'requestType' => $requestType
                        ]
                    );

                    // Send the concatenated message to the WhatsApp service
                    $whatsAppService->whatsApp($number, view('template.whatsapp.selfdatanetwork', compact('message', 'network', 'walletBalance'))->render());
                }
            } elseif (in_array($message, ['23', '24', '25', '26', '27', '28', '29', '30', '31', '32']) && $whatsappapi && $whatsappapi->choice && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'data' && $whatsappapi->responseChoice === 'self') {
                if ($whatsappapi->network === 'MTN') {
                    if ($message >= 23 && $message <= 27) {
                        // Calculate the index of the network data array
                        $option = $message - 23; // Adjust the index to start from 0

                        // Fetch data for MTN network for the specific option
                        $selectedData = Dataprice::where('network', 'MTN')->skip($option)->firstOrFail();

                        // Extract the necessary information
                        $product = $selectedData->productCode;
                        if ($whatsappuser->role = 007) {
                            $prices = $selectedData->agentPrice;
                        } else {
                            $prices = $selectedData->price;
                        }
                        $datasize = $selectedData->datasize;
                        $validity = $selectedData->validity;
                        $network = $selectedData->network;

                        $responseMessage = view('template.whatsapp.selfdataconfirm', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'amount' => $prices,
                            'datasize' => $datasize,
                            'validity' => $validity,
                            'network' => $network

                        ])->render();

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'productCode' => $product
                            ]
                        );

                        // Send the message with the extracted data
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        // Handle the case if the message is not within the range of options
                        $whatsAppService->whatsApp($number, "Invalid option selected");
                        return;
                    }
                } elseif ($whatsappapi->network === 'Airtel') {
                    if ($message >= 23 && $message <= 28) {
                        // Calculate the index of the network data array
                        $option = $message - 23; // Adjust the index to start from 0

                        // Fetch data for MTN network for the specific option
                        $selectedData = Dataprice::where('network', 'Airtel')->skip($option)->firstOrFail();

                        // Extract the necessary information
                        $product = $selectedData->productCode;
                        if ($whatsappuser->role = 007) {
                            $prices = $selectedData->agentPrice;
                        } else {
                            $prices = $selectedData->price;
                        }
                        $datasize = $selectedData->datasize;
                        $validity = $selectedData->validity;
                        $network = $selectedData->network;

                        $responseMessage = view('template.whatsapp.selfdataconfirm', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'amount' => $prices,
                            'datasize' => $datasize,
                            'validity' => $validity,
                            'network' => $network

                        ])->render();

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'productCode' => $product
                            ]
                        );

                        // Send the message with the extracted data
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        // Handle the case if the message is not within the range of options
                        $whatsAppService->whatsApp($number, "Invalid option selected");
                        return;
                    }
                } elseif ($whatsappapi->network === 'GLO') {
                    if ($message >= 23 && $message <= 27) {
                        // Calculate the index of the network data array
                        $option = $message - 23; // Adjust the index to start from 0

                        // Fetch data for MTN network for the specific option
                        $selectedData = Dataprice::where('network', 'GLO')->skip($option)->firstOrFail();

                        // Extract the necessary information
                        $product = $selectedData->productCode;
                        if ($whatsappuser->role = 007) {
                            $prices = $selectedData->agentPrice;
                        } else {
                            $prices = $selectedData->price;
                        }
                        $datasize = $selectedData->datasize;
                        $validity = $selectedData->validity;
                        $network = $selectedData->network;

                        $responseMessage = view('template.whatsapp.selfdataconfirm', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'amount' => $prices,
                            'datasize' => $datasize,
                            'validity' => $validity,
                            'network' => $network

                        ])->render();

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'productCode' => $product
                            ]
                        );

                        // Send the message with the extracted data
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        // Handle the case if the message is not within the range of options
                        $whatsAppService->whatsApp($number, "Invalid option selected");
                        return;
                    }
                } elseif ($whatsappapi->network === '9 Mobile') { // Corrected network name
                    if ($message >= 23 && $message <= 31) {
                        // Calculate the index of the network data array
                        $option = $message - 23; // Adjust the index to start from 0

                        // Fetch data for MTN network for the specific option
                        $selectedData = Dataprice::where('network', '9 Mobile')->skip($option)->firstOrFail();

                        // Extract the necessary information
                        $product = $selectedData->productCode;
                        if ($whatsappuser->role = 007) {
                            $prices = $selectedData->agentPrice;
                        } else {
                            $prices = $selectedData->price;
                        }
                        $datasize = $selectedData->datasize;
                        $validity = $selectedData->validity;
                        $network = $selectedData->network;

                        $responseMessage = view('template.whatsapp.selfdataconfirm', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'amount' => $prices,
                            'datasize' => $datasize,
                            'validity' => $validity,
                            'network' => $network

                        ])->render();

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'productCode' => $product
                            ]
                        );

                        // Send the message with the extracted data
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        // Handle the case if the message is not within the range of options
                        $whatsAppService->whatsApp($number, "Invalid option selected");
                        return;
                    }
                }
            } elseif ($message == '18' && $whatsappapi && $whatsappapi->type === 'data' && $whatsappapi->response === '2') {
                // $whatsAppService->whatsApp($number, 'working for the third data');
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    [
                        'responseChoice' => 'third', 'choice' => $message
                    ]
                );
                $responseMessage = view('template.whatsapp.thirddata', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif (is_numeric($message) && strlen($message) === 11 && $whatsappapi && $whatsappapi->type === 'data' && $whatsappapi->response === '2') {
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    [
                        'thirdnumber' => $message
                    ]
                );
                $responseMessage = view('template.whatsapp.thirddatanetwork', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif (in_array($message, ['33', '34', '35', '36']) && $whatsappapi && $whatsappapi->choice && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'data' && $whatsappapi->responseChoice === 'third') {
                // $whatsAppService->whatsApp($number, $message);
                if ($message == '33') {
                    $networkName = 'MTN';
                } elseif ($message == '34') { // Check if the user chose Airtel network (option 20)
                    $networkName = 'Airtel';
                } elseif ($message == '35') { // Check if the user chose Glo network (option 21)
                    $networkName = 'Glo';
                } elseif ($message == '36') { // Check if the user chose 9mobile network (option 22)
                    $networkName = '9 Mobile';
                }

                // Fetch data based on the selected network
                $networkData = Dataprice::where('network', $networkName)->get();
                $wallet = Wallet::where('user_id', $whatsappuser->id)->first();

                // Check if data was found for the selected network
                if ($networkData->isNotEmpty()) {
                    // Initialize an empty string to hold the concatenated data
                    $message = '';

                    // Iterate over each record and concatenate the data
                    foreach ($networkData as $key => $data) {
                        // Access and use the data
                        $datasize = $data->datasize;
                        $validity = $data->validity;
                        if ($whatsappuser->role == 007) {
                            $price = $data->agentPrice;
                        } else {
                            $price = $data->price;
                        }
                        $network = $data->network;
                        $walletBalance = $wallet->current_balance;
                        $service_id = $data->service_id;
                        $requestType = $data->requestType;

                        // Concatenate the data with a label number
                        $message .= ($key + 37) . ". *$datasize - $validity NGN $price*\n";
                    }
                    WhatsappApi::updateOrCreate(
                        ['whatsappNumber' => $number],
                        [
                            'network' => $network,
                            'service_id' => $service_id,
                            'requestType' => $requestType
                        ]
                    );

                    // Send the concatenated message to the WhatsApp service
                    $whatsAppService->whatsApp($number, view('template.whatsapp.thirdselectnetwork', compact('message', 'network', 'walletBalance'))->render());
                }
            } elseif (in_array($message, ['37', '38', '39', '40', '41', '42', '43', '44', '45', '46']) && $whatsappapi && $whatsappapi->choice && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'data' && $whatsappapi->responseChoice === 'third') {
                if ($whatsappapi->network === 'MTN') {
                    if ($message >= 37 && $message <= 41) {
                        // Calculate the index of the network data array
                        $option = $message - 37; // Adjust the index to start from 0

                        // Fetch data for MTN network for the specific option
                        $selectedData = Dataprice::where('network', 'MTN')->skip($option)->firstOrFail();

                        // Extract the necessary information
                        $product = $selectedData->productCode;
                        if ($whatsappuser->role = 007) {
                            $prices = $selectedData->agentPrice;
                        } else {
                            $prices = $selectedData->price;
                        }
                        $datasize = $selectedData->datasize;
                        $validity = $selectedData->validity;
                        $network = $selectedData->network;

                        $responseMessage = view('template.whatsapp.thirddataconfirm', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'amount' => $prices,
                            'datasize' => $datasize,
                            'validity' => $validity,
                            'network' => $network

                        ])->render();

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'productCode' => $product
                            ]
                        );

                        // Send the message with the extracted data
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        // Handle the case if the message is not within the range of options
                        $whatsAppService->whatsApp($number, "Invalid option selected");
                        return;
                    }
                } elseif ($whatsappapi->network === 'Airtel') {
                    if ($message >= 37 && $message <= 42) {
                        // Calculate the index of the network data array
                        $option = $message - 37; // Adjust the index to start from 0

                        // Fetch data for MTN network for the specific option
                        $selectedData = Dataprice::where('network', 'Airtel')->skip($option)->firstOrFail();

                        // Extract the necessary information
                        $product = $selectedData->productCode;
                        if ($whatsappuser->role = 007) {
                            $prices = $selectedData->agentPrice;
                        } else {
                            $prices = $selectedData->price;
                        }
                        $datasize = $selectedData->datasize;
                        $validity = $selectedData->validity;
                        $network = $selectedData->network;

                        $responseMessage = view('template.whatsapp.thirddataconfirm', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'amount' => $prices,
                            'datasize' => $datasize,
                            'validity' => $validity,
                            'network' => $network

                        ])->render();

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'productCode' => $product
                            ]
                        );

                        // Send the message with the extracted data
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        // Handle the case if the message is not within the range of options
                        $whatsAppService->whatsApp($number, "Invalid option selected");
                        return;
                    }
                } elseif ($whatsappapi->network === 'GLO') {
                    if ($message >= 37 && $message <= 41) {
                        // Calculate the index of the network data array
                        $option = $message - 37; // Adjust the index to start from 0

                        // Fetch data for MTN network for the specific option
                        $selectedData = Dataprice::where('network', 'GLO')->skip($option)->firstOrFail();

                        // Extract the necessary information
                        $product = $selectedData->productCode;
                        if ($whatsappuser->role = 007) {
                            $prices = $selectedData->agentPrice;
                        } else {
                            $prices = $selectedData->price;
                        }
                        $datasize = $selectedData->datasize;
                        $validity = $selectedData->validity;
                        $network = $selectedData->network;

                        $responseMessage = view('template.whatsapp.thirddataconfirm', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'amount' => $prices,
                            'datasize' => $datasize,
                            'validity' => $validity,
                            'network' => $network

                        ])->render();

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'productCode' => $product
                            ]
                        );

                        // Send the message with the extracted data
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        // Handle the case if the message is not within the range of options
                        $whatsAppService->whatsApp($number, "Invalid option selected");
                        return;
                    }
                } elseif ($whatsappapi->network === '9 Mobile') { // Corrected network name
                    if ($message >= 37 && $message <= 45) {
                        // Calculate the index of the network data array
                        $option = $message - 37; // Adjust the index to start from 0

                        // Fetch data for MTN network for the specific option
                        $selectedData = Dataprice::where('network', '9 Mobile')->skip($option)->firstOrFail();

                        // Extract the necessary information
                        $product = $selectedData->productCode;
                        if ($whatsappuser->role = 007) {
                            $prices = $selectedData->agentPrice;
                        } else {
                            $prices = $selectedData->price;
                        }
                        $datasize = $selectedData->datasize;
                        $validity = $selectedData->validity;
                        $network = $selectedData->network;

                        $responseMessage = view('template.whatsapp.thirddataconfirm', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'amount' => $prices,
                            'datasize' => $datasize,
                            'validity' => $validity,
                            'network' => $network

                        ])->render();

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'productCode' => $product
                            ]
                        );

                        // Send the message with the extracted data
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        // Handle the case if the message is not within the range of options
                        $whatsAppService->whatsApp($number, "Invalid option selected");
                        return;
                    }
                }
            } elseif ($message === '3' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello') {
                // $whatsAppService->whatsApp($number, 'Wallet Top Up, is been work on');
                $wallet = Wallet::where('user_id', $whatsappuser->id)->first();
                $responseMessage = view('template.whatsapp.wallet', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                    'walletBalance' => $wallet->current_balance,
                ])->render();
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['type' => 'wallet', 'response' => $message]
                );
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif ($message === '46' && $whatsappapi && $whatsappapi->type === 'wallet' && $whatsappapi->response === '3') {
                $account = Account::where('user_id', $whatsappuser->id)->first();
                if ($account) {
                    $responseMessage = view('template.whatsapp.virtualaccount', [
                        'firstName' => ucfirst($whatsappuser->fName),
                        'lastName' => ucfirst($whatsappuser->lName),
                        'accountNumber' => $account->account_number,
                        'accountName' => $account->account_name,
                        'bankName' => $account->bank_name,
                    ])->render();
                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    $whatsAppService->whatsApp($number, $responseMessage);
                } else {
                    // Handle case where account is not found
                    // For example, send a message indicating the user doesn't have an account
                    $responseMessage = view('template.whatsapp.nonvirtualaccount', [
                        'firstName' => ucfirst($whatsappuser->fName),
                        'lastName' => ucfirst($whatsappuser->lName),
                    ])->render();
                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    $whatsAppService->whatsApp($number, $responseMessage);
                }
            } elseif ($message === '4' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello') {
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['type' => 'transaction', 'response' => $message]
                );
                $responseMessage = view('template.whatsapp.transact', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif (filter_var($message, FILTER_VALIDATE_EMAIL) || Str::length($message) === 10 && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'transaction' && $whatsappapi->response === '4') {
                $transactions = Transaction::where(function ($query) use ($message) {
                    $query->where('email', $message)
                        ->orWhere('order_id', $message);
                })->orderByDesc('created_at')->get();

                if ($transactions->isNotEmpty()) {
                    $whatsAppService->whatsApp($number, view('template.whatsapp.transactview', compact('transactions'))->render());
                } else {
                    $whatsAppService->whatsApp($number, 'No transaction found for this email or transaction ID. *00* or *0* to cancel');
                }
            } elseif (in_array($message, ['0', '00', 'cancel'])) {
                WhatsappApi::where('whatsappNumber', $number)->delete();
                $whatsAppService->whatsApp($number, "Thank you for using our service. Goodbye!");
            } else {
                // Send error message
                $whatsAppService->whatsApp($number, 'I\'m sorry, I didn\'t understand that. Do you want to transact? If yes, type "*Hello*"');
            }
        }

        // Return response
        return response()->json($data, 200);
    }

    public function AppHandle(Request $request)
    {
        $whatsAppService = app(WhatsAppService::class);

        $request->validate([
            'number' => 'required|numeric|digits:13',
        ], [
            'number.required' => 'WhatsApp enabled number is required',
            'number.numeric' => 'WhatsApp enabled number must be numeric',
            'number.digits' => 'WhatsApp enabled number must be 13 digits',
        ]);

        // Generate OTP
        $OTP = rand(123456, 999999);

        // Encrypt OTP and store it in the session
        session()->put('otp', $OTP);
        session()->put('otp_time', now()->addMinutes(15));
        session()->put('number', $request->number);

        // Prepare mail data
        $mailData = [
            'OTP' => $OTP, // Store encrypted OTP
            'fname' => ucfirst(Auth::user()->fName),
            'lname' => ucfirst(Auth::user()->lName),
        ];

        // Prepare message
        $message = "
Hi *{$mailData['fname']} {$mailData['lname']}*,

Welcome to *Tellar*! 🎉

Please use the following OTP (One-Time Password) sent to your WhatsApp to verify your number and unlock all the exciting features awaiting you:

*{$OTP}*

Stay online without overspending – Tellar's cheap data plans have got you covered! 📱💸
";

        // Send WhatsApp message with OTP
        $whatsAppService->whatsApp($request->number, $message);

        // Redirect with success message
        return redirect('account/whatsapp-otp')->with('success', 'OTP has been sent to your Whatsapp');
    }

    // public function getTatumWalletData($endpoint)
    // {
    //     $url = env('TATUM_URL') . $endpoint;

    //     try {
    //         $response = Http::withHeaders([
    //             'x-api-key' => env('TATUM_API_KEY'),
    //             'Accept' => 'application/json',
    //         ])->get($url);

    //         // Check if the response is successful
    //         if ($response->successful()) {
    //             return $response->json();
    //         } else {
    //             // Handle the error accordingly
    //             return 'HTTP Error: ' . $response->status() . ' - ' . $response->body();
    //         }
    //     } catch (\Exception $e) {
    //         // Handle exceptions
    //         return 'Exception: ' . $e->getMessage();
    //     }
    // }

    // public function BTCaddress()
    // {
    //     // Fetch Bitcoin wallet data
    //     $bitcoinWalletData = $this->getTatumWalletData("/bitcoin/wallet");
    //     // dd($bitcoinWalletData);
    //     // Fetch Ethereum wallet data
    //     $ethereumWalletData = $this->getTatumWalletData("/ethereum/wallet");

    //     // $tetherWalletData = $this->getTatumWalletData("/ethereum/wallet");
    //     $tetherWalletData = $this->getTatumWalletData("/tron/wallet");

    //     $binanceWalletData = $this->getTatumWalletData("/bnb/account");
    //     // $binanceWalletData = $this->getTatumWalletData("/bsc/wallet");

    //     Custodial::create([
    //         'btc_xpub' => $bitcoinWalletData['xpub'],
    //         'btc_mnemonic' => $bitcoinWalletData['mnemonic'],
    //         'eth_xpub' => $ethereumWalletData['xpub'],
    //         'eth_mnemonic' => $ethereumWalletData['mnemonic'],
    //         'usdt_xpub' => $tetherWalletData['xpub'],
    //         'usdt_mnemonic' => $tetherWalletData['mnemonic'],
    //         'bnb_address' => $binanceWalletData['address'],
    //         'bnb_privateKey' => $binanceWalletData['privateKey'],
    //     ]);

    //     // dd(['bitcoinWalletData' => $bitcoinWalletData, 'ethereumWalletData' => $ethereumWalletData, 'binanceWalletData' => $binanceWalletData]);
    //     dd(['bitcoinWalletData' => $bitcoinWalletData, 'ethereumWalletData' => $ethereumWalletData, 'tetherWalletData' => $tetherWalletData, 'binanceWalletData' => $binanceWalletData]);

    //     // Print both responses for debugging
    //     // dd(['bitcoinWalletData' => $bitcoinWalletData, 'ethereumWalletData' => $ethereumWalletData]);
    // }

    // public function BTCAccount($endpoint, $xpup, $currency)
    // public function BTCAccount($currency, $xpub, $user)
    // {
    //     $url = env('TATUM_URL') . '/ledger/account';

    //     $client = new Client();
    //     $response = $client->post($url, [
    //         'headers' => [
    //             'x-api-key' => env('TATUM_API_KEY'),
    //             'Content-Type' => 'application/json',
    //         ],
    //         'json' => [
    //             'currency' => $currency,
    //             'xpub' => $xpub,
    //             'customer' => [
    //                 'externalId' => $user,
    //                 'customerCountry' => 'NG',
    //                 'providerCountry' => 'NG'
    //             ],
    //             'accountingCurrency' => 'NGN',
    //             'type' => 'CASH'
    //         ]
    //     ]);

    //     return json_decode($response->getBody(), true);
    // }
    // public function BTCAdmin()
    // {
    //     $url = env('TATUM_URL') . '/ledger/account';

    //     $client = new Client();
    //     $response = $client->post($url, [
    //         'headers' => [
    //             'x-api-key' => env('TATUM_API_KEY'),
    //             'Content-Type' => 'application/json',
    //         ],
    //         'json' => [
    //             'currency' => 'BTC',
    //             'xpub' => 'tpubDE92TaCqKT65Z5Nr54hxu5EwJRYEFHntNSVmMu3zDiSFiJyvGDTztUBHZKKrPYkbauLayoUN8vECfbfkjrS2Axrahqr9doexQ1Zqn8DDa5d',
    //             'customer' => [
    //                 'externalId' => 'Administrator',
    //                 'customerCountry' => 'NG',
    //                 'providerCountry' => 'NG'
    //             ],
    //             'accountingCurrency' => 'NGN',
    //             'type' => 'CASH'
    //         ]
    //     ]);

    //     return json_decode($response->getBody(), true);
    // }

    // public function address()
    // {
    //     // Fetch the xpubs from the Custodial table
    //     $custodial = Custodial::first();

    //     // Extract xpubs for each currency
    //     // $btcXpub = $custodial->btc_xpub;
    //     // $ethXpub = $custodial->eth_xpub;
    //     // $usdtXpub = $custodial->usdt_xpub;
    //     // $bnbXpub = $custodial->bnb_address;
    //     $externalId = 'bright';

    //     // Call the BTCAccount method with the respective xpub and currency
    //     $BTC = $this->BTCAccount('BTC', $custodial->btc_xpub, $externalId);
    //     $ETH = $this->BTCAccount('ETH', $custodial->eth_xpub, $externalId);
    //     // $USDT = $this->BTCAccount('USDT', $custodial->usdt_xpub, $externalId);
    //     $BNB = $this->BTCAccount('BNB', $custodial->bnb_address, $externalId);


    //     // $BTC = $this->BTCAccount("/ledger/account", $btcXpub, "BTC");
    //     // $ETH = $this->BTCAccount("/ledger/account", $ethXpub, "ETH");
    //     // $USDT = $this->BTCAccount("/ledger/account", $usdtXpub, "USDT");
    //     // $BNB = $this->BTCAccount("/ledger/account", $bnbXpub, "BNB");

    //     // Dump the results
    //     // dd($BNB);
    //     // dd(['BTC' => $BTC, 'ETH' => $ETH, 'USDT' => $USDT, 'BNB' => $BNB]);
    //     dd(['BTC' => $BTC, 'ETH' => $ETH, 'BNB' => $BNB]);
    // }

    public function createWallet()
    // {
    //     $url = env('TATUM_URL') . "/bitcoin/wallet";

    //     $client = new Client();
    //     $response = $client->get($url, [
    //         'headers' => [
    //             'x-api-key' => env('TATUM_API_KEY'),
    //             'Content-Type' => 'application/json',
    //         ]
    //     ]);

    //     // dd($response->getBody());

    //     return json_decode($response->getBody(), true);
    // }

    // public function generateDepositAddress()
    // {
    //     $accountId = '6665495ca2f60ae74043028a';
    //     $url = env('TATUM_URL') . "/offchain/account/{$accountId}/address";

    //     $client = new Client();
    //     $response = $client->post($url, [
    //         'headers' => [
    //             'x-api-key' => env('TATUM_API_KEY'),
    //             'Content-Type' => 'application/json',
    //         ]
    //     ]);

    //     return json_decode($response->getBody(), true);
    // }



    // public function convertToNaira1()
    // {
    //     $amount = 0.0001951;
    //     $currency = 'BTC';
    //     $url = env('EXCHANGE_RATE_URL') . "/" . env('EXCHANGE_RATE_API_KEY') . "/latest/" . $currency;

    //     $client = new Client();
    //     $response = $client->get($url);

    //     $rates = json_decode($response->getBody(), true)['conversion_rates'];
    //     $nairaRate = $rates['NGN'];

    //     return $amount * $nairaRate;
    // }

    // public function convertToNaira()
    // {
    //     // Get the BTC amount from the request
    //     $btcAmount = 0.0001951;

    //     // API endpoint
    //     $url = "https://cdn.moneyconvert.net/api/latest.json";

    //     // Fetch the exchange rates from the API
    //     $response = Http::get($url);
    //     $data = $response->json();

    //     // Extract the necessary rates
    //     $usdToBtc = $data['rates']['USD']; // USD to BTC rate
    //     $usdToNgn = $data['rates']['NGN']; // USD to NGN rate

    //     // Calculate the cross rate BTC to NGN
    //     $btcToNgnRate = $usdToNgn / $usdToBtc;

    //     // Calculate the NGN value for the given BTC amount
    //     $ngnValue = $btcAmount * $btcToNgnRate;

    //     // Format the NGN value to be more readable
    //     $formattedNgnValue = number_format($ngnValue, 2);

    //     // Return the result to the view
    //     return response()->json([
    //         'btcToNgnRate' => number_format($btcToNgnRate, 2),
    //         'btcAmount' => $btcAmount,
    //         'ngnValue' => $formattedNgnValue,
    //     ]);
    // }

    // public function handleIncomingTransaction(Request $request)
    // {
    //     $currency = $request->input('currency');
    //     $amount = $request->input('amount');
    //     $accountId = $request->input('accountId');

    //     return response()->json([
    //         Log::info('Handle Incoming Transaction')
    //     ]);
    // }

    // public function handleIncomingTransaction(Request $request)
    // {
    //     // Log the entire request
    //     Log::info($request->all());

    //     // Process the request (add your logic here)

    //     return response()->json(['message' => 'Transaction handled successfully.'], 200);
    // }

    // public function createWebhook()
    // {
    //     $url = env('TATUM_URL') . '/subscription';

    //     $client = new Client();
    //     $response = $client->post($url, [
    //         'headers' => [
    //             'x-api-key' => env('TATUM_API_KEY'),
    //             'Content-Type' => 'application/json',
    //         ],
    //         'json' => [
    //             'type' => 'ACCOUNT_INCOMING_BLOCKCHAIN_TRANSACTION',
    //             'attr' => [
    //                 'id' => '6664e1415d17586b38ca9ca9',
    //                 'url' => env('WEBHOOK') . '/handle-transaction'
    //             ]
    //         ]
    //     ]);

    //     return json_decode($response->getBody(), true);
    // }

    // public function generatePrivateKey()
    // {
    //     $url = env('TATUM_URL') . '/bitcoin/wallet/priv';

    //     $client = new Client();
    //     $response = $client->post($url, [
    //         'headers' => [
    //             'x-api-key' => env('TATUM_API_KEY'),
    //             'Content-Type' => 'application/json',
    //         ],
    //         'json' => [
    //             'mnemonic' => 'used sketch liar music ankle hollow abandon butter neutral disease shoulder salute tide embark region arena inhale silly below pelican cushion immune hire example',
    //             'index' => 0,
    //             'testnet' => true
    //         ]
    //     ]);

    //     return json_decode($response->getBody(), true);
    // }


    // public function sendTestnetAsset()
    // {
    //     $url = env('TATUM_URL') . "/bitcoin/transaction";

    //     $client = new Client();
    //     $response = $client->post($url, [
    //         'headers' => [
    //             'x-api-key' => env('TATUM_API_KEY'),
    //             'Content-Type' => 'application/json',
    //         ],
    //         'json' => [
    //             'fromPrivateKey' => 'cV1MvDKKuvXxn5245jLFBjw56bJcGF2tEq9az4kv8eihtE4rnBgj',
    //             'to' => 'tb1qmsl0gxhydpl4feg5vpkw8mxyvja98xa2350ayn',
    //             'amount' => 0.20,
    //         ]
    //     ]);

    //     return json_decode($response->getBody(), true);
    // }

    // public function sendTestnetAsset()
    // {
    //     // Set the API URL
    //     $url = env('TATUM_URL') . "/bitcoin/transaction";

    //     // Create a new Guzzle HTTP client
    //     $client = new Client();

    //     // Define the request payload
    //     $payload = [
    //         'fromAddress' => [
    //             [
    //                 'address' => 'tb1q9vhflwhv7z0vtvlgarkx6ave0fg78wv8v2sjmg',
    //                 'privateKey' => 'cV1MvDKKuvXxn5245jLFBjw56bJcGF2tEq9az4kv8eihtE4rnBgj'
    //             ]
    //         ],
    //         'to' => [
    //             [
    //                 'address' => 'tb1qmsl0gxhydpl4feg5vpkw8mxyvja98xa2350ayn',
    //                 'value' => 0.02969944
    //             ]
    //         ]
    //     ];

    //     // Send the POST request to the Tatum API
    //     $response = $client->post($url, [
    //         'headers' => [
    //             'accept' => 'application/json',
    //             'content-type' => 'application/json',
    //             'x-api-key' => env('TATUM_API_KEY'),
    //         ],
    //         'json' => $payload
    //     ]);

    //     // Return the response body as an array
    //     return json_decode($response->getBody(), true);
    // }
}
