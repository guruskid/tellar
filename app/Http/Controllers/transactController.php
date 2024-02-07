<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Support\Facades\Auth;
use Unicodeveloper\Paystack\Paystack;

class transactController extends Controller
{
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

        return view('settle.recharge-order', compact('number', 'network', 'amount', 'email'));
        // return view('settle.recharge-order', );
    }

    public function processAirtime($number, $network, $amount, $email)
    {
        if (Auth::id() == null) {
            $paystack = new Paystack();

            $paymentData = [
                'amount' => $amount . '00',  // Replace with the amount you want to charge
                'email' => $email, // Replace with the customer's email
                'metadata' => json_encode(['order_id' => '12345']), // Replace with relevant metadata
                'subject' => 'Airtime',
            ];

            // Use getAuthorizationUrl to generate the Paystack payment URL
            $paystack->getAuthorizationUrl($paymentData);

            // Get the URL from the Paystack instance
            $paymentUrl = $paystack->url;

            return redirect($paymentUrl);
            // dd('Fund account to continue');
            // return redirect()->back();
        } elseif (Auth::user()->balance >= $amount) {
            // return redirect()->back();
            dd('check if you have enough balance');
        } elseif (Auth::user()->balance < $amount) {
            // return redirect()->back();\
            dd('Top up your account');
        }
    }

    public function showAirtimePayment()
    {
        // $number = $request->input('number');
        // $network = $request->input('network');
        // $amount = $request->input('amount');

        // return view('settle.recharge-order-summary', compact('number', 'network', 'amount'));
        return view('settle.recharge-payment');
    }
}
