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

// Route::get('/support', function () {
//     return view('support');
// });


// Route::fallback(function () {
//     return view('404');
// });



// Route::get('/test', function () {
//     // return view('template.otp');
//     $mailData = [
//         "name" => "Bright Robert",
//     ];

//     // Mail::to("configureall@gmail.com")->send(new Otp($mailData));
//     // Mail::to("configureall@gmail.com")->send(new Otp($mailData));
//     Mail::to('configureall@gmail.com')->send(new Mailer($mailData, 'template.otp', 'SEND OTP'));
// });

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
Route::get('/datadial', function () {
    return view('datadial');
});
Route::get('/datapin', function () {
    return view('datapin');
});

Route::get('/esim', function () {
    return view('esim');
});
Route::get('/down', function () {
    return view('template.down');
});
Route::get('/price', [App\Http\Controllers\Index::class, 'getPrice']);

// Sign In Routes...
Route::get('auth/signin', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm']);
Route::post('auth/signin', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('signin');

// Sign Up Routes...
Route::get('auth/signup', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm']);
Route::post('auth/signup', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('signup');
Route::get('auth/signup/{referral}', [App\Http\Controllers\Auth\RegisterController::class, 'showReferralForm']);
Route::get('/campus', [App\Http\Controllers\Auth\RegisterController::class, 'campus']);
Route::post('/campus', [App\Http\Controllers\Auth\RegisterController::class, 'storeCampus'])->name('ambassador');

Route::get('/campus-success', function () {
    return view('campusregsuccess'); // Assuming you have a `success.blade.php` view
})->name('success.campus');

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
Route::get('/status', [App\Http\Controllers\transactController::class, 'showStatus']);
Route::get('/status/details', [App\Http\Controllers\transactController::class, 'statusSearch'])->name('search');

// Support
Route::get('/support', [App\Http\Controllers\transactController::class, 'support']);
Route::post('/support', [App\Http\Controllers\transactController::class, 'sendSupport'])->name('support');

//Privacy Policy
Route::get('/privacy', function () {
    return view('privacy');
});

// payment and callback
Route::get('/payment/check/', [App\Http\Controllers\transactController::class, 'handleGatewayCallback']);
Route::post('/payment/webhook', [App\Http\Controllers\transactController::class, 'webHandle']);
// Route::any('/payment/squad/{reference}', [App\Http\Controllers\transactController::class, 'gtBankHandle']);
Route::any('/payment/squad/', [App\Http\Controllers\transactController::class, 'gtBankHandle']);
Route::any('/payment/gtbank/', [App\Http\Controllers\transactController::class, 'gtwebHandle']);
Route::post('/chat/whatsapp', [App\Http\Controllers\whatsappController::class, 'whatsAppHandle']);
Route::any('/call/webhook', [App\Http\Controllers\transactController::class, 'callHandle']);
Route::any('/club/webhook', [App\Http\Controllers\transactController::class, 'clubHandle']);
Route::post('/chat/telegram', [App\Http\Controllers\telegramController::class, 'webhook']);
Route::get('/set-webhook', [App\Http\Controllers\telegramController::class, 'setWebhook']);
Route::post('/gateway', [App\Http\Controllers\transactController::class, 'callBack']);
// Route::get('/webchat', [App\Http\Controllers\transactController::class, 'whatsApp']);
// Route::get('/btc', [App\Http\Controllers\transactController::class, 'BTCaddress']);
// Route::get('/btcaccount', [App\Http\Controllers\transactController::class, 'address']);
// Route::get('/btcsend', [App\Http\Controllers\transactController::class, 'sendTestnetAsset']);
// Route::get('/prv', [App\Http\Controllers\transactController::class, 'generatePrivateKey']);
// Route::get('/admin', [App\Http\Controllers\transactController::class, 'BTCAdmin']);
// Route::get('/bitcoin', [App\Http\Controllers\transactController::class, 'createAccount']);
// Route::get('/address', [App\Http\Controllers\transactController::class, 'generateDepositAddress']);
// Route::get('/naira', [App\Http\Controllers\transactController::class, 'convertToNaira']);
// Route::any('/handle-transaction', [App\Http\Controllers\transactController::class, 'handleIncomingTransaction']);
// Route::get('/hook', [App\Http\Controllers\transactController::class, 'createWebhook']);

// whatsapp webhook
Route::get('/whatsapp/webhook', [App\Http\Controllers\whatsappController::class, 'verify']);
Route::post('/whatsapp/webhook', [App\Http\Controllers\whatsappController::class, 'whatsAppHandle']);


// airtime route and view
Route::get('airtime', [App\Http\Controllers\transactController::class, 'showOrder'])->name('airtime')->defaults('type', 'airtime');
Route::any('airtime-pay/{number}/{network}/{amount}/{email}', [App\Http\Controllers\Airtime::class, 'processAirtime'])->name('pay');

// data route and view
Route::get('data', [App\Http\Controllers\transactController::class, 'showOrder'])->name('data')->defaults('type', 'data');
Route::any('data-pay/{number}/{network}/{amount}/{email}/{services}', [App\Http\Controllers\Data::class, 'processData'])->name('data-pay');

// Electricity route and view
Route::get('electricity', [App\Http\Controllers\transactController::class, 'showOrder'])->name('electricity')->defaults('type', 'electricity');
Route::any('electricity-pay/{electricselect}/{meternumber}/{electricamount}/{meterMobileNumber}/{electricemail}/{meterid}/', [App\Http\Controllers\Electricity::class, 'processElectricity'])->name('electricity-pay');
Route::get('/electvent', [App\Http\Controllers\Electricity::class, 'electvent']);

Route::get('/datacheck', [App\Http\Controllers\transactController::class, 'dataApi']);
Route::get('/newusers', [App\Http\Controllers\transactController::class, 'newUsers']);
Route::get('/ban', [App\Http\Controllers\transactController::class, 'refund']);
Route::get('/money', [App\Http\Controllers\transactController::class, 'money']);
Route::any('/dataget', [App\Http\Controllers\transactController::class, 'getdata']);
Route::any('/datalist', [App\Http\Controllers\transactController::class, 'getDataPlans']);
Route::any('/cal', [App\Http\Controllers\transactController::class, 'cal']);
Route::any('/datast', [App\Http\Controllers\transactController::class, 'datastatus']);
Route::any('/see', [App\Http\Controllers\transactController::class, 'elect']);
Route::any('/bank', [App\Http\Controllers\transactController::class, 'bank']);
Route::any('/sim', [App\Http\Controllers\transactController::class, 'sim']);
Route::any('/ussd', [App\Http\Controllers\transactController::class, 'ussd']);
Route::any('/reply', [App\Http\Controllers\transactController::class, 'ussdReply']);
Route::any('/code', [App\Http\Controllers\transactController::class, 'sendRechargeCode']);
Route::any('/end', [App\Http\Controllers\transactController::class, 'ussdCancel']);

// account route and view
Route::middleware('auth')->group(function () {
    Route::get('account', [App\Http\Controllers\accountController::class, 'account'])->name('account');
    Route::get('account/profile', [App\Http\Controllers\accountController::class, 'accountProfile']);
    Route::get('account/transactions', [App\Http\Controllers\accountController::class, 'accountTransactions']);
    Route::get('account/transactions/{id}', [App\Http\Controllers\accountController::class, 'accountTransactionsDetails']);
    Route::post('account/transactions/refund/{id}', [App\Http\Controllers\accountController::class, 'accountTransactionsRefund']);
    Route::get('account/datapin', [App\Http\Controllers\accountController::class, 'accountDatapin']);
    Route::get('account/favorites', [App\Http\Controllers\accountController::class, 'accountFavorite']);
    Route::get('account/history', [App\Http\Controllers\accountController::class, 'accountHistory']);

    Route::get('account/insufficient', [App\Http\Controllers\transactController::class, 'insufficient'])->name('insufficient');
    Route::post('account/insufficient-fund', [App\Http\Controllers\transactController::class, 'insufficientFund'])->name('insufficient-fund');

    Route::get('account/unique-account', [App\Http\Controllers\accountController::class, 'uniqueAccount'])->name('unique');
    // Route::post('account/top-up-wallet', [App\Http\Controllers\transactController::class, 'topUpWallet'])->name('top-up-wallet');

    Route::get('auth/verify', [App\Http\Controllers\Index::class, 'viewOtp'])->name('viewing');
    Route::post('auth/verify', [App\Http\Controllers\Index::class, 'otpReg'])->name('verify');
    Route::get('auth/resend', [App\Http\Controllers\Index::class, 'resendOTP'])->name('resend');

    Route::get('account/whatsapp', [App\Http\Controllers\accountController::class, 'whatsapp'])->name('whatsapp');
    Route::post('account/whatsapp', [App\Http\Controllers\transactController::class, 'AppHandle'])->name('whatsappcheck');

    Route::get('account/whatsapp-otp', [App\Http\Controllers\accountController::class, 'whatsappOtp']);
    Route::post('account/whatsapp-otp', [App\Http\Controllers\accountController::class, 'whatsappOtpHandle'])->name('whatsapp-otp');

    Route::any('refund/{reference}', [App\Http\Controllers\transactController::class, 'refundTransaction'])->name('refund');

    Route::any('account/xmas', [App\Http\Controllers\transactController::class, 'xmas'])->name('mas');
    Route::post('account/datadial', [App\Http\Controllers\transactController::class, 'dataDial']);
    Route::delete('/account/datadial/{id}', [App\Http\Controllers\transactController::class, 'dataDialDelete']);

    //slider management for admin
    Route::get('account/slider', [App\Http\Controllers\SliderController::class, 'index'])->name('slider.index');


    Route::post('account/slider/onboard', [App\Http\Controllers\SliderController::class, 'onboard'])->name('slider.onboard');
    Route::post('account/slider/app', [App\Http\Controllers\SliderController::class, 'app'])->name('slider.app');
    Route::post('account/slider/web', [App\Http\Controllers\SliderController::class, 'web'])->name('slider.web');


    Route::post('account/slider/active/{id}', [App\Http\Controllers\SliderController::class, 'active'])->name('slider.active');
    Route::post('account/slider/inactive/{id}', [App\Http\Controllers\SliderController::class, 'inactive'])->name('slider.inactive');
    Route::post('account/slider/delete/{id}', [App\Http\Controllers\SliderController::class, 'destroy'])->name('slider.destroy');
});
