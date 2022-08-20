<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class Auth extends Controller
{
    //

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
        return view('account.index');
    }

    function login_save(Request $request)
    {
        // return view('auth.save');
        // return $request->input();
        $request->validate([
            'account' => 'required|email',
            'password' => 'required|min:6|max:12',
        ]);

        $user = User::where('email', $request->input('account'))->first();

        if ($user) {
            if (Hash::check($request->input('password'), $user->password)) {
                $request->session()->put('user', $user);
                return redirect()->route('account');
            } else {
                return redirect()->route('login')->with('error', 'Password is incorrect');
            }
        } else {
            return redirect()->route('login')->with('error', 'Account is not found');
        }
    }

    function signup_save(Request $request)
    {
        // return view('auth.save');
        // return $request->input();
        $request->validate([
            'fName' => 'required',
            'lName' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|max:12|same:confirmPassword',
            'confirmPassword' => 'required|min:6|max:12|same:password',
        ]);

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
}
