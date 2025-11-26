<?php

namespace App\Http\Controllers\Auth;

// use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Mail\Mailer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;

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

    // protected function validateLogin(Request $request)
    // {
    //     $request->validate([
    //         // $this->username() => 'required|string',
    //         'account' => 'required|string',
    //         'password' => 'required|string',

    //     ], [
    //         'account.required' => 'Phone Number or Email Address is required',
    //         'password.required' => 'Password is required',
    //     ]);

    //     // dd($request->all());

    //     // login the user with the inputted credentials
    //     if (auth()->attempt(['email' => $request->account, 'password' => $request->password])) {
    //         return redirect()->route('home');
    //         // dd('email');
    //     } elseif (auth()->attempt(['number' => $request->account, 'password' => $request->password])) {
    //         return redirect()->route('home');
    //     } else {
    //         return redirect()->back()->with('error', 'Invalid credentials');
    //     }
    // }

    protected function validateLogin(Request $request)
    {
        // Validate input
        $request->validate([
            'account' => 'required|string',
            'password' => 'required|string',
        ], [
            'account.required' => 'Phone Number or Email Address is required.',
            'password.required' => 'Password is required.',
        ]);

        // Check credentials and login
        $credentialsEmail = ['email' => $request->account, 'password' => $request->password];
        $credentialsNumber = ['number' => $request->account, 'password' => $request->password];

        if (auth()->attempt($credentialsEmail) || auth()->attempt($credentialsNumber)) {
            $user = auth()->user();

            // Check user role for authorized access
            if (in_array($user->role, [1, 2, 7])) {
                return redirect()->route('home'); // Redirect to the home page
            } else {
                // Logout unauthorized user
                auth()->logout();
                return redirect()->route('signin')->with('error', 'Unauthorized access.');
            }
        }

        // Invalid credentials
        return redirect()->back()->with('error', 'Invalid credentials.');
    }

    public function apiLogin(Request $request)
    {
        $request->validate([
            'account' => 'required|string',
            'password' => 'required|string',
        ]);

        // Try email or phone number
        $credentials = filter_var($request->account, FILTER_VALIDATE_EMAIL)
            ? ['email' => $request->account, 'password' => $request->password]
            : ['number' => $request->account, 'password' => $request->password];

        if (!auth()->attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials',
            ], 401);
        }

        $user = auth()->user();

        // Check email verification & status
        if (is_null($user->email_verified_at) || $user->status !== 'active') {

            // Generate new OTP
            $otp = random_int(100000, 999999);
            $payload = [
                'id' => Crypt::encryptString($user->id),
                'otp' => $otp,
                'otp_time' => now()->addMinutes(10)->toDateTimeString(),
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

        // Generate Sanctum token
        $token = $user->createToken('API Token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token,
        ], 200);
    }
}
