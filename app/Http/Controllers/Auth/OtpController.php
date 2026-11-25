<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\Mailer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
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
        $purpose = Session::get('otp_purpose');

        if ($otp == $request->otp) {
            if ($otp_time > now()) {
                if ($purpose === 'reset_password') {
                    try {
                        $requestedUserId = Crypt::decryptString((string) $request->input('id'));
                    } catch (\Throwable) {
                        return redirect()->back()->with('error', 'This reset request is invalid. Please request a new code.');
                    }

                    if ((int) $requestedUserId !== (int) Session::get('otp_user_id')) {
                        return redirect()->back()->with('error', 'This code does not match the account. Please request a new code.');
                    }

                    Session::put('password_reset_user_id', (int) $requestedUserId);
                    Session::put('password_reset_expires_at', now()->addMinutes(5));
                    Session::forget(['otp', 'otp_time', 'otp_user_id', 'otp_purpose']);

                    return redirect('auth/reset/'.$request->id)->with('success', 'OTP verified successfully');
                }

                return redirect()->back()->with('error', 'This code cannot be used for password reset.');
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

            if ($id === null) {
                throw new \RuntimeException('Invalid user id');
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid payload or ID',
            ], 400);
        }

        // Validate OTP
        if ((string) ($payload['otp'] ?? '') === (string) $request->otp) {
            $otpExpiresAt = ! empty($payload['otp_time'])
                ? Carbon::parse($payload['otp_time'])
                : null;

            if ($otpExpiresAt && $otpExpiresAt->isFuture()) {
                // Avoid revealing whether a user exists until the code matches.
                $user = User::find($id);
                if (! $user) {
                    return response()->json([
                        'success' => false,
                        'message' => 'User not found',
                    ], 404);
                }

                $otpKey = 'verified_otp_payload:'.hash('sha256', $request->payload);
                if (! Cache::add($otpKey, true, $otpExpiresAt)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'This code has already been used. Request a new code.',
                    ], 422);
                }

                $requestedPurpose = $payload['purpose']
                    ?? (($user->email_verified_at !== null && $user->status === 'active') ? 'reset_password' : 'registration');
                $purpose = $requestedPurpose === 'reset_password'
                    ? 'reset_password'
                    : 'complete_registration';
                $completionId = Str::random(48);
                $expiresAt = now()->addMinutes(5);
                Cache::put('otp_completion:'.$completionId, [
                    'user_id' => $id,
                    'purpose' => $purpose,
                ], $expiresAt);
                $completionToken = Crypt::encryptString(json_encode([
                    'id' => Crypt::encryptString((string) $id),
                    'purpose' => $purpose,
                    'completion_id' => $completionId,
                    'expires_at' => $expiresAt->toIso8601String(),
                ]));

                return response()->json([
                    'success' => true,
                    'message' => 'OTP verified successfully',
                    'reset_token' => $completionToken,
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

            if ($id === null) {
                throw new \RuntimeException('Invalid user id');
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or corrupted payload',
            ], 400);
        }

        $purpose = ($payload['purpose'] ?? null) === 'reset_password' ? 'reset_password' : 'registration';
        $user = User::find($id);
        if (! $user) {
            return $this->fakeResendOtpResponse($purpose);
        }

        // 🔢 Generate new OTP
        $otp = rand(100000, 999999);
        $otpExpiry = Carbon::now()->addMinutes(10);

        // 🔐 Create new payload
        $newPayload = $this->encryptOpaqueOtpPayload([
            'id' => Crypt::encryptString(str_pad((string) $user->id, 20, '0', STR_PAD_LEFT)),
            'otp' => $otp,
            'otp_time' => $otpExpiry->toIso8601String(),
            'purpose' => $purpose,
        ]);

        // 📧 Send OTP to user’s email
        try {

            $mailData = [
                'OTP' => $otp,
                'fName' => $user->fName,
                'lName' => $user->lName,
            ];

            Mail::to($user->email)->send(new Mailer($mailData, 'template.otp', 'OTP (One Time Password)'));
        } catch (\Throwable $exception) {
            Log::error('API OTP resend failed', [
                'user_id' => $user->id,
                'exception' => $exception::class,
            ]);

            return $this->fakeResendOtpResponse($purpose);
        }

        return response()->json([
            'success' => true,
            'message' => 'A new verification code has been sent if the account is eligible.',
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

            if (! is_array($payload)
                || ($payload['purpose'] ?? null) !== 'complete_registration'
                || empty($payload['completion_id'])
                || empty($payload['expires_at'])
                || Carbon::parse($payload['expires_at'])->isPast()) {
                throw new \RuntimeException('Invalid user id');
            }

            $userId = $this->userIdFromPayload($payload);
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

        // Consume the proof before activating so it cannot be replayed.
        $completionId = $payload['completion_id'];
        if (! Cache::add(
            'otp_completion_used:'.$completionId,
            true,
            Carbon::parse($payload['expires_at'])
        )) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired token',
            ], 400);
        }

        $completion = Cache::get('otp_completion:'.$completionId);
        if (! is_array($completion)
            || (int) ($completion['user_id'] ?? 0) !== (int) $user->id
            || ($completion['purpose'] ?? null) !== 'complete_registration') {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired token',
            ], 400);
        }

        if ($user->email_verified_at !== null && $user->status === 'active') {
            return response()->json([
                'success' => false,
                'message' => 'This account is already active',
            ], 409);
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

    private function fakeResendOtpResponse(string $purpose)
    {
        $payload = $this->encryptOpaqueOtpPayload([
            'id' => Crypt::encryptString(str_pad('0', 20, '0', STR_PAD_LEFT)),
            'otp' => (string) random_int(1000000, 9999999),
            'otp_time' => now()->addMinutes(10)->toIso8601String(),
            'purpose' => $purpose,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'A new verification code has been sent if the account is eligible.',
            'payload' => $payload,
        ]);
    }

    private function encryptOpaqueOtpPayload(array $payload): string
    {
        $payload['padding'] = '';
        $baseLength = strlen(json_encode($payload));
        $payload['padding'] = str_repeat('x', max(0, 512 - $baseLength));

        return Crypt::encryptString(json_encode($payload));
    }
}
