<?php

namespace App\Http\Controllers\Auth;

// use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;
use App\Mail\Mailer;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use App\Services\NotificationService;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.signin');
    }

    protected function validateLogin(Request $request)
    {
        $request->validate([
            'account' => 'required|string',
            'password' => 'required|string',
        ], [
            'account.required' => 'Phone Number or Email Address is required.',
            'password.required' => 'Password is required.',
        ]);

    }

    /**
     * Authenticate using either the user's email or phone number.
     */
    protected function attemptLogin(Request $request)
    {
        $account = trim($request->input('account', ''));
        $isEmail = filter_var($account, FILTER_VALIDATE_EMAIL) !== false;
        $field = $isEmail ? 'email' : 'number';
        $account = $isEmail ? strtolower($account) : $account;

        return $this->guard()->attempt([
            $field => $account,
            'password' => $request->input('password'),
        ], $request->boolean('remember'));
    }

    /**
     * Use the account field for Laravel's login throttling key.
     */
    public function username()
    {
        return 'account';
    }

    /**
     * Preserve Laravel's intended redirect, but reject unsupported roles.
     */
    protected function authenticated(Request $request, $user)
    {
        if (! in_array((int) $user->role, [1, 2, 7], true)) {
            $this->guard()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('signin')->with('error', 'Unauthorized access.');
        }

        if ($user->status !== 'active' || $user->email_verified_at === null) {
            $code = random_int(100000, 999999);
            Session::put([
                'otp' => $code,
                'otp_time' => now()->addMinutes(15),
                'email' => $user->email,
                'otp_user_id' => $user->id,
                'otp_purpose' => 'email_verification',
            ]);
            $this->guard()->logout();

            try {
                Mail::to($user->email)->send(new Mailer([
                    'OTP' => $code,
                    'fName' => $user->fName,
                    'lName' => $user->lName,
                ], 'template.otp', 'Your Tellar verification code'));
            } catch (\Throwable $exception) {
                Session::forget(['otp', 'otp_time', 'email', 'otp_user_id', 'otp_purpose']);
                Log::error('Web email verification email failed', [
                    'user_id' => $user->id,
                    'exception' => $exception::class,
                ]);

                return redirect()->route('signin')->with('error', 'We could not send your verification code. Please try again.');
            }

            return redirect()->route('viewing')->with('success', 'A verification code has been sent to your email.');
        }

        if ($user->two_factor_enabled) {
            $code = random_int(100000, 999999);
            $challenge = Str::random(40);

            Cache::put('two_factor:'.$challenge, [
                'user_id' => $user->id,
                'code_hash' => hash('sha256', (string) $code),
                'remember' => $request->boolean('remember'),
                'expires_at' => now()->addMinutes(10),
            ], now()->addMinutes(10));

            $this->guard()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            try {
                Mail::to($user->email)->send(new Mailer([
                    'OTP' => $code,
                    'fName' => $user->fName,
                    'lName' => $user->lName,
                ], 'template.otp', 'Your Tellar login code'));
            } catch (\Throwable $exception) {
                Cache::forget('two_factor:'.$challenge);

                return redirect()->route('signin')->with('error', 'Unable to send the login code. Please try again.');
            }

            return redirect()->route('two-factor.show', ['challenge' => $challenge]);
        }

        app(NotificationService::class)->send(
            $user,
            'security',
            'New sign-in to your Tellar account',
            'We noticed a sign-in from '.$request->ip().'. If this was not you, change your password immediately and contact support.',
            route('account'),
            ['in_app', 'email']
        );

        return null;
    }

    public function apiLogin(Request $request)
    {
        $request->validate([
            'account' => 'required|string|max:191',
            'password' => 'required|string',
        ]);

        $account = trim($request->input('account'));
        $isEmail = filter_var($account, FILTER_VALIDATE_EMAIL) !== false;
        $account = $isEmail ? strtolower($account) : $account;

        // Try email or phone number
        $credentials = $isEmail
            ? ['email' => $account, 'password' => $request->password]
            : ['number' => $account, 'password' => $request->password];

        if (! auth()->attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials',
            ], 401);
        }

        $user = auth()->user();

        // API login is token based. Drop any stateful session created by
        // Sanctum's frontend middleware so later API calls stay stateless.
        auth()->guard('web')->logout();

        // Check email verification & status
        if (is_null($user->email_verified_at) || $user->status !== 'active') {

            // Generate new OTP
            $otp = random_int(100000, 999999);
            $payload = [
                'id' => Crypt::encryptString($user->id),
                'otp' => $otp,
                'otp_time' => now()->addMinutes(10)->toDateTimeString(),
                'purpose' => 'registration',
            ];

            $encryptedPayload = Crypt::encryptString(json_encode($payload));

            // Send OTP email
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
                    'message' => 'Failed to send OTP email. Please try again later.',
                ], 500);
            }

            return response()->json([
                'success' => false,
                'message' => 'Account not verified or inactive. A new OTP has been sent to your email.',
                'payload' => $encryptedPayload,
            ], 403);
        }

        // Two-factor authentication challenge for the mobile API.
        if ($user->two_factor_enabled) {
            $code = (string) random_int(100000, 999999);
            $challenge = Str::random(48);

            Cache::put('two_factor:'.$challenge, [
                'user_id' => $user->id,
                'code_hash' => hash('sha256', $code),
                'expires_at' => now()->addMinutes(10),
            ], now()->addMinutes(10));

            try {
                Mail::to($user->email)->send(new Mailer([
                    'OTP' => $code,
                    'fName' => $user->fName,
                    'lName' => $user->lName,
                ], 'template.otp', 'Your Tellar login code'));
            } catch (\Throwable $exception) {
                Cache::forget('two_factor:'.$challenge);

                return response()->json([
                    'success' => false,
                    'message' => 'We could not send your login code. Please try again.',
                ], 502);
            }

            return response()->json([
                'success' => false,
                'two_factor_required' => true,
                'challenge' => $challenge,
                'message' => 'Enter the login code sent to your email.',
            ], 202);
        }

        // Generate Sanctum token
        $token = $user->createToken('API Token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token,
        ], 200);
    }

    public function apiTwoFactorVerify(Request $request)
    {
        $data = $request->validate([
            'challenge' => ['required', 'string', 'max:80'],
            'code' => ['required', 'digits:6'],
        ]);

        $payload = Cache::get('two_factor:'.$data['challenge']);

        if (! is_array($payload) || now()->greaterThan($payload['expires_at'])) {
            Cache::forget('two_factor:'.$data['challenge']);

            return response()->json([
                'success' => false,
                'message' => 'Your login code has expired. Please sign in again.',
            ], 419);
        }

        if (! hash_equals($payload['code_hash'], hash('sha256', (string) $data['code']))) {
            return response()->json([
                'success' => false,
                'message' => 'The login code you entered is incorrect.',
            ], 422);
        }

        Cache::forget('two_factor:'.$data['challenge']);

        $user = User::find($payload['user_id']);

        if (! $user || is_null($user->email_verified_at) || $user->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'This account is not available. Please sign in again.',
            ], 403);
        }

        $token = $user->createToken('API Token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token,
        ], 200);
    }
}
