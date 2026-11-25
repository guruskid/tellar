<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;
use App\Mail\Mailer;
use App\Models\Airtimeprice;
use App\Models\CryptoVa;
use App\Models\Cryptowallet;
use App\Models\Wallet;
use App\Models\Dataprice;
use App\Models\Electricity;
use App\Models\TatumCryptoAlert;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Crypt;
use App\Models\Slider;
use App\Services\ServiceAvailabilityService;

class Index extends Controller
{

    public function index()
    {
        // Cache the results for 60 minutes to reduce database load
        $dataprice = Cache::remember('dataprice', 60, function () {
            return Dataprice::all()->sortBy('price');
        });

        $airtimeprice = Cache::remember('airtimeprice', 60, function () {
            return Airtimeprice::all();
        });

        $electric = Cache::remember('electricity', 60, function () {
            return Electricity::all();
        });

        $airtimeslider = Slider::where('section', 'airtime')->where('status', 'active')->get();
        $dataslider = Slider::where('section', 'data')->where('status', 'active')->get();
        $electricslider = Slider::where('section', 'electricity')->where('status', 'active')->get();
        $serviceAvailability = app(ServiceAvailabilityService::class)->summary();
        $savedPurchase = session()->pull('saved_purchase');
        if ($savedPurchase && Auth::check()) {
            $savedPurchase['email'] = Auth::user()->email;
        }

        // Check if the user is authenticated
        if (Auth::check()) {
            // Retrieve the authenticated user
            $user = Auth::user();

            // Check if the user exists and their status is active
            if ($user && $user->status === 'active') {
                // User is active, proceed to the index view
                return view('index', compact('dataprice', 'airtimeprice', 'electric', 'dataslider', 'airtimeslider', 'electricslider', 'serviceAvailability', 'savedPurchase'));
            } else {
                return view('auth.reg-otp');
            }
        } else {
            // User is not authenticated, proceed to the index view
            return view('index', compact('dataprice', 'airtimeprice', 'electric', 'dataslider', 'airtimeslider', 'electricslider', 'serviceAvailability', 'savedPurchase'));
        }
    }

    public function getPrice(Request $request)
    {
        if ($request->ajax()) {
            $productCode = $request->input('productCode');
            $serviceId = $request->input('service_id');

            // Determine the price based on the user's role
            $column = (Auth::check() && Auth::user()->isAgent()) ? 'agentPrice' : 'price';
            $price = Dataprice::where('productCode', $productCode)->where('service_id', $serviceId)->value($column);

            return Response::json(['price' => $price, 'productCode' => $productCode, 'serviceId' => $serviceId]);
        }
    }


    public function viewOtp()
    {

        return view('auth.reg-otp');
    }

    // public function generateDepositAddress($accountId)
    // {
    //     $url = config('services.tatum.url') . "/offchain/account/{$accountId}/address";

    //     $client = new Client();
    //     $response = $client->post($url, [
    //         'headers' => [
    //             'x-api-key' => config('services.tatum.api_key'),
    //             'Content-Type' => 'application/json',
    //         ]
    //     ]);

    //     return json_decode($response->getBody(), true);
    // }

    // public function createWebhook($currency, $accountId)
    // {
    //     $url = config('services.tatum.url') . '/subscription';

    //     $client = new Client();
    //     $response = $client->post($url, [
    //         'headers' => [
    //             'x-api-key' => config('services.tatum.api_key'),
    //             'Content-Type' => 'application/json',
    //         ],
    //         'json' => [
    //             'type' => 'ACCOUNT_INCOMING_BLOCKCHAIN_TRANSACTION',
    //             'attr' => [
    //                 'id' => $accountId,
    //                 'url' => config('app.url') . '/handle-transaction'
    //             ]
    //         ]
    //     ]);

    //     return json_decode($response->getBody(), true);
    // }

    public function otpReg(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ], [
            'otp.required' => 'OTP is required',
            'otp.digits' => 'OTP must be 6 digits',
        ]);

        if (Session::get('otp_purpose') !== 'email_verification'
            || ! Session::get('otp_user_id')
            || ! Session::get('email')) {
            return redirect()->route('signup')->with('error', 'Request a new verification code to continue.');
        }

        $user = User::whereKey(Session::get('otp_user_id'))
            ->where('email', Session::get('email'))
            ->first();
        if (! $user) {
            Session::forget(['otp', 'otp_time', 'email', 'otp_user_id', 'otp_purpose']);

            return redirect()->route('signup')->with('error', 'This account is no longer available.');
        }

        if ((string) Session::get('otp') !== (string) $request->input('otp')) {
            return redirect()->back()->with('error', 'Invalid OTP. Please try again.');
        }

        if (! Session::get('otp_time') || now()->greaterThan(Session::get('otp_time'))) {
            try {
                $this->sendEmailVerificationCode($user);
            } catch (\Throwable $exception) {
                Log::error('Expired web verification code could not be resent', [
                    'user_id' => $user->id,
                    'exception' => $exception::class,
                ]);

                return redirect()->back()->with('error', 'Your code expired and we could not send another one. Please try again.');
            }

            return redirect()->back()->with('error', 'OTP has expired. A new one has been sent to your email.');
        }

        if ($user->email_verified_at === null || $user->status !== 'active') {
            do {
                $referral = strtoupper(Str::random(6));
            } while (User::where('referral', $referral)->exists());

            $user->forceFill([
                'status' => 'active',
                'email_verified_at' => now(),
                'referral' => $user->referral ?: $referral,
            ])->save();
        }

        Wallet::firstOrCreate(['user_id' => $user->id], [
            'current_balance' => 0,
            'previous_balance' => 0,
            'first_deposit' => 0,
            'last_deposit' => 0,
            'last_withdrawal' => 0,
            'total_deposits' => 0,
            'total_withdrawals' => 0,
            'total_earnings' => 0,
            'total_balance' => 0,
        ]);

        Session::forget(['otp', 'otp_time', 'email', 'otp_user_id', 'otp_purpose']);

        return redirect()->route('signin')->with('success', 'Account activated. Sign in to continue.');
    }

    public function resendOTP(Request $request)
    {
        if (Session::get('otp_purpose') !== 'email_verification') {
            return redirect()->route('signup')->with('error', 'Start verification before requesting a new code.');
        }

        $user = User::whereKey(Session::get('otp_user_id'))
            ->where('email', Session::get('email'))
            ->first();
        if (! $user || ($user->status === 'active' && $user->email_verified_at !== null)) {
            return redirect()->route('signin')->with('info', 'This account is already active. Sign in to continue.');
        }

        try {
            $this->sendEmailVerificationCode($user);
        } catch (\Throwable $exception) {
            Log::error('Web email verification resend failed', [
                'user_id' => $user->id,
                'exception' => $exception::class,
            ]);

            return redirect()->back()->with('error', 'We could not send your verification code. Please try again.');
        }

        return redirect()->back()->with('success', 'A new verification code has been sent to your email.');
    }

    private function sendEmailVerificationCode(User $user): void
    {
        $otp = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes(15);

        Session::put([
            'otp' => $otp,
            'otp_time' => $expiresAt,
            'email' => $user->email,
            'otp_user_id' => $user->id,
            'otp_purpose' => 'email_verification',
        ]);

        Mail::to($user->email)->send(new Mailer([
            'OTP' => $otp,
            'fName' => $user->fName,
            'lName' => $user->lName,
        ], 'template.otp', 'Your Tellar verification code'));
    }
}
