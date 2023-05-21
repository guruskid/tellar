<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OtpController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Otp Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    public function showOtpform()
    {
        return view('auth.otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric|digits:6',
        ], [
            'otp.required' => 'OTP is required',
            'otp.numeric' => 'OTP must be numeric',
            'otp.digits' => 'OTP must be 6 digits',
        ]);

        $otp = $request->otp;
        $session_otp = session('otp');

        if ($otp == $session_otp) {
            return redirect()->route('reset');
        } else {
            return redirect()->back()->with('error', 'Invalid OTP');
        }
    }
}
