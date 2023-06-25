<?php

namespace App\Http\Controllers\Auth;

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

    protected function validateLogin(Request $request)
    {
        $request->validate([
            // $this->username() => 'required|string',
            'account' => 'required|string',
            'password' => 'required|string',

        ], [
            'account.required' => 'Phone Number or Email Address is required',
            'password.required' => 'Password is required',
        ]);

        // dd($request->all());

        // login the user with the inputted credentials
        if (auth()->attempt(['email' => $request->account, 'password' => $request->password])) {
            return redirect()->route('home');
            // dd('email');
        } elseif (auth()->attempt(['number' => $request->account, 'password' => $request->password])) {
            return redirect()->route('home');
        } else {
            return redirect()->back()->with('error', 'Invalid credentials');
        }
    }
}
