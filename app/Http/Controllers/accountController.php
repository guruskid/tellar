<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\WhatsAppService;

class accountController extends Controller
{
    public function account()
    {
        // Check if user is authenticated
        if (Auth::check()) {
            $user = Auth::user();

            // Check if user status is inactive
            if ($user->status == 'inactive') {
                // Redirect to the OTP page or wherever appropriate
                return redirect()->route('viewing')->with('error', 'Your account is inactive. Please verify your email to activate your account.');
            } elseif ($user->whatsappNumber == null && $user->is_whatsapp_verified == null) {
                // Redirect to the OTP page or wherever appropriate
                // return redirect()->route('viewing')->with('error', 'Your account has been suspended. Please contact support for more information.');
                return redirect()->route('whatsapp')->with('error', 'Please verify your whatsapp number to activate your account.');
            }

            // Retrieve wallet data
            $walletData = $user->wallet;

            // View transactions
            $transactions = $user->transactions;

            // Transactions Count
            $type = ['Data Top Up', 'MTN Data Top Up', 'GLO Data Top Up', 'Airtel Data Top Up', '9 Mobile Data Top Up', 'Airtime Top Up', 'MTN Airtime Top Up', 'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up'];
            $transactionsCount = Transaction::whereIn('type', $type)->count();

            // Retrieve Transactions associated with the user
            if (filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                // If it's an email address, retrieve Transactions by email
                $transactions = Transaction::where('email', $user->email)->orderBy('created_at', 'desc')->get();
            } else {
                // If it's not an email address, retrieve Transactions by user ID
                $transactions = Transaction::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
            }

            return view('account.index', compact('walletData', 'transactions', 'transactionsCount'));
        } else {
            // User not authenticated, redirect to login or handle as needed
            return redirect()->route('login')->with('error', 'Please log in to access your account.');
        }
    }

    public function accountProfile()
    {
        return view('account.profile');
    }

    public function accountFavorite()
    {
        return view('account.favorites');
    }

    public function accountHistory()
    {
        $transactions = Auth::user()->transactions->sortByDesc('created_at');
        return view('account.history', compact('transactions'));
    }

    // public function uniqueAccount(Request $request)
    // {
    //     $user = User::where('email', Auth::user()->email)->first();

    //     // Check if the user exists
    //     if (!$user) {
    //         return redirect('/account')->with('error', 'User not found');
    //     }

    //     $transaction = Transaction::where('email', $user->email)->first();

    //     if (!$transaction) {
    //         $url = env('PAYSTACK_PAYMENT_URL') . "/customer";
    //         $authorization = "Bearer " . env('PAYSTACK_SECRET_KEY');
    //         $contentType = "application/json";

    //         $createData = [
    //             "email" => $user->email,
    //             "first_name" => $user->fName,
    //             "last_name" => $user->lName,
    //             "phone" => $user->phone,
    //         ];

    //         try {
    //             $createResponse = Http::withHeaders([
    //                 'Authorization' => $authorization,
    //                 'Content-Type' => $contentType,
    //             ])->post($url, $createData);

    //             $createResponseData = $createResponse->json();

    //             // Check if the creation was successful
    //             if ($createResponse->successful() && $createResponseData['status'] == true) {
    //                 $customer = $createResponseData['data']['customer_code'];
    //             } else {
    //                 return redirect('/account')->with('error', 'Failed to create customer');
    //             }
    //         } catch (\Exception $e) {
    //             return redirect('/account')->with('error', 'Failed to create customer: ' . $e->getMessage());
    //         }
    //     } else {
    //         $customer = $transaction->customer;
    //     }

    //     $url = env('PAYSTACK_PAYMENT_URL') . "/customer/{$customer}";
    //     $authorization = "Bearer " . env('PAYSTACK_SECRET_KEY');
    //     $contentType = "application/json";

    //     try {
    //         $response = Http::withHeaders([
    //             'Authorization' => $authorization,
    //         ])->get($url);

    //         $responseData = $response->json();

    //         if (!$response->successful() || !$responseData['status']) {
    //             return redirect('/account')->with('error', 'Failed to retrieve customer data');
    //         }

    //         if ($responseData['data']['first_name'] === null && $responseData['data']['last_name'] === null) {
    //             // Update customer details
    //             $data = [
    //                 'first_name' => $user->fName,
    //                 'last_name' => $user->lName,
    //             ];

    //             $response = Http::withHeaders([
    //                 'Authorization' => $authorization,
    //                 'Content-Type' => $contentType,
    //             ])->put($url, $data);

    //             $dataUpdate = $response->json();

    //             if (!$response->successful() || !$dataUpdate['status']) {
    //                 return redirect('/account')->with('error', 'Failed to update customer data');
    //             }
    //         }
    //     } catch (\Exception $e) {
    //         return redirect('/account')->with('error', 'An error occurred: ' . $e->getMessage());
    //     }

    //     // If everything is successful, create the virtual account
    //     $virtualurl = env('PAYSTACK_PAYMENT_URL') . "/dedicated_account";
    //     $virtualdata = [
    //         'customer' => $customer,
    //         'preferred_bank' => env('PAYSTACK_BANK'),
    //     ];

    //     $response = Http::withHeaders([
    //         'Authorization' => $authorization,
    //         'Content-Type' => $contentType,
    //     ])->post($virtualurl, $virtualdata);

    //     $virtualAccount = $response->json();

    //     if (!$response->successful()) {
    //         return redirect('/account')->with('error', 'Failed to create virtual account');
    //     }

