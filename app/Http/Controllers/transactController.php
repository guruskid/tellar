<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class transactController extends Controller
{
    //
    public function showAirtimeOrder(Request $request)
    {

        $number = $request->input('number');
        $network = $request->input('network');
        $amount = $request->input('amount');

        return view('settle.recharge-order', compact('number', 'network', 'amount'));
        // return view('settle.recharge-order', );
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
