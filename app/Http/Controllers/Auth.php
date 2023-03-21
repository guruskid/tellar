<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\Mailer;
use App\Models\Verification;
use Carbon\Carbon;

class Auth extends Controller
{
    //

    public function index()
    {
        // $data = ['LogUserInfo' => User::where('id', '=', session('LogUser')->id)->first()];
        return view('index');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function signup()
    {
        return view('auth.signup');
    }

    public function forget()
    {
        return view('auth.forget');
    }

    public function otp()
    {
        return view('auth.otp');
    }

    public function reset()
    {
        return view('auth.reset');
    }

    public function account()
    {
        $data = ['LogUserInfo' => User::where('id', '=', session('LogUser')->id)->first()];
        return view('account.index', $data);
    }

    public function profile()
    {
        $data = ['LogUserInfo' => User::where('id', '=', session('LogUser')->id)->first()];
        return view('account.profile', $data);
    }

    public function favourites()
    {
        $data = ['LogUserInfo' => User::where('id', '=', session('LogUser')->id)->first()];
        return view('account.favourites', $data);
    }

    public function history()
    {
        $data = ['LogUserInfo' => User::where('id', '=', session('LogUser')->id)->first()];
        return view('account.history', $data);
    }

    public function logout()
    {
        if (session()->has('LogUser')) {
            session()->forget('LogUser');
            return redirect('/');
        }
        // session()->forget('LogUser');
    }

    public function status()
    {
        return view('transact.index');
    }

    public function login_save(Request $request)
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

    public function signup_save(Request $request)
    {
        // return view('auth.save');
        // return $request->input();
        $request->validate(
            [
                'fName' => 'required|min:3|max:10|regex:/^([^0-9]*)$/',
                'lName' => 'required|min:3|max:10|regex:/^([^0-9]*)$/',
                'email' => 'required|email|unique:users',
                'number' => 'required|digits:11|unique:users',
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
                'number.required' => 'Phone Number is required',
                'number.digits' => 'Phone Number must be 11 digits',
                'number.unique' => 'Phone Number is already in use',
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
        $user->number = $request->input('number');
        $user->password = bcrypt($request->input('password'));
        $user->save();

        if ($user) {
            // Mail::to($request->input('email'))->send(new Mailer($request->input('fName')));
            return redirect()->route('login')->with('success', 'Account created successfully');
        } else {
            return redirect()->route('signup')->with('error', 'Something went wrong');
        }
    }

    public function forget_save(Request $request)
    {
        // return view('auth.save');
        // return $request->input();
        $request->validate(
            [
                'email' => 'required|email',
            ],

            [
                'email.required' => 'Please enter your email address',
                // 'email.email' => 'Please enter a valid email address',
                // 'email.number' => 'Please enter your phone number',
            ]

        );

        $OTP = $this->generateOtp($request->email);
        $user = User::where('email', $request->input('email'))->first();

        $mailData = [
            'fname' => $user->fName,
            'lname' => $user->lName,
            'OTP' => $OTP,
        ];

        if ($user) {
            Mail::to($request->input('email'))->send(new Mailer($mailData, 'template.otp', 'OTP'));
            // Mail::subject('Password Reset')->to('configureall@gmail.com')->view('mails.forget');
            return redirect()->route('otp')->with('success', 'OTP sent successfully, Please check your inbox or spam folder');
            // redirect() - back();
        } else {
            return redirect()->route('forget')->with('error', 'We don\'t recognize this email');
        }
    }

    public function generateOtp($input)
    {
        $user = User::where('email', $input)->first();
        $verifyOtp = Verification::where('user_id', $user->id)->latest()->first();

        $now = Carbon::now();

        if ($verifyOtp && $now->isBefore($verifyOtp->expires_at)) {
            return $verifyOtp->otp;
        }

        return Verification::create([
            'user_id' => $user->id,
            'otp' => rand(12345, 99999),
            'expires_at' => $now->addMinutes(10),
        ]);
    }

    public function otp_save(Request $request)
    {
        // return view('auth.save');
        // return $request->input();
        $request->validate(
            [
                'user_id' => 'required|exists:users,id',
                'otp' => 'required|numeric|digits:5',
            ],

            [
                'otp.required' => 'Please enter your One Time Password (OTP)',
                'otp.exists' => 'OTP is invalid',
                'otp.numeric' => 'Only 5 Digits are allowed',
                'otp.digits' => 'OTP must be 5 digits',

            ]
        );

        // $input = $request->input('otp');
        // dd($input);

        // $user = User::where('email', $request->input('account'))->first();

        $validate = Verification::where('user_id', $request->user_id)->where('otp', $request->otp)->first();
        $now = Carbon::now();

        if ($validate && $now->isAfter($validate->expires_at)) {
            return redirect()->route('forget')->with('error', 'OTP has expired');
        }

        // else {
        //     return redirect()->route('reset')->with('success', 'OTP verified successfully');
        // }

        $user = User::where('id', $request->user_id)->first();
        // $user = User::where('email', $request->input('email'))->first();
        // if ($user) {
        //     if ($user->otp == $request->input('otp')) {
        //         return redirect()->route('reset')->with('success', 'Password reset successfully');
        //     } else {
        //         return redirect()->route('otp')->with('error', 'OTP is incorrect');
        //     }
        // } else {
        //     return redirect()->route('otp')->with('error', 'We don\'t recognize this email');
        // }
    }

    public function reset_save(Request $request)
    {
        // return view('auth.save');
        // return $request->input();
        $request->validate(
            [
                'password' => 'required|min:6|max:12|same:confirmPassword',
                'confirmPassword' => 'required|min:6|max:12|same:password',
            ],

            [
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
        $user = User::where('email', $request->input('email'))->first();
        $user->password = bcrypt($request->input('password'));
        $user->save();

        if ($user) {
            return redirect()->route('login')->with('success', 'Password reset successfully');
        } else {
            return redirect()->route('reset')->with('error', 'Something went wrong');
        }
    }
}
