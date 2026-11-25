<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\Mailer;
use App\Models\Campus;
use App\Models\CryptoVa;
use App\Models\Custodial;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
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

    private ?int $registrationOtp = null;

    private mixed $registrationOtpTime = null;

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

    public function showReferralForm($referral)
    {
        // Check if the referral code is valid
        $referrer = User::where('referral', $referral)->first();

        if ($referrer) {
            // If valid, pass the referral code to the registration form view
            return view('auth.signup', ['referralCode' => $referral]);
        }

        // If the referral code is not valid, proceed with normal registration
        return view('auth.signup');
    }

    protected function registered(Request $request, $user)
    {
        Auth::logout();

        return redirect()->route('viewing')->with(
            'success',
            'A verification code has been sent to your email. Enter it to activate your account.'
        );
    }

    public function campus()
    {
        return view('auth.campus');
    }

    public function campusApplication()
    {
        return view('auth.campus-apply');
    }

    public function storeCampus(Request $request)
    {
        // dd(request()->all());
        $request->validate([
            'first_name' => ['required', 'string', 'max:15', 'regex:/^[a-zA-Z]+$/u'],
            'last_name' => ['required', 'string', 'max:15', 'regex:/^[a-zA-Z]+$/u'],
            'email' => ['required', 'email', 'max:30', 'unique:campuses,email'],
            'phone' => ['required', 'digits:11', 'unique:campuses,phone'],
            'university' => ['required'],
            'year_of_study' => ['required'],
            'matriculation_number' => ['required', 'unique:campuses,matriculation_number'],
            'motivation' => ['required'],
        ], [
            'first_name.required' => 'First name is required',
            'first_name.string' => 'First name must be string',
            'first_name.max' => 'First name must be less than 15 characters',
            'first_name.regex' => 'First name must only contain letters',
            'last_name.required' => 'Last name is required',
            'last_name.string' => 'Last name must be string',
            'last_name.max' => 'Last name must be less than 15 characters',
            'email.required' => 'Email is required',
            'email.email' => 'Email must be a valid email address',
            'email.max' => 'Email must be less than 30 characters',
            'email.unique' => 'Email is already registered',
            'phone.required' => 'Phone number is required',
            'phone.digits' => 'Phone number must be 11 digits',
            'phone.unique' => 'Phone number is already registered',
            'university.required' => 'University is required',
            'year_of_study.required' => 'Year of study is required',
            'matriculation_number.required' => 'Matriculation number is required',
            'matriculation_number.unique' => 'Matriculation number is already registered',
            'motivation.required' => 'Motivation is required',
        ]);

        // Handle file upload (if any)
        $studentIdPath = null;
        if ($request->hasFile('student_id')) {
            $studentIdPath = $request->file('student_id')->store('student_ids', 'public'); // Store in the public disk
        }

        Campus::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'university' => $request->university,
            'year_of_study' => $request->year_of_study,
            'matriculation_number' => $request->matriculation_number,
            'student_id' => $studentIdPath,
            'motivation' => $request->motivation,
        ]);

        return response()->json([
            'success' => true,
            'redirect_url' => route('success.campus'),
        ]);
    }

    public function campus_Success()
    {
        return view('campusregsuccess');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $mailData)
    {
        $mailData['email'] = isset($mailData['email']) && is_string($mailData['email'])
            ? strtolower(trim($mailData['email']))
            : ($mailData['email'] ?? null);
        $mailData['number'] = isset($mailData['number']) && is_string($mailData['number'])
            ? trim($mailData['number'])
            : ($mailData['number'] ?? null);
        $mailData['referral_code'] = isset($mailData['referral_code']) && is_string($mailData['referral_code'])
            ? strtoupper(trim($mailData['referral_code']))
            : ($mailData['referral_code'] ?? null);

        return Validator::make($mailData, [
            'fName' => ['required', 'string', 'max:15', 'regex:/^[a-zA-Z]+$/u'],
            'lName' => ['required', 'string', 'max:15', 'regex:/^[a-zA-Z]+$/u'],
            'email' => ['required', 'email', 'max:191', 'unique:users,email'],
            'number' => ['required', 'digits:11', 'unique:users'],
            'password' => ['required', 'min:8', 'same:confirmPassword'],
            'confirmPassword' => ['required', 'min:8', 'same:password'],
            'referral_code' => ['nullable', 'exists:users,referral'],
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
     * @return User
     */

    // public function createAccount($currency, $xpub, $user)
    // {

    //     $url = config('services.tatum.url') . '/ledger/account';
    //     $client = new Client();

    //     try {
    //         $response = $client->post($url, [
    //             'headers' => [
    //                 'x-api-key' => config('services.tatum.api_key'),
    //                 'Content-Type' => 'application/json',
    //             ],
    //             'json' => [
    //                 'currency' => $currency,
    //                 'xpub' => $xpub,
    //                 'customer' => [
    //                     'externalId' => $user,
    //                     'customerCountry' => 'NG',
    //                     'providerCountry' => 'NG'
    //                 ],
    //                 'accountingCurrency' => 'NGN',
    //                 'type' => 'CASH' // Make sure this field is expected by the API
    //             ]
    //         ]);

    //         return json_decode($response->getBody(), true);
    //     } catch (RequestException $e) {
    //         if ($e->hasResponse()) {
    //             $responseBody = $e->getResponse()->getBody()->getContents();
    //             // Log the response or return it to understand the error
    //             return 'Request Error: ' . $responseBody;
    //         }
    //         return 'Request Exception: ' . $e->getMessage();
    //     }
    // }
    protected function create(array $mailData)
    {
        $mailData['email'] = strtolower(trim($mailData['email']));
        $mailData['number'] = trim($mailData['number']);
        // $referralCode = isset($mailData['referral_code']) ? $mailData['referral_code'] : null;
        $referralCode = isset($mailData['referral_code'])
            ? strtoupper(trim($mailData['referral_code']))
            : null;

        // Create the user
        $user = User::create([
            'fName' => $mailData['fName'],
            'lName' => $mailData['lName'],
            'email' => $mailData['email'],
            'number' => $mailData['number'],
            'password' => Hash::make($mailData['password']),
            'referred_by' => $referralCode,
        ]);

        // // Read from database
        // $custodial = Custodial::first();

        // $externalId = $user->fName . $user->id;

        // // Create BTC Account
        // $bitcoinVA = $this->createAccount('BTC', $custodial->btc_xpub, $externalId);
        // $ethereumVA = $this->createAccount('ETH', $custodial->eth_xpub, $externalId);
        // $usdtVA = $this->createAccount('USDT', $custodial->usdt_xpub, $externalId);
        // $binanceVA = $this->createAccount('BNB', $custodial->bnb_address, $externalId);

        // // Create Crypto Virtual Account for each currency
        // CryptoVa::create([
        //     'user_id' => $user->id,
        //     'customerId' => $bitcoinVA['customerId'],
        //     'BTC_Currency' => $bitcoinVA['currency'],
        //     'BTC_identityId' => $bitcoinVA['id'],
        //     'BTC_xpub' => $bitcoinVA['xpub'],
        //     'ETH_Currency' => $ethereumVA['currency'],
        //     'ETH_identityId' => $ethereumVA['id'],
        //     'ETH_xpub' => $ethereumVA['xpub'],
        //     'USDT_Currency' => $usdtVA['currency'],
        //     'USDT_identityId' => $usdtVA['id'],
        //     'USDT_xpub' => $usdtVA['xpub'],
        //     'BNB_Currency' => $binanceVA['currency'],
        //     'BNB_identityId' => $binanceVA['id'],
        //     'BNB_xpub' => $binanceVA['xpub'],

        // ]);

        // Increment referral count for referrer
        if ($referralCode) {
            $referrer = User::where('referral', $referralCode)->first();
            if ($referrer) {
                $referrer->increment('referral_count');
            }
        }

        // Generate OTP
        $otp = rand(123456, 999999);
        $otpTime = now()->addMinutes(15);
        $this->registrationOtp = $otp;
        $this->registrationOtpTime = $otpTime;

        Session::put('otp', $otp);
        Session::put('otp_time', $otpTime);
        Session::put('email', $mailData['email']);
        Session::put('otp_user_id', $user->id);
        Session::put('otp_purpose', 'email_verification');

        $Data = [
            'OTP' => $otp,
            'fName' => $mailData['fName'],
            'lName' => $mailData['lName'],
        ];
        Mail::to($mailData['email'])->send(new Mailer($Data, 'template.otp', 'OTP (One Time Password)'));

        // Flash success message to the session
        session()->flash('success', 'A One Time Password (OTP) has been sent to your email. Please check your email and use the OTP to verify your account.');

        return $user;
    }

    /**
     * API Registration (without breaking web).
     */
    public function apiRegister(Request $request)
    {
        $validator = $this->validator($request->all());

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = $this->create($request->all());

        // Reuse the OTP that was generated and emailed by create().
        $otp = $this->registrationOtp;
        $otp_time = $this->registrationOtpTime;

        if ($otp === null || $otp_time === null) {
            return response()->json([
                'success' => false,
                'message' => 'Could not create a verification code. Please try again.',
            ], 500);
        }

        $payload = Crypt::encryptString(json_encode([
            'id' => Crypt::encryptString((string) $user->id),
            'otp' => $otp,
            'otp_time' => $otp_time,
            'purpose' => 'registration',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully',
            'user' => $user,
            'payload' => $payload,
        ], 201);
    }

    /**
     * API Registration with referral.
     */
    public function registerWithReferral(Request $request, $referral)
    {
        $data = $request->all();
        $data['referral_code'] = $referral;

        $validator = $this->validator($data);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = $this->create($data);

        // Reuse the OTP that was generated and emailed by create().
        $otp = $this->registrationOtp;
        $otp_time = $this->registrationOtpTime;

        if ($otp === null || $otp_time === null) {
            return response()->json([
                'success' => false,
                'message' => 'Could not create a verification code. Please try again.',
            ], 500);
        }

        $payload = Crypt::encryptString(json_encode([
            'id' => Crypt::encryptString((string) $user->id),
            'otp' => $otp,
            'otp_time' => $otp_time,
            'purpose' => 'registration',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'User registered with referral',
            'user' => $user,
            'payload' => $payload,
        ], 201);
    }
}
