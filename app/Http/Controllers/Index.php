<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Mail\Mailer;
use App\Models\Airtimeprice;
use App\Models\Wallet;
use App\Models\Dataprice;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Index extends Controller
{

    public function index()
    {
        $dataprice = Dataprice::all();
        $airtimeprice = Airtimeprice::all();

        // Check if the user is authenticated
        if (Auth::check()) {
            // Retrieve the authenticated user
            $user = User::find(Auth::user()->id);

            // Check if the user exists and their status is active
            if ($user && $user->status === 'active') {
                // User is active, proceed to the index view
                return view('index', compact('dataprice', 'airtimeprice'));
            } else {
                return view('auth.reg-otp');
            }
        } else {
            // User is not authenticated, proceed to the index view
            return view('index', compact('dataprice', 'airtimeprice'));
        }
    }

    public function getPrice(Request $request)
    {
        if ($request->ajax()) {
            $productCode = $request->input('productCode');
            if (Auth::check() && Auth::user()->role == 007) {
                $price = DataPrice::where('productCode', $productCode)->value('agentPrice');
            } else {
                $price = DataPrice::where('productCode', $productCode)->value('price');
            }

            // Log the received product code and price
            // Log::info('Received product code: ' . $productCode . ', Received price: ' . $price);
            // Return JSON response with price
            return Response::json(['price' => $price, 'productCode' => $productCode]);
        }
    }


    public function viewOtp()
    {

        return view('auth.reg-otp');
    }

    public function otpReg(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
        ], [
            'otp.required' => 'OTP is required',
            'otp.numeric' => 'OTP must be a number',
        ]);

        $enteredOTP = $request->input('otp');
        $storedOTP = Session::get('otp');
        $storeTime = Session::get('otp_time');

        // Check if OTP is correct
        if ($enteredOTP == $storedOTP) {
            if ($storeTime > now()) {
                $userEmail = Session::get('email');
                // Update user's status and set email_verified_at
                User::where('email', $userEmail)->update([
                    'status' => 'active',
                    'email_verified_at' => now(),
                    'referral' => Str::random(6),
                ]);

                // Check if the user already has a wallet
                $user = User::where('email', $userEmail)->first();
                $wallet = $user->wallet;

                // If the user doesn't have a wallet, create a new one
                if (!$wallet) {
                    $wallet = new Wallet();
                    $wallet->user_id = $user->id;
                    $wallet->current_balance = 0;
                    $wallet->previous_balance = 0;
                    $wallet->first_deposit = 0;
                    $wallet->last_deposit = 0;
                    $wallet->last_withdrawal = 0;
                    $wallet->total_deposits = 0;
                    $wallet->total_withdrawals = 0;
                    $wallet->total_earnings = 0;
                    $wallet->total_balance = 0;
                    $wallet->save();
                }

                // Clear OTP session
                $request->session()->forget('otp');
                $request->session()->forget('otp_time');

                // Redirect to dashboard or wherever you want
                return redirect()->route('home');
            } else {
                // Regenerate OTP and send it to the user's email
                $otp = rand(123456, 999999);
                Session::put('otp', $otp);
                Session::put('otp_time', now()->addMinutes(15));

                $userEmail = Session::get('email');
                Session::put('email', $userEmail);

                $Data['OTP'] = $otp;
                Mail::to($userEmail)->send(new Mailer($Data, 'template.otp', 'OTP (One Time Password)'));

                return redirect()->back()->with('error', 'OTP has expired. A new one has been sent to your email.');
            }
        } else {
            // Redirect back with error message
            return redirect()->back()->with('error', 'Invalid OTP. Please try again.');
        }
    }

    public function resendOTP(Request $request)
    {
        // Regenerate OTP and send it to the user's email
        $otp = rand(123456, 999999);
        Session::put('otp', $otp);
        Session::put('otp_time', now()->addMinutes(15));

        $userEmail = Auth::user()->email;
        Session::put('email', $userEmail);

        $Data['OTP'] = $otp;
        Mail::to($userEmail)->send(new Mailer($Data, 'template.otp', 'OTP (One Time Password)'));

        return redirect()->back()->with('success', 'OTP requested. A new one has been sent to your email.');
    }
}
