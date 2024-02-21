<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Support\Facades\Auth;
use Unicodeveloper\Paystack\Paystack;

class transactController extends Controller
{
    private function redirectToPayment($dataAmount, $dataEmail, $subject)
    {
        $paystack = new Paystack();

        $paymentData = [
            'amount' => $dataAmount . '00',
            'email' => $dataEmail,
            'metadata' => json_encode(['order_id' => '12345']),
            'subject' => $subject,
        ];

        $paystack->getAuthorizationUrl($paymentData);
        $paymentUrl = $paystack->url;

        return redirect($paymentUrl);
    }
    //
    public function showAirtimeOrder(Request $request)
    {

        $number = $request->input('number');
        $network = $request->input('network');
        $amount = $request->input('amount');
        $email = $request->input('email');


        if ($number == null || $network == null || $amount == null || $email == null) {
            return redirect()->back();
        }

        return view('settle.airtime-order', compact('number', 'network', 'amount', 'email'));
    }

    public function showDataOrder(Request $request)
    {

        $dataNetwork = $request->input('network');
        $dataNumber = $request->input('datanumeber');
        $dataAmount = $request->input('dataamount');
        $dataEmail = $request->input('dataemail');

        if ($dataNetwork == null || $dataNumber == null || $dataAmount == null || $dataEmail == null) {
            return redirect()->back();
        }

        return view('settle.data-order', compact('dataNetwork', 'dataNumber', 'dataAmount', 'dataEmail'));
    }

    public function processData($dataNetwork, $dataNumber, $dataAmount, $dataEmail)
    {
        if (Auth::id() == null) {
            return $this->redirectToPayment($dataAmount, $dataEmail, 'Data');
            // Use getAuthorizationUrl to generate the Paystack payment URL
        } elseif (Auth::user()->balance >= $dataAmount) {
            // return redirect()->back();
            dd('check if you have enough balance');
        } elseif (Auth::user()->balance < $dataAmount) {
            // return redirect()->back();
            dd('Top up your account');
        }
    }

    public function processAirtime($number, $network, $amount, $email)
    {
        if (Auth::id() == null) {
            return $this->redirectToPayment($amount, $email, 'Airtime');
        } elseif (Auth::user()->balance >= $amount) {
            // return redirect()->back();
            dd('check if you have enough balance');
        } elseif (Auth::user()->balance < $amount) {
            // return redirect()->back();\
            dd('Top up your account');
        }
    }

    public function showPaymentSuccess()
    {
        return view('settle.payment-success');
    }

    public function showAirtimePaymentSuccess()
    {
        return view('settle.airtime-payment-success');
    }

    public function showDataPaymentSuccess()
    {
        return view('settle.data-payment-success');
    }
}
