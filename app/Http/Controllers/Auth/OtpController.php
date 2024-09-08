<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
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

    public function showOtpform($id)
    {
        // return view('auth.otp')->with('id', $id);
        if (!$id) {
            return redirect()->back();
        } else {
            return view('auth.otp')->with('id', $id);
        }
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

        $otp = Session::get('otp');
        $otp_time = Session::get('otp_time');

        if ($otp == $request->otp) {
            if ($otp_time > now()) {
                return redirect('auth/reset/' . $request->id)->with('success', 'OTP verified successfully');
            } else {
                return redirect('forget')->with('error', 'OTP has expired, please try again');
            }
        } else {
            return redirect()->back()->with('error', 'OTP does not match, please check and try again');
        }
    }
}
