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

    function save(Request $request)
    {
        // return view('auth.save');
        return $request->input();
    }
}
