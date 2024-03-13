<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class accountController extends Controller
{
    public function account()
    {
        $user = Auth::user();

        // Access the wallet data
        $walletData = $user->wallet;

        return view('account.index', compact('walletData'));

        // return view('account.index');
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
