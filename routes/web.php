<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use illuminate\Support\Facades\Auth;
// use App\Http\Controllers\Auth;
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
// Route::get('/', [Auth::class, 'index'])->name('/');

// Route::any('{query}', function () {
//     return view('coming');
// })->where('query', '.*');

// Route::post('signin_save', [Auth::class, 'signin_save'])->name('signinSave');
// Route::post('signup_save', [Auth::class, 'signup_save'])->name('signupSave');
// Route::post('forget_save', [Auth::class, 'forget_save'])->name('forgetSave');
// Route::post('otp_save', [Auth::class, 'otp_save'])->name('otpSave');
// Route::get('/status', [Auth::class, 'status'])->name('status');

Route::group(['middleware' => ['AuthCheck']], function () {
    // For Login and Registration Page
    // Route::get('/signin', [Auth::class, 'signin'])->name('signin');
    // Route::get('/signup', [Auth::class, 'signup'])->name('signup');
    // Route::get('/logout', [Auth::class, 'logout'])->name('logout');
    // Route::get('/forget ', [Auth::class, 'forget'])->name('forget');
    // Route::get('/otp', [Auth::class, 'otp'])->name('otp');
    // Route::get('/reset', [Auth::class, 'reset'])->name('reset');

    // For Account 
    // Route::get('/account', [Auth::class, 'account'])->name('account');
    // Route::get('/profile', [Auth::class, 'profile'])->name('profile');
    // Route::get('/favourites', [Auth::class, 'favourites'])->name('favourites');
    // Route::get('/history', [Auth::class, 'history'])->name('history');
});

// Route::get('/recharge-order-summary', function () {
//     return view('settle.recharge-order-summary');
// });

// Route::get('/recharge-payment-success', function () {
//     return view('settle.recharge-payment-success');
// });

// Route::get('/recharge-payment', function () {
//     return view('settle.recharge-payment');
// });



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

Auth::routes([
    'login' => false,
    'register' => false,
    'logout' => false,
    'verify' => false,
    'password' => false,
    'confirm' => false,
    // 'reset' => false,
]);

Route::get('/', function () {
    return view('index');
})->name('page');

Route::get('status', function () {
    return view('transact.index');
});

// Sign In Routes...
Route::get('signin', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm']);
Route::post('signin', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('signin');

// Sign Up Routes...
Route::get('signup', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm']);
Route::post('signup', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('signup');

// Sign Out Route...
Route::any('signout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('signout');

// give me forget password route and view
Route::get('forget', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->middleware('guest');
Route::post('forget', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('forget');

// give me otp route and view
Route::get('otp/{id}', [App\Http\Controllers\Auth\OtpController::class, 'showOtpForm'])->middleware('guest');
Route::post('otp', [App\Http\Controllers\Auth\OtpController::class, 'verifyOtp'])->name('otp');

// give me reset password route and view
Route::get('reset/{id}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->middleware('guest');
Route::post('reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('reset');

// airtime route and view
Route::get('recharge-airtime', [App\Http\Controllers\transactController::class, 'showAirtimeOrder'])->name('recharge-airtime');
Route::get('recharge-airtime-payment', [App\Http\Controllers\transactController::class, 'showAirtimePayment']);

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/account', function () {
    return view('account.index');
})->name('account');
