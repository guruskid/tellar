<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class accountController extends Controller
{
    public function account()
    {
        return view('account.index');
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
