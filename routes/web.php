<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Auth;
use App\Mail\Mailer;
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

// Route::get('/coming', function () {
//     return view('coming');
// });

Route::get('/faq', function () {
    return view('faq');
});

Route::get('/support', function () {
    return view('support');
});

Route::get('/help', function () {
    return view('help');
});
Route::get('/', [Auth::class, 'index'])->name('/');

// Route::any('{query}', function () {
//     return view('coming');
// })->where('query', '.*');

Route::post('signin_save', [Auth::class, 'signin_save'])->name('signinSave');
Route::post('signup_save', [Auth::class, 'signup_save'])->name('signupSave');
Route::post('forget_save', [Auth::class, 'forget_save'])->name('forgetSave');
Route::post('otp_save', [Auth::class, 'otp_save'])->name('otpSave');
Route::get('/status', [Auth::class, 'status'])->name('status');

Route::group(['middleware' => ['AuthCheck']], function () {
    // For Login and Registration Page
    Route::get('/signin', [Auth::class, 'signin'])->name('signin');
    Route::get('/signup', [Auth::class, 'signup'])->name('signup');
    Route::get('/logout', [Auth::class, 'logout'])->name('logout');
    Route::get('/forget ', [Auth::class, 'forget'])->name('forget');
    Route::get('/otp', [Auth::class, 'otp'])->name('otp');
    Route::get('/reset', [Auth::class, 'reset'])->name('reset');

    // For Account 
    Route::get('/account', [Auth::class, 'account'])->name('account');
    Route::get('/profile', [Auth::class, 'profile'])->name('profile');
    Route::get('/favourites', [Auth::class, 'favourites'])->name('favourites');
    Route::get('/history', [Auth::class, 'history'])->name('history');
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



// Route::fallback(function () {
//     return view('404');
// });

// Route::get('/test', function () {
//     // return view('template.otp');
//     $mailData = [
//         "name" => "Bright Robert",
//     ]
// });

Route::get('/test', function () {
    // return view('template.otp');
    $mailData = [
        "name" => "Bright Robert",
    ];

    // Mail::to("configureall@gmail.com")->send(new Otp($mailData));
    // Mail::to("configureall@gmail.com")->send(new Otp($mailData));
    Mail::to('configureall@gmail.com')->send(new Mailer($mailData, 'template.otp', 'SEND OTP'));
});
