<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transaction;
use App\Models\Payment;

use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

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

            // Retrieve payments associated with the user
            if (filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                // If it's an email address, retrieve payments by email
                $payments = Payment::where('email', $user->email)->get();
            } else {
                // If it's not an email address, retrieve payments by user ID
                $payments = Payment::where('user_id', $user->id)->get();
            }

            return view('account.index', compact('walletData', 'transactions', 'payments'));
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
}
