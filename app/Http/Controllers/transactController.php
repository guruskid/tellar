<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Support\Facades\Auth;
use Unicodeveloper\Paystack\Paystack;
use Illuminate\Support\Str;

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
            return view('settle.payment-success', compact('paymentDetails'));
        } else {
            return view('settle.payment-failure', compact('paymentDetails'));
        }
    }


    public function showStatus()
    {
        return view('settle.status');
    }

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
