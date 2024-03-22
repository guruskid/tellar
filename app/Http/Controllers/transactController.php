<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Support\Facades\Auth;
use Unicodeveloper\Paystack\Paystack;
use Illuminate\Support\Str;
use App\Models\Payment;
use Carbon\Carbon;
use GuzzleHttp\Client;
use App\Mail\Mailer;
use Illuminate\Support\Facades\Mail;

class transactController extends Controller
{
    private function redirectToPayment($dataAmount, $dataEmail, $dataNumber, $dataNetwork, $subject)
    {
        $paystack = new Paystack();

        $transcriptId = Str::random(10); // Adjust the length as needed

        $paymentData = [
            'amount' => $dataAmount . '00',
            'email' => $dataEmail,
            'metadata' => json_encode([
                'order_id' => $transcriptId,
                'subject' => $subject,
                'number' => $dataNumber,
                'network' => $dataNetwork,
            ]),
        ];

        $paystack->getAuthorizationUrl($paymentData);
        $paymentUrl = $paystack->url;

        return redirect($paymentUrl);
    }

    // VTPass API request
    private function vtPassApi($serviceID, $amount, $phone)
    {
        $apiKey = env('VTPASS_API_KEY');
        $secretKey = env('VTPASS_SECRET_KEY');
        $url = 'https://sandbox.vtpass.com/api/pay';
        $transcriptId = Carbon::now()->timezone('Africa/Lagos')->format('YmdH') . '_tellar_' . Str::random(5);

        $requestData = [
            'request_id' => $transcriptId,
            'serviceID' => $serviceID,
            'amount' => $amount,
            'phone' => $phone,
        ];

        $client = new Client();

        try {

            $response = $client->request('POST', $url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode("{$apiKey}:{$secretKey}"),
                ],
                'json' => $requestData,
            ]);

            $statusCode = $response->getStatusCode();
            $data = json_decode($response->getBody(), true);

            // dd($data);
            // dd($data['code']);   
            // dd($data['content']['transactions']['unique_element']);
            // dd($data['content']['transactions']['unit_price']);
            // dd($data['content']['transactions']['amount']);
            // dd($data['content']['transactions']['total_amount']);
            // dd($data['content']['transactions']['email']);
            // dd($data['content']['transactions']['phone']);
            // dd($data['transaction_date']['date']);
            // dd($data['requestId']);

