<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class transactController extends Controller
{
    //
    public function showAirtimeOrder(Request $request)
    {

        $number = $request->input('number');
        $network = $request->input('network');
        $amount = $request->input('amount');

        if ($number == null || $network == null || $amount == null) {
            return redirect()->back();
        }

        return view('settle.recharge-order', compact('number', 'network', 'amount'));
        // return view('settle.recharge-order', );
    }

    public function processAirtime($number, $network, $amount)
    {
        if (Auth::id() == null) {
            dd('Fund account to continue');
            // return redirect()->back();
        } elseif (Auth::user()->balance >= $amount) {
            // return redirect()->back();
            dd('check if you have enough balance');
        } elseif (Auth::user()->balance < $amount) {
            // return redirect()->back();\
            dd('Top up your account');
        }
    }


    // public function processAirtime(Request $request)
    // {
    //     $request->validate([
    //         'number' => 'required|string',
    //         'network' => 'require|string',
    //         'amount' => 'required|string'
    //     ]);
    // }

    public function showAirtimePayment()
    {
        // $number = $request->input('number');
        // $network = $request->input('network');
        // $amount = $request->input('amount');

        // return view('settle.recharge-order-summary', compact('number', 'network', 'amount'));
        return view('settle.recharge-payment');
    }
}
