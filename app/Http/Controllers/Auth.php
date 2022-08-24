<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class Auth extends Controller
{
    //

    function index()
    {
        // $data = ['LogUserInfo' => User::where('id', '=', session('LogUser')->id)->first()];
        return view('index');
    }

    function login()
    {
        return view('auth.login');
    }

    function signup()
    {
        return view('auth.signup');
    }

    function forget()
    {
        return view('auth.forget');
    }

    function otp()
    {
        return view('auth.otp');
    }

    function reset()
    {
        return view('auth.reset');
    }

    function account()
    {
        $data = ['LogUserInfo' => User::where('id', '=', session('LogUser')->id)->first()];
        return view('account.index', $data);
    }

    function profile()
    {
        $data = ['LogUserInfo' => User::where('id', '=', session('LogUser')->id)->first()];
        return view('account.profile', $data);
    }

    function favourites()
    {
        $data = ['LogUserInfo' => User::where('id', '=', session('LogUser')->id)->first()];
        return view('account.favourites', $data);
    }

    function history()
    {
        $data = ['LogUserInfo' => User::where('id', '=', session('LogUser')->id)->first()];
        return view('account.history', $data);
    }

    function logout()
    {
        if (session()->has('LogUser')) {
            session()->forget('LogUser');
            return redirect('/');
        }
        // session()->forget('LogUser');
    }

    function status()
    {
        return view('transact.index');
    }

    function login_save(Request $request)
    {
        // return view('auth.save');
        // return $request->input();
        $request->validate(
            [
                'account' => 'required|email',
                'password' => 'required|min:6|max:12',
            ],

            [
                'account.required' => 'Please enter your email address',
                'account.email' => 'Please enter a valid email address',
                'password.required' => 'Please enter your password',
                'password.min' => 'Password must be at least 6 characters',
                'password.max' => 'Password must be at most 12 characters',
            ]

        );

        $user = User::where('email', $request->input('account'))->first();

        if ($user) {
            if (Hash::check($request->input('password'), $user->password)) {
                $request->session()->put('LogUser', $user);
                return redirect()->route('/');
            } else {
                return redirect()->route('login')->with('error', 'Password is incorrect');
            }
        } else {
            return redirect()->route('login')->with('error', 'We don\'t recognize this email');
        }
    }

    function signup_save(Request $request)
    {
        // return view('auth.save');
        // return $request->input();
        $request->validate(
            [
                'fName' => 'required|min:3|max:10|regex:/^([^0-9]*)$/',
                'lName' => 'required|min:3|max:10|regex:/^([^0-9]*)$/',
                'email' => 'required|email|unique:users',
                'password' => 'required|min:6|max:12|same:confirmPassword',
                'confirmPassword' => 'required|min:6|max:12|same:password',
            ],

            [
                'fName.required' => 'First Name is required',
                'fName.min' => 'First Name must be at least 3 characters',
                'fName.max' => 'First Name must be less than 10 characters',
                'fName.regex' => 'First Name must not contain numbers',
                'lName.required' => 'Last Name is required',
                'lName.min' => 'Last Name must be at least 3 characters',
                'lName.max' => 'Last ame must be less than 10 characters',
                'lName.regex' => 'Last Name must not contain numbers',
                'email.required' => 'Email is required',
                'email.email' => 'Email is invalid',
                'email.unique' => 'Email is already in use',
                'password.required' => 'Password is required',
                'password.min' => 'Password must be at least 6 characters',
                'password.max' => 'Password must be less than 12 characters',
                'password.same' => 'Password and confirm password must be the same',
                'confirmPassword.required' => 'Confirm password is required',
                'confirmPassword.min' => 'Confirm password must be at least 6 characters',
                'confirmPassword.max' => 'Confirm password must be less than 12 characters',
                'confirmPassword.same' => 'Confirm password and password must be the same',
            ]
        );

        // return $request->input();
        $user = new User();
        $user->fName = $request->input('fName');
        $user->lName = $request->input('lName');
        $user->email = $request->input('email');
        $user->password = bcrypt($request->input('password'));
        $user->save();

        if ($user) {
            return redirect()->route('login')->with('success', 'Account created successfully');
        } else {
            return redirect()->route('signup')->with('error', 'Something went wrong');
        }
    }

    function forget_save(Request $request)
    {
        // return view('auth.save');
        // return $request->input();
        $request->validate(
            [
                'emnum' => 'required|email',
            ],

            [
                'email.required' => 'Please enter your email address',
                // 'email.email' => 'Please enter a valid email address',
                // 'email.number' => 'Please enter your phone number',
            ]

        );

        $user = User::where('email' || 'number', $request->input('emnum'))->first();

        if ($user) {
            return redirect()->route('otp')->with('success', 'OTP sent to your email');
        } else {
            return redirect()->route('forget')->with('error', 'We don\'t recognize this email');
        }
    }
}
