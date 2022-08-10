<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth;
use Faker\Guesser\Name;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });
// That is for the default page
Route::get('/', function () {
    return view('index');
});

Route::get('/data', function () {
    return view('data');
});

Route::get('/cabletv', function () {
    return view('cabletv');
});

Route::get('/electricity', function () {
    return view('electricity');
});

Route::get('/pin', function () {
    return view('pin');
});

Route::get('/betting', function () {
    return view('betting');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/faq', function () {
    return view('faq');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/support', function () {
    return view('support');
});

Route::get('/help', function () {
    return view('help');
});

Route::get('/login', [Auth::class, 'login'])->name('login');
Route::get('/signup', [Auth::class, 'signup'])->name('signup');
Route::get('/forget', [Auth::class, 'forget'])->name('forget');
Route::get('/otp', [Auth::class, 'otp'])->name('otp');
Route::get('/reset', [Auth::class, 'reset'])->name('reset');
Route::get('/logout', [Auth::class, 'logout'])->name('logout');
Route::post('/login_save', [Auth::class, 'login_save'])->name('loginSave');
Route::post('/signup_save', [Auth::class, 'signup_save'])->name('signupSave');

Route::get('/status', function () {
    return view('transact.index');
});

Route::get('/recharge-order-summary', function () {
    return view('settle.recharge-order-summary');
});

Route::get('/recharge-payment-success', function () {
    return view('settle.recharge-payment-success');
});

Route::get('/recharge-payment', function () {
    return view('settle.recharge-payment');
});

Route::get('account', function () {
    return view('account.index');
});

Route::get('account/profile', function () {
    return view('account.profile');
});

Route::get('account/favourites', function () {
    return view('account.favourites');
});

Route::get('account/history', function () {
    return view('account.history');
});

Route::fallback(function () {
    return view('404');
});
