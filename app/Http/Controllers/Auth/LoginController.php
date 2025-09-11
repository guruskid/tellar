<?php

namespace App\Http\Controllers\Auth;

// use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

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

        $credentialsEmail = ['email' => $request->account, 'password' => $request->password];
        $credentialsNumber = ['number' => $request->account, 'password' => $request->password];

        if (auth()->attempt($credentialsEmail) || auth()->attempt($credentialsNumber)) {
            $user = auth()->user();

            // Generate API token (Laravel Sanctum recommended)
            $token = $user->createToken('API Token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login successful.',
                'user'    => $user,
                'token'   => $token
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid credentials.'
        ], 401);
    }
}
