<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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

    function login_save(Request $request)
    {
        // return view('auth.save');
        return $request->input();
    }

    function signup_save(Request $request)
    {
        // return view('auth.save');
        // return $request->input();
        $request->validate([
            'fName' => 'required',
            'lName' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|max:20',
            'confirmPassword' => 'required|min:6|max:20|same:password',
        ]);
    }
}