    //     // Save the account record
    //     Account::updateOrCreate(
    //         ['user_id' => $user->id],
    //         [
    //             'email' => $user->email,
    //             'bank_name' => $virtualAccount['data']['bank']['name'],
    //             'account_number' => $virtualAccount['data']['account_number'],
    //             'account_name' => $virtualAccount['data']['account_name'],
    //             'customer' => $customer,
    //         ]
    //     );

    //     return redirect('/account')->with('success', 'Account created successfully');
    // }

    public function uniqueAccount(Request $request)
    {
        try {
            // Validate request
            $request->validate([
                // Add necessary validation rules here
            ]);

            // Retrieve authenticated user
            $user = Auth::user();

            // Check if the user exists
            if (!$user) {
                return redirect('/account')->with('error', 'User not found');
            }

            // Check if the user already has a transaction
            $transaction = Transaction::where('email', $user->email)->first();

            // If no transaction exists, create a new customer
            if (!$transaction) {
                $customer = $this->createCustomer($user);
            } else {
                $customer = $transaction->customer;
            }

            // Retrieve or update customer details
            $this->updateCustomerDetails($customer, $user);

            // Create a virtual account
            $virtualAccount = $this->createVirtualAccount($customer);

            // Save the account record
            Account::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'email' => $user->email,
                    'bank_name' => $virtualAccount['data']['bank']['name'],
                    'account_number' => $virtualAccount['data']['account_number'],
                    'account_name' => $virtualAccount['data']['account_name'],
                    'customer' => $customer,
                ]
            );

            return redirect('/account')->with('success', 'Account created successfully');
        } catch (\Exception $e) {
            return redirect('/account')->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    private function createCustomer($user)
    {
        $url = env('PAYSTACK_PAYMENT_URL') . "/customer";
        $authorization = "Bearer " . env('PAYSTACK_SECRET_KEY');
        $contentType = "application/json";

        $createData = [
            "email" => $user->email,
            "first_name" => $user->fName,
            "last_name" => $user->lName,
            "phone" => $user->phone,
        ];

        $createResponse = Http::withHeaders([
            'Authorization' => $authorization,
            'Content-Type' => $contentType,
        ])->post($url, $createData);

        $createResponseData = $createResponse->json();

        if ($createResponse->successful() && $createResponseData['status'] == true) {
            return $createResponseData['data']['customer_code'];
        } else {
            throw new \Exception('Failed to create customer');
        }
    }

    private function updateCustomerDetails($customer, $user)
    {
        $url = env('PAYSTACK_PAYMENT_URL') . "/customer/{$customer}";
        $authorization = "Bearer " . env('PAYSTACK_SECRET_KEY');
        $contentType = "application/json";

        $response = Http::withHeaders([
            'Authorization' => $authorization,
        ])->get($url);

        $responseData = $response->json();

        if ($response->successful() && $responseData['status']) {
            if ($responseData['data']['first_name'] === null && $responseData['data']['last_name'] === null) {
                $data = [
                    'first_name' => $user->fName,
                    'last_name' => $user->lName,
                ];

                $response = Http::withHeaders([
                    'Authorization' => $authorization,
                    'Content-Type' => $contentType,
                ])->put($url, $data);

                $dataUpdate = $response->json();

                if (!$response->successful() || !$dataUpdate['status']) {
                    throw new \Exception('Failed to update customer data');
                }
            }
        } else {
            throw new \Exception('Failed to retrieve customer data');
        }
    }

    private function createVirtualAccount($customer)
    {
        $virtualurl = env('PAYSTACK_PAYMENT_URL') . "/dedicated_account";
        $virtualdata = [
            'customer' => $customer,
            'preferred_bank' => env('PAYSTACK_BANK'),
        ];

        $authorization = "Bearer " . env('PAYSTACK_SECRET_KEY');
        $contentType = "application/json";

        $response = Http::withHeaders([
            'Authorization' => $authorization,
            'Content-Type' => $contentType,
        ])->post($virtualurl, $virtualdata);

        $virtualAccount = $response->json();

        if (!$response->successful()) {
            throw new \Exception('Failed to create virtual account');
        }

        return $virtualAccount;
    }


    public function whatsapp()
    {
        return view('account.whatsapp');
    }

    public function whatsappOtp()
    {
        return view('account.whatsappOtp');
    }

    public function whatsappOtpHandle(Request $request)
    {
        $whatsAppService = app(WhatsAppService::class);

        $request->validate([
            'otp' => 'required|digits:6',
        ], [
            'otp.required' => 'OTP is required',
            'otp.digits' => 'OTP must be 6 digits',
        ]);

        $otp = $request->input('otp');

        if ($otp == session()->get('otp')) {
            $user = Auth::user();
            $user->whatsappNumber = session()->get('number');
            $user->is_whatsapp_verified = now(); // Set to current date/time
            $user->save();

            $message = "
Hi there,

Welcome back to *Tellar*! 🎉

Congratulations on verifying your WhatsApp number! You can now perform transactions seamlessly while chatting with us, without any hassle.

Just say *Hello* to get started.

Stay online without overspending – Tellar's cheap data plans have got you covered! 📱💸
";


            $whatsAppService->whatsApp(session()->get('number'), $message);

            session()->forget('otp', 'number', 'otp_time');

            return redirect('/account')->with('success', 'Whatsapp number verified successfully');
            // return redirect('/account')->with('success', 'OTP verified successfully');
        }
    }
}
