<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\UserResource;
use App\Mail\Mailer;
use App\Models\User;
use App\Models\Wallet;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class AuthController extends Controller
{
    private const OTP_MINUTES = 15;

    private const TWO_FACTOR_MINUTES = 10;

    public function register(Request $request): JsonResponse
    {
        $data = $this->validateRegistration($request);

        $user = DB::transaction(function () use ($data) {
            $referrer = null;
            if (! empty($data['referral_code'])) {
                $referrer = User::where('referral', $data['referral_code'])->first();
            }

            $user = User::create([
                'fName' => $data['first_name'],
                'lName' => $data['last_name'],
                'email' => strtolower($data['email']),
                'number' => $data['phone'],
                'password' => Hash::make($data['password']),
                'status' => 'inactive',
                'referral' => $this->uniqueReferralCode(),
                'referred_by' => $referrer?->referral,
            ]);

            Wallet::firstOrCreate(['user_id' => $user->id], [
                'current_balance' => 0,
                'previous_balance' => 0,
                'first_deposit' => 0,
                'last_deposit' => 0,
                'last_withdrawal' => 0,
                'total_deposits' => 0,
                'total_withdrawals' => 0,
                'total_earnings' => 0,
                'total_balance' => 0,
            ]);

            if ($referrer) {
                $referrer->increment('referral_count');
            }

            return $user;
        });

        $verification = $this->sendOtp($user, 'verify_email');

        return ApiResponse::created([
            'user' => new UserResource($user->load('wallet')),
            'requires_verification' => true,
            'verification' => $verification,
        ], 'Account created. Enter the code sent to your email to activate it.');
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'account' => ['nullable', 'string', 'max:191'],
            'email' => ['nullable', 'email', 'max:191'],
            'phone' => ['nullable', 'string', 'max:32'],
            'number' => ['nullable', 'string', 'max:32'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:80'],
        ]);

        $account = trim((string) (
            $data['account']
            ?? $data['email']
            ?? $data['phone']
            ?? $data['number']
            ?? ''
        ));

        if ($account === '') {
            throw ValidationException::withMessages([
                'account' => 'Provide your email address or phone number.',
            ]);
        }

        $user = filter_var($account, FILTER_VALIDATE_EMAIL)
            ? User::where('email', strtolower($account))->first()
            : User::where('number', $account)->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return ApiResponse::error(
                'The credentials you provided are incorrect.',
                401,
                [],
                'invalid_credentials'
            );
        }

        if ($user->status !== 'active' || $user->email_verified_at === null) {
            $verification = $this->sendOtp($user, 'verify_email');

            return ApiResponse::error(
                'Your account is not active yet. We sent a new verification code to your email.',
                403,
                [],
                'account_inactive',
                [
                    'requires_verification' => true,
                    'verification' => $verification,
                ]
            );
        }

        if ($user->two_factor_enabled) {
            return $this->startTwoFactorChallenge($request, $user);
        }

        return $this->tokenResponse($user, $data['device_name'] ?? 'mobile', 'Login successful');
    }

    public function verifyEmail(Request $request): JsonResponse
    {
        $data = $request->validate([
            'payload' => ['required', 'string'],
            'otp' => ['required', 'digits:6'],
            'device_name' => ['nullable', 'string', 'max:80'],
        ]);

        $payload = $this->decodePayload($data['payload']);
        if (($payload['purpose'] ?? null) !== 'verify_email') {
            return ApiResponse::error('This verification code is not valid for account activation.', 422, [], 'invalid_payload');
        }

        if (now()->greaterThan($payload['expires_at'])) {
            return ApiResponse::error('Your verification code has expired. Request a new one.', 419, [], 'otp_expired');
        }

        if (! hash_equals((string) $payload['otp_hash'], hash('sha256', (string) $data['otp']))) {
            return ApiResponse::error('The verification code you entered is incorrect.', 422, [], 'otp_invalid');
        }

        $user = User::find($payload['user_id']);
        if (! $user) {
            return ApiResponse::error('The account for this code no longer exists.', 404, [], 'user_not_found');
        }

        if ($user->email_verified_at === null || $user->status !== 'active') {
            $user->forceFill([
                'email_verified_at' => now(),
                'status' => 'active',
                'referral' => $user->referral ?: $this->uniqueReferralCode(),
            ])->save();
        }

        return $this->tokenResponse(
            $user->fresh(),
            $data['device_name'] ?? 'mobile',
            'Account activated successfully'
        );
    }

    public function resendVerification(Request $request): JsonResponse
    {
        $data = $request->validate([
            'payload' => ['required', 'string'],
        ]);

        $payload = $this->decodePayload($data['payload']);
        if (($payload['purpose'] ?? null) !== 'verify_email') {
            return ApiResponse::error('This verification code is not valid for account activation.', 422, [], 'invalid_payload');
        }

        $user = User::find($payload['user_id']);
        if (! $user) {
            return ApiResponse::error('The account for this code no longer exists.', 404, [], 'user_not_found');
        }

        if ($user->status === 'active' && $user->email_verified_at !== null) {
            return ApiResponse::message('This account is already active. You can sign in now.');
        }

        return ApiResponse::success([
            'requires_verification' => true,
            'verification' => $this->sendOtp($user, 'verify_email'),
        ], 'A new verification code has been sent.');
    }

    public function twoFactorVerify(Request $request): JsonResponse
    {
        $data = $request->validate([
            'challenge' => ['required', 'string', 'max:80'],
            'code' => ['required', 'digits:6'],
            'device_name' => ['nullable', 'string', 'max:80'],
        ]);

        $payload = Cache::get('two_factor:'.$data['challenge']);
        if (! is_array($payload) || now()->greaterThan($payload['expires_at'])) {
            Cache::forget('two_factor:'.$data['challenge']);

            return ApiResponse::error('Your login code has expired. Please sign in again.', 419, [], 'otp_expired');
        }

        if (! hash_equals($payload['code_hash'], hash('sha256', (string) $data['code']))) {
            return ApiResponse::error('The login code you entered is incorrect.', 422, [], 'otp_invalid');
        }

        Cache::forget('two_factor:'.$data['challenge']);

        $user = User::find($payload['user_id']);
        if (! $user) {
            return ApiResponse::error('This account is no longer available.', 404, [], 'user_not_found');
        }

        return $this->tokenResponse($user, $data['device_name'] ?? 'mobile', 'Login successful');
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'account' => ['required', 'string', 'max:191'],
        ]);

        $account = trim($data['account']);
        $user = filter_var($account, FILTER_VALIDATE_EMAIL)
            ? User::where('email', strtolower($account))->first()
            : User::where('number', $account)->first();

        if (! $user || empty($user->email)) {
            $verification = $this->fakeResetVerification();
        } else {
            try {
                $verification = $this->sendOtp($user, 'reset_password');
            } catch (ValidationException) {
                // Keep the response shape consistent if delivery fails too.
                $verification = $this->fakeResetVerification();
            }
        }

        // Do not return an account-specific masked address from this endpoint.
        $verification['email'] = null;

        return ApiResponse::success([
            'requires_verification' => true,
            'verification' => $verification,
        ], 'If an account matches those details, a reset code has been sent.');
    }

    public function verifyResetCode(Request $request): JsonResponse
    {
        $data = $request->validate([
            'payload' => ['required', 'string'],
            'otp' => ['required', 'digits:6'],
        ]);

        $payload = $this->decodePayload($data['payload']);
        if (($payload['purpose'] ?? null) !== 'reset_password') {
            return ApiResponse::error('This code is not valid for password reset.', 422, [], 'invalid_payload');
        }

        if (now()->greaterThan($payload['expires_at'])) {
            return ApiResponse::error('This reset code has expired. Request a new one.', 419, [], 'otp_expired');
        }

        if (! hash_equals((string) $payload['otp_hash'], hash('sha256', (string) $data['otp']))) {
            return ApiResponse::error('The reset code you entered is incorrect.', 422, [], 'otp_invalid');
        }

        if (! Cache::add(
            'v1_verified_reset_payload:'.hash('sha256', $data['payload']),
            true,
            now()->parse($payload['expires_at'])
        )) {
            return ApiResponse::error('This reset code has already been used. Request a new one.', 422, [], 'otp_used');
        }

        $completionId = Str::random(48);
        $expiresAt = now()->addMinutes(5);
        Cache::put('v1_password_reset:'.$completionId, [
            'user_id' => $payload['user_id'],
            'purpose' => 'reset_password',
        ], $expiresAt);

        $resetToken = Crypt::encryptString(json_encode([
            'user_id' => $payload['user_id'],
            'purpose' => 'reset_password',
            'completion_id' => $completionId,
            'expires_at' => $expiresAt->toIso8601String(),
        ]));

        return ApiResponse::success([
            'reset_token' => $resetToken,
            'expires_in' => 5 * 60,
        ], 'Code verified. You can now choose a new password.');
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'reset_token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        try {
            $payload = json_decode(Crypt::decryptString($data['reset_token']), true);
        } catch (Throwable) {
            $payload = null;
        }

        if (! is_array($payload)
            || ($payload['purpose'] ?? null) !== 'reset_password'
            || empty($payload['user_id'])
            || empty($payload['completion_id'])
            || empty($payload['expires_at'])) {
            return ApiResponse::error('This password reset link is invalid.', 400, [], 'invalid_token');
        }

        if (now()->greaterThan($payload['expires_at'])) {
            return ApiResponse::error('This password reset link has expired.', 419, [], 'token_expired');
        }

        $completion = Cache::get('v1_password_reset:'.$payload['completion_id']);
        if (! is_array($completion)
            || (int) ($completion['user_id'] ?? 0) !== (int) $payload['user_id']
            || ($completion['purpose'] ?? null) !== 'reset_password') {
            return ApiResponse::error('This password reset token is invalid or expired.', 400, [], 'invalid_token');
        }

        $user = User::find($payload['user_id']);
        if (! $user) {
            return ApiResponse::error('This account is no longer available.', 404, [], 'user_not_found');
        }

        if (Hash::check($data['password'], $user->password)) {
            return ApiResponse::error('Choose a password that is different from your current one.', 422, [], 'password_unchanged');
        }

        if (! Cache::add(
            'v1_password_reset_used:'.$payload['completion_id'],
            true,
            now()->parse($payload['expires_at'])
        )) {
            return ApiResponse::error('This password reset token has already been used.', 400, [], 'token_used');
        }

        $user->forceFill(['password' => Hash::make($data['password'])])->save();
        $user->tokens()->delete();

        return ApiResponse::message('Your password has been reset. Sign in with your new password.');
    }

    public function changePassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();

        if (! Hash::check($data['current_password'], $user->password)) {
            return ApiResponse::error('Your current password is incorrect.', 422, [], 'invalid_password');
        }

        if (Hash::check($data['password'], $user->password)) {
            return ApiResponse::error('Choose a password that is different from your current one.', 422, [], 'password_unchanged');
        }

        $user->forceFill(['password' => Hash::make($data['password'])])->save();

        // Sign out every other device, keep the token that made this request.
        $current = $user->currentAccessToken();
        $user->tokens()->when($current, fn ($query) => $query->where('id', '!=', $current->id))->delete();

        return ApiResponse::message('Password changed. Other devices have been signed out.');
    }

    public function me(Request $request): JsonResponse
    {
        return ApiResponse::success(
            new UserResource($request->user()->load('wallet')),
            'Profile retrieved successfully'
        );
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();
        if ($token) {
            $token->delete();
        }

        return ApiResponse::message('Signed out successfully');
    }

    public function logoutAll(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete();

        return ApiResponse::message('Signed out of all devices');
    }

    private function startTwoFactorChallenge(Request $request, User $user): JsonResponse
    {
        $code = (string) random_int(100000, 999999);
        $challenge = Str::random(48);

        Cache::put('two_factor:'.$challenge, [
            'user_id' => $user->id,
            'code_hash' => hash('sha256', $code),
            'expires_at' => now()->addMinutes(self::TWO_FACTOR_MINUTES),
        ], now()->addMinutes(self::TWO_FACTOR_MINUTES));

        try {
            Mail::to($user->email)->send(new Mailer([
                'OTP' => $code,
                'fName' => $user->fName,
                'lName' => $user->lName,
            ], 'template.otp', 'Your Tellar login code'));
        } catch (Throwable $exception) {
            Cache::forget('two_factor:'.$challenge);
            Log::error('API two-factor email failed', ['user_id' => $user->id, 'exception' => $exception::class]);

            return ApiResponse::error('We could not send your login code. Please try again.', 502, [], 'mail_failed');
        }

        return ApiResponse::success([
            'two_factor_required' => true,
            'challenge' => $challenge,
            'expires_in' => self::TWO_FACTOR_MINUTES * 60,
        ], 'Enter the login code sent to your email.', 202);
    }

    private function tokenResponse(User $user, string $deviceName, string $message): JsonResponse
    {
        $token = $user->createToken($deviceName, ['*']);

        return ApiResponse::success([
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'user' => new UserResource($user->load('wallet')),
        ], $message);
    }

    private function validateRegistration(Request $request): array
    {
        // Store identifiers in their canonical form before uniqueness checks.
        // Otherwise `User@Example.com` can pass validation and later collide
        // with the lower-case value written to the users table.
        $request->merge([
            'email' => is_string($request->input('email'))
                ? strtolower(trim($request->input('email')))
                : $request->input('email'),
            'phone' => is_string($request->input('phone'))
                ? trim($request->input('phone'))
                : $request->input('phone'),
            'referral_code' => is_string($request->input('referral_code'))
                ? strtoupper(trim($request->input('referral_code')))
                : $request->input('referral_code'),
        ]);

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z\s\'-]+$/u'],
            'last_name' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z\s\'-]+$/u'],
            'email' => ['required', 'email', 'max:191', 'unique:users,email'],
            'phone' => ['required', 'digits:11', 'unique:users,number'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'referral_code' => ['nullable', 'string', 'max:20', Rule::exists('users', 'referral')],
        ], [
            'phone.digits' => 'Enter an 11-digit phone number.',
            'referral_code.exists' => 'That referral code is not valid.',
        ]);

        return $data;
    }

    /**
     * Create and email a six digit code, returning the opaque payload the
     * client sends back with the code.
     */
    private function sendOtp(User $user, string $purpose): array
    {
        $otp = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes(self::OTP_MINUTES);

        $payload = $this->encryptAuthPayload([
            'user_id' => $user->id,
            'otp_hash' => hash('sha256', $otp),
            'purpose' => $purpose,
            'expires_at' => $expiresAt->toIso8601String(),
        ]);

        try {
            Mail::to($user->email)->send(new Mailer([
                'OTP' => $otp,
                'fName' => $user->fName,
                'lName' => $user->lName,
            ], 'template.otp', $purpose === 'reset_password'
                ? 'Reset your Tellar password'
                : 'Your Tellar verification code'));
        } catch (Throwable $exception) {
            Log::error('API OTP email failed', [
                'user_id' => $user->id,
                'purpose' => $purpose,
                'exception' => $exception::class,
            ]);

            throw ValidationException::withMessages([
                'email' => 'We could not send the email. Please try again in a moment.',
            ]);
        }

        return [
            'payload' => $payload,
            'purpose' => $purpose,
            'email' => $this->maskEmail($user->email),
            'expires_at' => $expiresAt->toIso8601String(),
            'expires_in' => self::OTP_MINUTES * 60,
        ];
    }

    private function fakeResetVerification(): array
    {
        $expiresAt = now()->addMinutes(self::OTP_MINUTES);
        $unmatchableOtp = (string) random_int(1000000, 9999999);
        $payload = $this->encryptAuthPayload([
            'user_id' => 0,
            'otp_hash' => hash('sha256', $unmatchableOtp),
            'purpose' => 'reset_password',
            'expires_at' => $expiresAt->toIso8601String(),
        ]);

        return [
            'payload' => $payload,
            'purpose' => 'reset_password',
            'email' => null,
            'expires_at' => $expiresAt->toIso8601String(),
            'expires_in' => self::OTP_MINUTES * 60,
        ];
    }

    private function decodePayload(string $payload): array
    {
        try {
            $decoded = json_decode(Crypt::decryptString($payload), true);
        } catch (Throwable) {
            $decoded = null;
        }

        if (! is_array($decoded) || ! isset($decoded['user_id'], $decoded['otp_hash'], $decoded['expires_at'])) {
            throw ValidationException::withMessages([
                'payload' => 'This verification payload is invalid. Request a new code.',
            ]);
        }

        return $decoded;
    }

    private function encryptAuthPayload(array $payload): string
    {
        $payload['padding'] = '';
        $baseLength = strlen(json_encode($payload));
        $payload['padding'] = str_repeat('x', max(0, 512 - $baseLength));

        return Crypt::encryptString(json_encode($payload));
    }

    private function uniqueReferralCode(): string
    {
        do {
            $code = strtoupper(Str::random(6));
        } while (User::where('referral', $code)->exists());

        return $code;
    }

    private function maskEmail(?string $email): ?string
    {
        if (! $email || ! str_contains($email, '@')) {
            return $email;
        }

        [$name, $domain] = explode('@', $email, 2);

        return substr($name, 0, 2).str_repeat('*', max(2, strlen($name) - 2)).'@'.$domain;
    }
}
