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

// Route::any('{query}', function () {
//     return view('coming');
// })->where('query', '.*');

Route::get('/support', function () {
    return view('support');
});



// Route::fallback(function () {
//     return view('404');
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

// Home page
Route::get('/', [App\Http\Controllers\Index::class, 'index'])->name('home');


// Route::get('status', function () {
//     return view('transact.index');

Route::get('/reg', function () {
    return view('auth.reg-otp');
});
// });

// Route::get('status/details', function () {
//     return view('transact.details');
// });
// Route::get('status/{id}', [App\Http\Controllers\transactController::class, 'showStatus'])->name('status');



Route::get('/check', function () {
    return view('settle.recharge-payment');
});


// Sign In Routes...
Route::get('auth/signin', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm']);
Route::post('auth/signin', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('signin');

// Sign Up Routes...
Route::get('auth/signup', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm']);
Route::post('auth/signup', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('signup');

// Sign Out Route...
Route::any('auth/signout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('signout');

// give me forget password route and view
Route::get('auth/forget', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->middleware('guest');
Route::post('auth/forget', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('forget');

// give me otp route and view
Route::get('auth/otp/{id}', [App\Http\Controllers\Auth\OtpController::class, 'showOtpForm'])->middleware('guest');
Route::post('auth/otp', [App\Http\Controllers\Auth\OtpController::class, 'verifyOtp'])->name('otp');

// give me reset password route and view
Route::get('auth/reset/{id}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->middleware('guest');
Route::post('auth/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('reset');

// Transaction Status Details
// Route::get('/status/details/{1}', [App\Http\Controllers\transactController::class, 'showStatus']);
Route::get('/status', [App\Http\Controllers\transactController::class, 'showStatus']);
Route::get('/status/details', [App\Http\Controllers\transactController::class, 'statusSearch'])->name('search');
// Route::get('/status/details/{id}', [App\Http\Controllers\transactController::class, 'statusDetails'])->name('details');
Route::get('/glo', [App\Http\Controllers\transactController::class, 'vtPassApi'])->name('glo');


// payment and callback
// Route::any('/payment-success', [App\Http\Controllers\transactController::class, 'showPaymentSuccess']);
Route::get('/payment/check/', [App\Http\Controllers\transactController::class, 'handleGatewayCallback'])->name('paymentResult');
Route::post('/payment/webhook/', [App\Http\Controllers\transactController::class, 'webHandle']);

// airtime route and view
Route::get('airtime', [App\Http\Controllers\transactController::class, 'showOrder'])->name('airtime')->defaults('type', 'airtime');
Route::any('airtime-pay/{number}/{network}/{amount}/{email}', [App\Http\Controllers\transactController::class, 'processAirtime'])->name('pay');
Route::get('airtime-payment-success', [App\Http\Controllers\transactController::class, 'showAirtimePaymentSuccess']);

// data route and view
Route::get('data', [App\Http\Controllers\transactController::class, 'showOrder'])->name('data')->defaults('type', 'data');
Route::any('data-pay/{number}/{network}/{amount}/{email}', [App\Http\Controllers\transactController::class, 'processData'])->name('data-pay');
Route::get('data-payment-success', [App\Http\Controllers\transactController::class, 'showDataPaymentSuccess']);

// account route and view
Route::middleware('auth')->group(function () {
    Route::get('account', [App\Http\Controllers\accountController::class, 'account'])->name('account');
    Route::get('account/profile', [App\Http\Controllers\accountController::class, 'accountProfile']);
    Route::get('account/favorites', [App\Http\Controllers\accountController::class, 'accountFavorite']);
    Route::get('account/history', [App\Http\Controllers\accountController::class, 'accountHistory']);

    Route::get('account/insufficient', [App\Http\Controllers\transactController::class, 'insufficient'])->name('insufficient');
    Route::post('account/insufficient-fund', [App\Http\Controllers\transactController::class, 'insufficientFund'])->name('insufficient-fund');

    Route::get('account/unique-account', [App\Http\Controllers\accountController::class, 'uniqueAccount'])->name('unique');
    Route::post('account/top-up-wallet', [App\Http\Controllers\transactController::class, 'topUpWallet'])->name('top-up-wallet');

    Route::get('auth/verify', [App\Http\Controllers\Index::class, 'viewOtp'])->name('viewing');
    Route::post('auth/verify', [App\Http\Controllers\Index::class, 'otpReg'])->name('verify');
    Route::get('auth/resend', [App\Http\Controllers\Index::class, 'resendOTP'])->name('resend');
});
