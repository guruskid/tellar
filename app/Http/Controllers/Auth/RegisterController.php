<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Mail\Mailer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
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
        $this->middleware('guest');
    }

    public function showRegistrationForm()
    {
        return view('auth.signup');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $mailData)
    {
        return Validator::make($mailData, [
            'fName' => ['required', 'string', 'max:15', 'regex:/^[a-zA-Z]+$/u'],
            'lName' => ['required', 'string', 'max:15', 'regex:/^[a-zA-Z]+$/u'],
            'email' => ['required', 'email', 'max:30', 'unique:users'],
            'number' => ['required', 'digits:11', 'unique:users'],
            'password' => ['required', 'min:8', 'same:confirmPassword'],
            'confirmPassword' => ['required', 'min:8', 'same:password'],
        ], [
            'fName.required' => 'First name is required',
            'fName.string' => 'First name must be string',
            'fName.max' => 'First name must be less than 15 characters',
            'fName.regex' => 'First name must be alphabetic',
            'lName.required' => 'Last name is required',
            'lName.string' => 'Last name must be string',
            'lName.max' => 'Last name must be less than 15 characters',
            'lName.regex' => 'Last name must be alphabetic',
            'email.required' => 'Email is required',
            'email.email' => 'Email must be valid',
            'email.max' => 'Email must be less than 30 characters',
            'email.unique' => 'Email already exists',
            'number.required' => 'Number is required',
            'number.digits' => 'Number must be 11 digits',
            'number.unique' => 'Number already exists',
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 8 characters',
            // 'password.confirmed' => 'Password confirmation does not match',
            'password.same' => 'Password confirmation does not match',
            'confirmPassword.required' => 'Confirm password is required',
            'confirmPassword.min' => 'Confirm password must be at least 8 characters',
            // 'confirmPassword.confirmed' => 'Confirm password does not match',
            'confirmPassword.same' => 'Confirm password does not match',

        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $mailData)
    {
        // $OTP = rand(123456, 999999);
        // Session::put('otp', $OTP);
        // Session::put('otp_time', now()->addMinutes(15));

        // $mailData['OTP'] = $OTP;
        // Mail::to($data['email'])->send(new Mailer($mailData, 'template.otp', 'OTP (One Time Password)'));

        // return User::create([
        //     // 'name' => $data['name'],
        //     'fName' => $data['fName'],
        //     'lName' => $data['lName'],
        //     'email' => $data['email'],
        //     'number' => $data['number'],
        //     'password' => Hash::make($data['password'])
        // ]);


        // Create the user
        $user = User::create([
            'fName' => $mailData['fName'],
            'lName' => $mailData['lName'],
            'email' => $mailData['email'],
            'number' => $mailData['number'],
            'password' => Hash::make($mailData['password'])
        ]);

        // Generate OTP
        $otp = rand(123456, 999999);
        Session::put('otp', $otp);
        Session::put('otp_time', now()->addMinutes(15));
        Session::put('email', $mailData['email']);

        $Data['OTP'] = $otp;
        // dd($mailData);
        Mail::to($mailData['email'])->send(new Mailer($Data, 'template.otp', 'OTP (One Time Password)'));
        // dd($data);
        // Send OTP to the user via email
        // Redirect to the OTP page
        // return redirect()->route('otp.page');
        // return redirect()->route('otp', compact('mailData'));
        // return redirect()->route('otp')->with(compact('mailData'));
        return $user;
    }
}
