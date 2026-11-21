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
            'otp' => 'required|numeric',
        ], [
            'otp.required' => 'OTP is required',
            'otp.numeric' => 'OTP must be a number',
        ]);

        $enteredOTP = $request->input('otp');
        $storedOTP = Session::get('otp');
        $storeTime = Session::get('otp_time');

        // Check if OTP is correct
        if ($enteredOTP == $storedOTP) {
            if ($storeTime > now()) {
                $userEmail = Session::get('email');
                // Update user's status and set email_verified_at
                User::where('email', $userEmail)->update([
                    'status' => 'active',
                    'email_verified_at' => now(),
                    'referral' => Str::random(6),
                ]);

                // $cryptoVA = CryptoVa::where('user_id', Auth::user()->id)->first();

                // $BTC = $this->generateDepositAddress($cryptoVA->BTC_identityId);
                // $ETH = $this->generateDepositAddress($cryptoVA->ETH_identityId);
                // $USDT = $this->generateDepositAddress($cryptoVA->USDT_identityId);
                // $BNB = $this->generateDepositAddress($cryptoVA->BNB_identityId);

                // Cryptowallet::create([
                //     'user_id' => Auth::user()->id,
                //     'BTC' => $BTC['address'],
                //     'BTC_derivationKey' => $BTC['derivationKey'],
                //     'ETH' => $ETH['address'],
                //     'ETH_derivationKey' => $ETH['derivationKey'],
                //     'USDT' => $USDT['address'],
                //     'USDT_derivationKey' => $USDT['derivationKey'],
                //     'BNB' => $BNB['address'],
                //     'BNB_derivationKey' => $BNB['derivationKey'],
                // ]);

                // $BTCNotification = $this->createWebhook('BTC', $cryptoVA->BTC_identityId);
                // $ETHNotification = $this->createWebhook('ETH', $cryptoVA->ETH_identityId);
                // $USDTNotification = $this->createWebhook('USDT', $cryptoVA->USDT_identityId);
                // $BNBNotification = $this->createWebhook('BNB', $cryptoVA->BNB_identityId);

                // TatumCryptoAlert::create([
                //     'user_id' => Auth::user()->id,
                //     'BTC_notification_id' => $BTCNotification['id'],
                //     'ETH_notification_id' => $ETHNotification['id'],
                //     'USDT_notification_id' => $USDTNotification['id'],
                //     'BNB_notification_id' => $BNBNotification['id'],
                // ]);


                // Check if the user already has a wallet
                $user = User::where('email', $userEmail)->first();
                $wallet = $user->wallet;

                // If the user doesn't have a wallet, create a new one
                if (!$wallet) {
                    $wallet = new Wallet();
                    $wallet->user_id = $user->id;
                    $wallet->current_balance = 0;
                    $wallet->previous_balance = 0;
                    $wallet->first_deposit = 0;
                    $wallet->last_deposit = 0;
                    $wallet->last_withdrawal = 0;
                    $wallet->total_deposits = 0;
                    $wallet->total_withdrawals = 0;
                    $wallet->total_earnings = 0;
                    $wallet->total_balance = 0;
                    $wallet->save();
                }

                // Clear OTP session
                $request->session()->forget('otp');
                $request->session()->forget('otp_time');

                // Redirect to dashboard or wherever you want
                return redirect()->route('home');
            } else {
                // Regenerate OTP and send it to the user's email
                $otp = rand(123456, 999999);
                Session::put('otp', $otp);
                Session::put('otp_time', now()->addMinutes(15));

                $userEmail = Session::get('email');
                Session::put('email', $userEmail);

                // $mailData['OTP'] = $otp;

                $mailData = [
                    'OTP' => $otp,
                ];

                Mail::to($userEmail)->send(new Mailer($mailData, 'template.otp', 'OTP (One Time Password)'));

                return redirect()->back()->with('error', 'OTP has expired. A new one has been sent to your email.');
            }
        } else {
            // Redirect back with error message
            return redirect()->back()->with('error', 'Invalid OTP. Please try again.');
        }
    }

    public function resendOTP(Request $request)
    {
        // Regenerate OTP and send it to the user's email
        $otp = rand(123456, 999999);
        Session::put('otp', $otp);
        Session::put('otp_time', now()->addMinutes(15));

        $userEmail = Auth::user()->email;
        Session::put('email', $userEmail);

        // $mailData['OTP'] = $otp;
        $mailData = [
            'OTP' => $otp,
            'fName' => Auth::user()->fName,
            'lName' => Auth::user()->lName,
        ];
        Mail::to($userEmail)->send(new Mailer($mailData, 'template.otp', 'OTP (One Time Password)'));

        return redirect()->back()->with('success', 'OTP requested. A new one has been sent to your email.');
    }
}
