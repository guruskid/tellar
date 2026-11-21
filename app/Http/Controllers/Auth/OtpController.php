<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\Mailer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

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
        if (! $id) {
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
                return redirect('auth/reset/'.$request->id)->with('success', 'OTP verified successfully');
            } else {
                return redirect('forget')->with('error', 'OTP has expired, please try again');
            }
        } else {
            return redirect()->back()->with('error', 'OTP does not match, please check and try again');
        }
    }

    public function apiVerifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric|digits:6',
            'payload' => 'required|string',
        ]);

        try {
            $payload = json_decode(Crypt::decryptString($request->payload), true);

            if (! is_array($payload)) {
                throw new \RuntimeException('Invalid payload');
            }

            $id = $this->userIdFromPayload($payload);

            if (! $id) {
                throw new \RuntimeException('Invalid user id');
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid payload or ID',
            ], 400);
        }

        // ✅ Check if user exists
        $user = User::find($id);
        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
            ], 404);
        }

        // Validate OTP
        if ((string) $payload['otp'] === (string) $request->otp) {
            if (Carbon::parse($payload['otp_time'])->isFuture()) {
                return response()->json([
                    'success' => true,
                    'message' => 'OTP verified successfully',
                    // Pass the original signed payload so the client can
                    // complete signup without re-building the token.
                    'reset_token' => $request->payload,
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'OTP has expired, please request again',
            ], 419);
        }

        return response()->json([
            'success' => false,
            'message' => 'OTP does not match, please check and try again',
        ], 400);
    }

    public function apiResendOtp(Request $request)
    {
        $request->validate([
            'payload' => 'required|string',
        ]);

        try {
            // 🔐 Decode the existing payload
            $payload = json_decode(Crypt::decryptString($request->payload), true);

            if (! is_array($payload)) {
                throw new \RuntimeException('Invalid payload');
            }

            $id = $this->userIdFromPayload($payload);

            if (! $id) {
                throw new \RuntimeException('Invalid user id');
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or corrupted payload',
            ], 400);
        }

        // ✅ Find the user
        $user = User::find($id);
        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
            ], 404);
        }

        // 🔢 Generate new OTP
        $otp = rand(100000, 999999);
        $otpExpiry = Carbon::now()->addMinutes(10);

        // 🔐 Create new payload
        $newPayload = Crypt::encryptString(json_encode([
            'id' => Crypt::encryptString((string) $user->id),
            'otp' => $otp,
            'otp_time' => $otpExpiry,
        ]));

        // 📧 Send OTP to user’s email
        try {

            $mailData = [
                'OTP' => $otp,
                'fName' => $user->fName,
                'lName' => $user->lName,
            ];

            Mail::to($user->email)->send(new Mailer($mailData, 'template.otp', 'OTP (One Time Password)'));
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send OTP email',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'A new OTP has been sent to your email.',
            'payload' => $newPayload,
        ], 200);
    }

    public function completeRegistration(Request $request)
    {
        $request->validate([
            'reset_token' => 'required|string', // from your OTP verification step
        ]);

        try {
            // 🔐 Decrypt the user ID from the token
            $decrypted = Crypt::decryptString($request->reset_token);
            $payload = json_decode($decrypted, true);

            if (is_array($payload)) {
                $userId = $this->userIdFromPayload($payload);
            } else {
                // Older clients sent an encrypted id instead of the payload.
                $userId = is_numeric($decrypted) ? (int) $decrypted : null;
            }

            if (! $userId) {
                throw new \RuntimeException('Invalid user id');
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired token',
            ], 400);
        }

        $user = User::find($userId);

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
            ], 404);
        }
        do {
            $referralCode = strtoupper(Str::random(6));
        } while (User::where('referral', $referralCode)->exists());

        // ✅ Update user record
        $user->update([
            'email_verified_at' => now(),
            'status' => 'active',
            'referral' => $referralCode,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Account activated successfully',
            'user' => $user,
        ], 200);
    }

    /**
     * Accept both payload formats: an encrypted id (current API) and a plain
     * numeric id (payloads issued by older app releases).
     */
    private function userIdFromPayload(array $payload): ?int
    {
        $raw = $payload['id'] ?? null;

        if ($raw === null || $raw === '') {
            return null;
        }

        try {
            $decrypted = Crypt::decryptString((string) $raw);

            return is_numeric($decrypted) ? (int) $decrypted : null;
        } catch (\Throwable $exception) {
            return is_numeric($raw) ? (int) $raw : null;
        }
    }
}
