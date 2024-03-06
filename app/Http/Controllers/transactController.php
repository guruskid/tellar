<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Support\Facades\Auth;
use Unicodeveloper\Paystack\Paystack;
use Illuminate\Support\Str;
use App\Models\Payment;

class transactController extends Controller
{
    private function redirectToPayment($dataAmount, $dataEmail, $subject)
    {
        $paystack = new Paystack();

        $transcriptId = Str::random(10); // Adjust the length as needed

        $paymentData = [
            'amount' => $dataAmount . '00',
            'email' => $dataEmail,
            'metadata' => json_encode([
                'order_id' => $transcriptId,
                'subject' => $subject,
            ]),
        ];


        $paystack->getAuthorizationUrl($paymentData);
        $paymentUrl = $paystack->url;

        return redirect($paymentUrl);

        // try {
        //     $paystack->getAuthorizationUrl($paymentData);
        //     $paymentUrl = $paystack->url(); // Assuming you use getUrl() to get the payment URL
        //     return redirect($paymentUrl);
        // } catch (\Exception $e) {
        //     // Handle any exceptions that may occur during the process
        //     return view('settle.payment-failure')->with('error', $e->getMessage());
        // }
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
    public function processData($dataNetwork, $dataNumber, $dataAmount, $dataEmail)
    {
        if (Auth::id() == null) {
            return $this->redirectToPayment($dataAmount, $dataEmail, 'Data Top Up');
            // Use getAuthorizationUrl to generate the Paystack payment URL
        } elseif (Auth::user()->balance >= $dataAmount) {
            // return redirect()->back();
            dd('check if you have enough balance');
        } elseif (Auth::user()->balance < $dataAmount) {
            // return redirect()->back();
            dd('Top up your account');
        }
    }

    // processing airtime
    public function processAirtime($number, $network, $amount, $email)
    {
        if (Auth::id() == null) {
            return $this->redirectToPayment($amount, $email, 'Airtime Top Up');
        } elseif (Auth::user()->balance >= $amount) {
            // return redirect()->back();
            dd('check if you have enough balance');
        } elseif (Auth::user()->balance < $amount) {
            // return redirect()->back();\
            dd('Top up your account');
        }
    }

    public function handleGatewayCallback(Request $request)
    {
        $paystack = new Paystack();
        $paymentDetails = $paystack->getPaymentData($request->input('trxref'));

        // dd($paymentDetails);

        if ($paymentDetails['data']['status'] == 'success') {
            $paymentData = [
                'order_id'  => $paymentDetails['data']['metadata']['order_id'],
                'email'     => $paymentDetails['data']['customer']['email'],
                'status'    => $paymentDetails['data']['status'],
                'amount'    => $paymentDetails['data']['amount'],
                'type'      => $paymentDetails['data']['metadata']['subject'],
                'reference' => $paymentDetails['data']['reference'],
                'paid_at'   => $paymentDetails['data']['paid_at'],
            ];

            if (Auth::check()) {
                $paymentData['user_id'] = Auth::id();
            }

            Payment::create($paymentData);

            return view('settle.payment-success', compact('paymentDetails'));
        } else {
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

        // $payment = Payment::where('reference', $request->input('transid'))->first();
        // if ($payment) {
        //     return view('transact.details', compact('payment'));
        // }

        $query = $request->input('transid');

        $payments = Payment::where(function ($q) use ($query) {
            $q->where('reference', $query)
                ->orWhere('email', $query)
                ->orWhere('order_id', $query);
            // ->orWhere('phone', $query);
        })->orderBy('created_at', 'desc')->get();
        return view('transact.details', compact('payments'));

        // $data = Payment::where('reference', $request->input('transid'))->first();
        // if ($data) {
        //     return view('transact.details', compact('data'));
        // }
    }

    // public function statusDetails($id)
    // {
    //     $payment = Payment::find($id);
    //     return view('transact.details', compact('payment'));
    // }

    // public function showPaymentSuccess()
    // {
    //     return view('settle.payment-failure');
    // }


    public function showAirtimePaymentSuccess()
    {
        return view('settle.airtime-payment-success');
    }

    public function showDataPaymentSuccess()
    {
        return view('settle.data-payment-success');
    }
}
