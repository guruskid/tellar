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
            'account' => 'required|string|max:191',
        ], [
            'account.required' => 'Phone Number or Email Address is required',
            'account.string' => 'Phone Number or Email Address must be a string',
        ]);

        $account = trim($request->input('account'));
        $account = filter_var($account, FILTER_VALIDATE_EMAIL) ? strtolower($account) : $account;

        $user = User::where('email', $account)
            ->orWhere('number', $account)
            ->first();

        $canSend = $user && strtolower((string) $user->email) === $account;
        $challengeUserId = $canSend ? $user->id : 0;
        $otp = $canSend ? (string) random_int(100000, 999999) : (string) random_int(1000000, 9999999);
        $id = Crypt::encryptString(str_pad((string) $challengeUserId, 20, '0', STR_PAD_LEFT));

        Session::put([
            'otp' => $otp,
            'otp_time' => now()->addMinutes(15),
            'otp_user_id' => $challengeUserId,
            'otp_purpose' => 'reset_password',
            'email' => $canSend ? $user->email : null,
        ]);

        if ($canSend) {
            try {
                Mail::to($user->email)->send(new Mailer([
                    'OTP' => $otp,
                    'fname' => $user->fName,
                    'lname' => $user->lName,
                ], 'template.otp', 'OTP (One Time Password)'));
            } catch (\Throwable $exception) {
                Log::error('Web password reset email failed', [
                    'user_id' => $user->id,
                    'exception' => $exception::class,
                ]);

                Session::put('otp', (string) random_int(1000000, 9999999));
                Session::put('otp_user_id', 0);
                $id = Crypt::encryptString(str_pad('0', 20, '0', STR_PAD_LEFT));
            }
        }

        return redirect('auth/otp/'.$id)
            ->with('success', 'If an account matches those details, a reset code has been sent.');
    }

    public function apiSendResetLinkEmail(Request $request)
    {
        $request->validate([
            'account' => 'required|string|max:191',
        ]);

        $account = trim($request->input('account'));
        $account = filter_var($account, FILTER_VALIDATE_EMAIL) ? strtolower($account) : $account;
        $user = User::where('email', $account)->orWhere('number', $account)->first();

        $canSend = $user && strtolower((string) $user->email) === $account;
        $challengeUserId = $canSend ? $user->id : 0;
        $otp = $canSend ? (string) random_int(100000, 999999) : (string) random_int(1000000, 9999999);
        $expiresAt = now()->addMinutes(15);
        $id = Crypt::encryptString(str_pad((string) $challengeUserId, 20, '0', STR_PAD_LEFT));

        if ($canSend) {
            try {
                Mail::to($user->email)->send(new Mailer([
                    'id' => $id,
                    'OTP' => $otp,
                    'fName' => $user->fName,
                    'lName' => $user->lName,
                ], 'template.otp', 'OTP (One Time Password)'));
            } catch (\Throwable $exception) {
                Log::error('API password reset email failed', [
                    'user_id' => $user->id,
                    'exception' => $exception::class,
                ]);

                $challengeUserId = 0;
                $otp = (string) random_int(1000000, 9999999);
                $id = Crypt::encryptString(str_pad('0', 20, '0', STR_PAD_LEFT));
            }
        }

        $encryptedPayload = $this->encryptResetPayload([
            'id' => $id,
            'otp' => $otp,
            'otp_time' => $expiresAt->toDateTimeString(),
            'purpose' => 'reset_password',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'If an account matches those details, a reset code has been sent.',
            'payload' => $encryptedPayload,
        ]);
    }

    private function encryptResetPayload(array $payload): string
    {
        $payload['padding'] = '';
        $baseLength = strlen(json_encode($payload));
        $payload['padding'] = str_repeat('x', max(0, 512 - $baseLength));

        return Crypt::encryptString(json_encode($payload));
    }
}