            return ['statusCode' => $statusCode, 'data' => $data];
        } catch (\Exception $e) {
            // Handle any exceptions that occur during the API request
            return ['error' => $e->getMessage()];
        }
    }
    // airtime and data route and view
    public function showOrder(Request $request, $type)
    {
        $number = $request->input('number');
        $network = $request->input('network');
        $amount = $request->input('amount');
        $email = $request->input('email');

        $dataNetwork = $request->input('datanetwork');
        $dataNumber = $request->input('datanumeber');
        $dataAmount = $request->input('dataamount');
        $dataEmail = $request->input('dataemail');

        if (($type == 'airtime' && ($number == null || $network == null || $amount == null || $email == null))
            || ($type == 'data' && ($dataNetwork == null || $dataNumber == null || $dataAmount == null || $dataEmail == null))
        ) {
            return redirect()->back();
        }

        $view = ($type == 'airtime') ? 'settle.airtime-order' : 'settle.data-order';
        $data = ($type == 'airtime') ? compact('number', 'network', 'amount', 'email') : compact('dataNetwork', 'dataNumber', 'dataAmount', 'dataEmail');

        return view($view, $data);
    }

    // processing data
    public function processData($dataNumber, $dataNetwork, $dataAmount, $dataEmail)
    {
        if (Auth::id() == null) {
            return $this->redirectToPayment($dataAmount, $dataEmail, $dataNumber, $dataNetwork, 'Data Top Up');
            // Use getAuthorizationUrl to generate the Paystack payment URL
        } else {
            if (Auth::user()->wallet->current_balance >= $dataAmount) {
                // Deduct the amount from the user's wallet
                Auth::user()->wallet->decrement('current_balance', $dataAmount);

                // Perform the VTPass recharge
                $response = $this->vtPassApi($dataNetwork, $dataNumber, $dataAmount);

                // Check the VTPass response and handle accordingly 
                if ($response['data']['code'] == 0) {
                    // VTPass recharge successful
                    dd($response);
                    dd('VTPass Top Up Successful');
                    // return view('settle.payment-success', compact('response'));
                } else if ($response['data']['code'] == 18) {
                    // VTPass recharge failed
                    Auth::user()->wallet->increment('current_balance', $dataAmount);
                    dd($response);
                    // return view('settle.payment-failure', ['error' => 'VTPass recharge failed']);

                } else {
                    dd($response);
                    // VTPass recharge failed
                    // return view('settle.payment-failure', ['error' => 'VTPass recharge failed']);
                }
            } else {
                // User's wallet balance is insufficient
                return view('settle.insufficient');
            }
        }
    }

    // processing airtime
    public function processAirtime($number, $network, $amount, $email)
    {
        if (Auth::id() == null) {
            return $this->redirectToPayment($amount, $email, $number, $network, 'Airtime Top Up');
        } else {
            if (Auth::user()->wallet->current_balance >= $amount) {
                // Deduct the amount from the user's wallet
                Auth::user()->wallet->decrement('current_balance', $amount);

                // Perform the VTPass recharge
                $response = $this->vtPassApi($network, $number, $amount);

                // Check the VTPass response and handle accordingly
                if ($response['data']['code'] == 0) {
                    // VTPass recharge successful
                    dd($response);
                    dd('VTPass recharge successful');
                    // return view('settle.payment-success', compact('response'));
                } else if ($response['data']['code'] == 18) {
                    //If LOW WALLET BALANCE refund users wallet amount
                    // dd($response);
                    Auth::user()->wallet->increment('current_balance', $amount);
                    dd('Service not available');
                } else {
                    dd('VTPass recharge failed');
                    // VTPass recharge failed
                    // return view('settle.payment-failure', ['error' => 'VTPass recharge failed']);
                }
            } else {
                return view('settle.insufficient');
            }
        }
    }

    public function handleGatewayCallback(Request $request)
    {
        $paystack = new Paystack();
        $paymentDetails = $paystack->getPaymentData($request->input('trxref'));
        // dd($paymentDetails);
        // Check if the payment is successful
        if (isset($paymentDetails['data']['status']) && $paymentDetails['data']['status'] == 'success') {
            $order_id = $paymentDetails['data']['metadata']['order_id'];

            // Check if the order_id already exists
            if (!Payment::where('order_id', $order_id)->exists()) {
                // Proceed with inserting payment data
                $paymentData = [
                    'order_id'  => $order_id,
                    'email'     => $paymentDetails['data']['customer']['email'],
                    'status'    => $paymentDetails['data']['status'],
                    'amount'    => $paymentDetails['data']['amount'],
                    'type'      => $paymentDetails['data']['metadata']['subject'],
                    'reference' => $paymentDetails['data']['reference'],
                    'customer'  => $paymentDetails['data']['customer']['customer_code'],
                    'paid_at'   => $paymentDetails['data']['paid_at'],
                ];

                if (Auth::check()) {
                    $user = Auth::user();
                    $user->wallet->increment('current_balance', $paymentDetails['data']['amount'] / 100); // Convert amount back to naira from kobo
                    $paymentData['user_id'] = $user->id;
                    Payment::create($paymentData);
                } else {
                    $response = $this->vtPassApi($paymentDetails['data']['metadata']['network'], $paymentDetails['data']['metadata']['number'], $paymentDetails['data']['amount']);
                    if ($response['data']['code'] == 0) {
                        Payment::create($paymentData);
                        return view('settle.payment-success', compact('paymentDetails'));
                    } elseif ($response['data']['code'] == 18) {
                        // Payment Pending
                        $paymentData['status'] = 'pending'; // Update status to 'pending'
                        Payment::create($paymentData);
                        return view('settle.payment-pending', compact('paymentDetails'));
                    } else {
                        // Payment failure
                        $paymentData['status'] = 'failed'; // Update status to 'failed'
                        Payment::create($paymentData);
                        return view('settle.payment-failure', compact('paymentDetails'));
                    }
                }
                return view('settle.payment-success', compact('paymentDetails'));
            } else {
                // Order ID already exists
                $existingPayment = Payment::where('order_id', $order_id)->first();
                if ($existingPayment->status == 'failed') {
                    // Order ID exists with status failed, redirect to failed page
                    return view('settle.payment-failure', compact('paymentDetails'));
                } elseif ($existingPayment->status == 'pending') {
                    // Order ID exists with status pending, redirect to pending page
                    return view('settle.payment-pending', compact('paymentDetails'));
                } else {
                    // Order ID exists with status other than failed or pending, return success view
                    return view('settle.payment-success', compact('paymentDetails'));
                }
            }
        } else {
            // If payment status is not success, redirect to the failed page
            return view('settle.payment-failure', compact('paymentDetails'));
        }
    }


    public function showStatus()
    {
        $payment = Payment::all();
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

        $payments = Payment::where(function ($q) use ($query) {
            $q->where('reference', $query)
                ->orWhere('email', $query)
                ->orWhere('order_id', $query);
            // ->orWhere('phone', $query);
        })->orderBy('created_at', 'desc')->get();
        return view('transact.details', compact('payments'));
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

        return $this->redirectToPayment($amount, $email, $number, $network, 'Wallet Top Up');
    }
}
