<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
// use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Carbon;
use App\Mail\Mailer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;




class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    // use SendsPasswordResetEmails;

    public function showLinkRequestForm()
    {
        return view('auth.forget');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'account' => 'required|string',
        ], [
            'account.required' => 'Phone Number or Email Address is required',
            'account.string' => 'Phone Number or Email Address must be a string',
        ]);

        $user = User::where('email', $request->account)
            ->orWhere('number', $request->account)
            ->first();

        if (!$user) {
            return redirect()->back()->with('error', 'This credentials does not match our records');
        }

        $id = Crypt::encryptString($user->id);


        $mailData = [
            'id' => $id,
            'fname' => $user->fName,
            'lname' => $user->lName,
        ];

        if ($user->email == $request->account) {
            $OTP = rand(123456, 999999);
            Session::put('otp', $OTP);
            Session::put('otp_time', now()->addMinutes(15));

            // $mailData['OTP'] = $OTP;

            $mailData = [
                'OTP' => $OTP,
                'fname' => $user->fName,
                'lname' => $user->lName,
            ];

            if (Mail::to($request->account)->send(new Mailer($mailData, 'template.otp', 'OTP (One Time Password)'))) {
                return redirect('auth/otp/' . $id)->with('success', 'OTP has been sent to your email address');
                // return redirect()->route('otpget/' . $id)->with('success', 'OTP has been sent to your email address');
            }
        } elseif ($user->number == $request->account) {
            // dd('wow your number is correct');
            return redirect()->back()->with('error', 'For security reason use an existing email address');
        }

        return redirect()->back()->with('error', 'Something went wrong, please try again');
    }

    public function apiSendResetLinkEmail(Request $request)
    {
        $request->validate([
            'account' => 'required|string',
        ]);

        $user = User::where('email', $request->account)->orWhere('number', $request->account)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'These credentials do not match our records'
            ], 404);
        }

        $id = Crypt::encryptString($user->id);

        if ($user->email == $request->account) {
            $OTP = rand(123456, 999999);
            $otp_time = now()->addMinutes(15);

            // Encrypt payload (id, otp, expiry)
            $encryptedPayload = Crypt::encryptString(json_encode([
                'id' => $id,
                'otp' => $OTP,
                'otp_time' => $otp_time->toDateTimeString()
            ]));

            $mailData = [
                'id'    => $id,
                'OTP'   => $OTP,
                'fName' => $user->fName,
                'lName' => $user->lName,
            ];

            try {
                Mail::to($request->account)->send(new Mailer($mailData, 'template.otp', 'OTP (One Time Password)'));
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send email. Please try again later.'
                ], 500);
            }

            return response()->json([
                'success' => true,
                'message' => 'OTP has been sent to your email address',
                'payload' => $encryptedPayload
            ], 200);
        }

        if ($user->number == $request->account) {
            return response()->json([
                'success' => false,
                'message' => 'For security reasons, please use your email address'
            ], 400);
        }

        return response()->json([
            'success' => false,
            'message' => 'Something went wrong, please try again'
        ], 500);
    }
}
