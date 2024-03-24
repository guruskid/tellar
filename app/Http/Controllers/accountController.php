<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\User;
use App\Models\Transaction;

use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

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
            }

            // Retrieve wallet data
            $walletData = $user->wallet;

            // View transactions
            $transactions = $user->transactions;

            // Retrieve Transactions associated with the user
            if (filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                // If it's an email address, retrieve Transactions by email
                $Transactions = Transaction::where('email', $user->email)->get();
            } else {
                // If it's not an email address, retrieve Transactions by user ID
                $Transactions = Transaction::where('user_id', $user->id)->get();
            }

            return view('account.index', compact('walletData', 'transactions', 'Transactions'));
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
        return view('account.history');
    }
    
    public function uniqueAccount(Request $request)
    {
        $user = User::where('email', Auth::user()->email)->first();

        // Check if the user exists
        if (!$user) {
            return redirect('/account')->with('error', 'User not found');
        }

        $transaction = Transaction::where('email', $user->email)->first();

        if (!$transaction) {
            $url = env('PAYSTACK_PAYMENT_URL') . "/customer";
            $authorization = "Bearer " . env('PAYSTACK_SECRET_KEY');
            $contentType = "application/json";

            $createData = [
                "email" => $user->email,
                "first_name" => $user->fName,
                "last_name" => $user->lName,
                "phone" => $user->phone,
            ];

            try {
                $createResponse = Http::withHeaders([
                    'Authorization' => $authorization,
                    'Content-Type' => $contentType,
                ])->post($url, $createData);

                $createResponseData = $createResponse->json();

                // Check if the creation was successful
                if ($createResponse->successful() && $createResponseData['status'] == true) {
                    $customer = $createResponseData['data']['customer_code'];
                } else {
                    return redirect('/account')->with('error', 'Failed to create customer');
                }
            } catch (\Exception $e) {
                return redirect('/account')->with('error', 'Failed to create customer: ' . $e->getMessage());
            }
        } else {
            $customer = $transaction->customer;
        }

        $url = env('PAYSTACK_PAYMENT_URL') . "/customer/{$customer}";
        $authorization = "Bearer " . env('PAYSTACK_SECRET_KEY');
        $contentType = "application/json";

        try {
            $response = Http::withHeaders([
                'Authorization' => $authorization,
            ])->get($url);

            $responseData = $response->json();

            if (!$response->successful() || !$responseData['status']) {
                return redirect('/account')->with('error', 'Failed to retrieve customer data');
            }

            if ($responseData['data']['first_name'] === null && $responseData['data']['last_name'] === null) {
                // Update customer details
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
                    return redirect('/account')->with('error', 'Failed to update customer data');
                }
            }
        } catch (\Exception $e) {
            return redirect('/account')->with('error', 'An error occurred: ' . $e->getMessage());
        }

        // If everything is successful, create the virtual account
        $virtualurl = env('PAYSTACK_PAYMENT_URL') . "/dedicated_account";
        $virtualdata = [
            'customer' => $customer,
            'preferred_bank' => 'wema-bank'
        ];

        $response = Http::withHeaders([
            'Authorization' => $authorization,
            'Content-Type' => $contentType,
        ])->post($virtualurl, $virtualdata);

        $virtualAccount = $response->json();

        if (!$response->successful()) {
            return redirect('/account')->with('error', 'Failed to create virtual account');
        }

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
    }
}
