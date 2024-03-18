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

        if (Auth::user()) {
            // Retrieve wallet data
            $walletData = Auth::user()->wallet;

            // View transactions
            $transactions = Auth::user()->transactions;

            // Retrieve payments associated with the user
            if (filter_var(Auth::user()->email, FILTER_VALIDATE_EMAIL)) {
                // If it's an email address, retrieve payments by email
                $payments = Payment::where('email', Auth::user()->email)->get();
            } else {
                // If it's not an email address, retrieve payments by user ID
                $payments = Payment::where('user_id', Auth::user()->id)->get();
            }

            return view('account.index', compact('walletData', 'transactions', 'payments'));
        }
        // else {
        //     // User not found, return error message
        //     $message = "User not found!";
        //     return view('your.error.view', compact('message'));
        // }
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
