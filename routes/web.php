<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
// use App\Http\Controllers\Auth;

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
    $networks = \App\Models\Dataprice::distinct()->orderBy('network')->pluck('network');
    return view('datapin', compact('networks'));
})->name('datapin');
Route::post('/datapin/lookup', [App\Http\Controllers\DataPinController::class, 'lookup'])->middleware('throttle:10,1')->name('datapin.lookup');
Route::get('/datapin/redeem/{token}', [App\Http\Controllers\DataPinController::class, 'details'])->name('datapin.details');
Route::post('/datapin/redeem', [App\Http\Controllers\DataPinController::class, 'redeem'])->middleware('throttle:5,1')->name('datapin.redeem');

Route::get('/esim', [App\Http\Controllers\EsimController::class, 'catalog'])->name('esim');
Route::get('/esim/{plan}', [App\Http\Controllers\EsimController::class, 'show'])->whereNumber('plan')->name('esim.show');
Route::post('/esim/{plan}/purchase', [App\Http\Controllers\EsimController::class, 'purchase'])->whereNumber('plan')->name('esim.purchase')->middleware('auth');
Route::post('/ussd', [App\Http\Controllers\UssdController::class, 'handle']);
Route::get('/ussd', [App\Http\Controllers\UssdController::class, 'handle']);
Route::get('/price', [App\Http\Controllers\Index::class, 'getPrice']);
Route::get('/health', [App\Http\Controllers\HealthController::class, 'show']);
Route::get('/service-status', [App\Http\Controllers\HealthController::class, 'page'])->name('service.status');
Route::get('account/email/unsubscribe/{id}', [App\Http\Controllers\EmailUnsubscribeController::class, 'show'])->middleware('signed')->name('email.unsubscribe');
Route::post('account/email/unsubscribe/{id}', [App\Http\Controllers\EmailUnsubscribeController::class, 'unsubscribe'])->middleware('signed')->name('email.unsubscribe.confirm');

// Sign In Routes...
Route::get('auth/signin', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm']);
Route::post('auth/signin', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('signin');
Route::get('auth/two-factor', [App\Http\Controllers\Auth\TwoFactorController::class, 'show'])->name('two-factor.show');
Route::post('auth/two-factor', [App\Http\Controllers\Auth\TwoFactorController::class, 'verify'])->name('two-factor.verify');

// Sign Up Routes...
Route::get('auth/signup', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm']);
Route::post('auth/signup', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('signup');
Route::get('auth/signup/{referral}', [App\Http\Controllers\Auth\RegisterController::class, 'showReferralForm']);
Route::get('/campus', [App\Http\Controllers\Auth\RegisterController::class, 'campus'])->name('campus');
Route::get('/campus/apply', [App\Http\Controllers\Auth\RegisterController::class, 'campusApplication'])->name('campus.apply');
Route::post('/campus', [App\Http\Controllers\Auth\RegisterController::class, 'storeCampus'])->name('ambassador');

Route::get('/campus-success', function () {
    return view('campusregsuccess'); // Assuming you have a `success.blade.php` view
})->name('success.campus');

// Sign Out Route...
Route::get('auth/signout', function () {
    return view('auth.signout');
})->middleware('auth')->name('signout');
Route::post('auth/signout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('signout.store');

// give me forget password route and view
Route::get('auth/forget', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->middleware('guest');
Route::post('auth/forget', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->middleware('throttle:6,1')->name('forget');

// give me otp route and view
Route::get('auth/otp/{id}', [App\Http\Controllers\Auth\OtpController::class, 'showOtpForm'])->middleware('guest');
Route::post('auth/otp', [App\Http\Controllers\Auth\OtpController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('otp');

// give me reset password route and view
Route::get('auth/reset/{id}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->middleware('guest');
Route::post('auth/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->middleware('throttle:6,1')->name('reset');

// Email verification relies on the session OTP, not an authenticated session.
Route::get('auth/verify', [App\Http\Controllers\Index::class, 'viewOtp'])->middleware('guest')->name('viewing');
Route::post('auth/verify', [App\Http\Controllers\Index::class, 'otpReg'])->middleware('throttle:10,1')->name('verify');
Route::post('auth/resend', [App\Http\Controllers\Index::class, 'resendOTP'])->middleware(['guest', 'throttle:6,1'])->name('resend');

// Transaction Status Details
Route::get('/status', [App\Http\Controllers\transactController::class, 'showStatus'])->name('status');
Route::get('/receipt/{id}', [App\Http\Controllers\accountController::class, 'sharedReceipt'])
    ->middleware('signed')
    ->whereNumber('id')
    ->name('account.receipt.shared');
Route::get('/status/details', [App\Http\Controllers\transactController::class, 'statusSearch'])->middleware('throttle:30,1')->name('search');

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
Route::post('/call/webhook', [App\Http\Controllers\transactController::class, 'callHandle']);
Route::any('/club/webhook', [App\Http\Controllers\transactController::class, 'clubHandle']);
Route::post('/chat/telegram', [App\Http\Controllers\telegramController::class, 'webhook']);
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
Route::post('airtime-pay/{number}/{network}/{amount}/{email}', [App\Http\Controllers\Airtime::class, 'processAirtime'])->middleware('throttle:20,1')->name('pay');

// data route and view
Route::get('data', [App\Http\Controllers\transactController::class, 'showOrder'])->name('data')->defaults('type', 'data');
Route::post('data-pay/{number}/{network}/{amount}/{email}/{services}', [App\Http\Controllers\Data::class, 'processData'])->middleware('throttle:20,1')->name('data-pay');

// Electricity route and view
Route::get('electricity', [App\Http\Controllers\transactController::class, 'showOrder'])->name('electricity')->defaults('type', 'electricity');
Route::post('electricity-pay/{electricselect}/{meternumber}/{electricamount}/{meterMobileNumber}/{electricemail}/{meterid}/', [App\Http\Controllers\Electricity::class, 'processElectricity'])->middleware('throttle:10,1')->name('electricity-pay');
Route::get('/electvent', [App\Http\Controllers\Electricity::class, 'electvent']);

// Route::any('/sim', [App\Http\Controllers\transactController::class, 'sim']);
// Route::any('/ussd', [App\Http\Controllers\transactController::class, 'ussd']);
// Route::any('/reply', [App\Http\Controllers\transactController::class, 'ussdReply']);
// Route::any('/code', [App\Http\Controllers\transactController::class, 'sendRechargeCode']);
// Route::any('/end', [App\Http\Controllers\transactController::class, 'ussdCancel']);

Route::middleware('throttle:30,1')->prefix('account/telegram-chat')->name('telegram-chat.')->group(function () {
    Route::get('mine', [App\Http\Controllers\TelegramChatController::class, 'customerMessages'])->name('customer.messages');
    Route::post('mine', [App\Http\Controllers\TelegramChatController::class, 'customerSend'])->name('customer.send');
    Route::post('typing', [App\Http\Controllers\TelegramChatController::class, 'customerTyping'])->name('customer.typing');
    Route::get('{id}/typing', [App\Http\Controllers\TelegramChatController::class, 'customerTypingStatus'])->whereNumber('id')->name('typing.status');
});

// account route and view
Route::middleware('auth')->group(function () {
    Route::get('password/confirm', [App\Http\Controllers\Auth\ConfirmPasswordController::class, 'show'])->name('password.confirm');
    Route::post('password/confirm', [App\Http\Controllers\Auth\ConfirmPasswordController::class, 'confirm'])->name('password.confirm.store');
    Route::get('account', [App\Http\Controllers\accountController::class, 'account'])->name('account');
    Route::get('account/profile', [App\Http\Controllers\accountController::class, 'accountProfile'])->name('account.profile');
    Route::get('account/transactions', [App\Http\Controllers\accountController::class, 'accountTransactions'])->name('account.transactions');
    Route::get('account/transactions/export', [App\Http\Controllers\accountController::class, 'exportTransactions'])->name('account.transactions.export');
    Route::get('account/tracker', [App\Http\Controllers\accountController::class, 'transactionTracker'])->name('account.tracker');
    Route::post('account/tracker/{id}/support', [App\Http\Controllers\accountController::class, 'transactionSupport'])->name('account.tracker.support');
    Route::get('account/esims', [App\Http\Controllers\EsimController::class, 'myEsims'])->name('account.esims');
    Route::get('account/esims/{esim}', [App\Http\Controllers\EsimController::class, 'showMyEsim'])->whereNumber('esim')->name('account.esims.show');
    Route::post('account/esims/{esim}/suspend', [App\Http\Controllers\EsimController::class, 'suspend'])->whereNumber('esim')->name('account.esims.suspend');
    Route::post('account/esims/{esim}/resume', [App\Http\Controllers\EsimController::class, 'resume'])->whereNumber('esim')->name('account.esims.resume');
    Route::post('account/esims/{esim}/renew', [App\Http\Controllers\EsimController::class, 'renew'])->whereNumber('esim')->name('account.esims.renew');
    Route::get('account/teams', [App\Http\Controllers\TeamController::class, 'index'])->name('account.teams');
    Route::post('account/teams', [App\Http\Controllers\TeamController::class, 'store'])->name('account.teams.store');
    Route::post('account/teams/{id}/invite', [App\Http\Controllers\TeamController::class, 'invite'])->whereNumber('id')->name('account.teams.invite');
    Route::post('account/teams/{id}/settings', [App\Http\Controllers\TeamController::class, 'updateSettings'])->whereNumber('id')->name('account.teams.settings');
    Route::post('account/teams/{id}/wallet/fund', [App\Http\Controllers\TeamController::class, 'fundWallet'])->whereNumber('id')->name('account.teams.wallet.fund');
    Route::post('account/teams/{id}/wallet/withdraw', [App\Http\Controllers\TeamController::class, 'withdrawWallet'])->whereNumber('id')->name('account.teams.wallet.withdraw');
    Route::post('account/teams/{id}/members/{memberId}', [App\Http\Controllers\TeamController::class, 'updateMember'])->whereNumber('id')->whereNumber('memberId')->name('account.teams.members.update');
    Route::post('account/teams/{id}/requests/{requestId}/approve', [App\Http\Controllers\TeamController::class, 'approveRequest'])->whereNumber('id')->whereNumber('requestId')->name('account.teams.requests.approve');
    Route::post('account/teams/{id}/requests/{requestId}/reject', [App\Http\Controllers\TeamController::class, 'rejectRequest'])->whereNumber('id')->whereNumber('requestId')->name('account.teams.requests.reject');
    Route::get('account/promo', [App\Http\Controllers\PromoCodeController::class, 'index'])->name('account.promo');
    Route::post('account/promo/redeem', [App\Http\Controllers\PromoCodeController::class, 'redeem'])->name('account.promo.redeem');
    Route::post('account/transactions/{id}/repeat', [App\Http\Controllers\accountController::class, 'repeatPurchase'])->name('account.transactions.repeat');
    Route::get('account/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('account.notifications');
    Route::post('account/notifications/read-all', [App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('account.notifications.read-all');
    Route::post('account/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markRead'])->whereNumber('id')->name('account.notifications.read');
    Route::get('account/api-tokens', [App\Http\Controllers\ApiTokenController::class, 'index'])->name('account.api-tokens');
    Route::get('account/kyc', [App\Http\Controllers\KycController::class, 'show'])->name('account.kyc');
    Route::post('account/kyc', [App\Http\Controllers\KycController::class, 'submit'])->name('account.kyc.submit');
    Route::post('account/api-tokens', [App\Http\Controllers\ApiTokenController::class, 'store'])->name('account.api-tokens.store');
    Route::delete('account/api-tokens/{id}', [App\Http\Controllers\ApiTokenController::class, 'destroy'])->whereNumber('id')->name('account.api-tokens.destroy');
    Route::get('account/api-usage', [App\Http\Controllers\ApiTokenController::class, 'usage'])->name('account.api-usage');
    Route::get('account/transactions/{id}', [App\Http\Controllers\accountController::class, 'accountTransactionsDetails']);
    Route::get('account/transactions/{id}/receipt', [App\Http\Controllers\accountController::class, 'receipt'])->name('account.transactions.receipt');
    Route::get('account/wallet/statement', [App\Http\Controllers\accountController::class, 'walletStatement'])->name('account.wallet.statement');
    Route::get('account/loyalty', [App\Http\Controllers\accountController::class, 'loyaltyPage'])->name('account.loyalty');
    Route::get('account/refunds', [App\Http\Controllers\RefundQueueController::class, 'index'])->name('admin.refunds');
    Route::get('account/scheduled-purchases', [App\Http\Controllers\ScheduledPurchaseController::class, 'index'])->name('account.scheduled-purchases');
    Route::post('account/scheduled-purchases', [App\Http\Controllers\ScheduledPurchaseController::class, 'store'])->name('account.scheduled-purchases.store');
    Route::delete('account/scheduled-purchases/{id}', [App\Http\Controllers\ScheduledPurchaseController::class, 'destroy'])->whereNumber('id')->name('account.scheduled-purchases.destroy');
    Route::get('account/canned-responses', [App\Http\Controllers\CannedResponseController::class, 'index'])->name('account.canned-responses');
    Route::post('account/canned-responses', [App\Http\Controllers\CannedResponseController::class, 'store'])->name('account.canned-responses.store');
    Route::delete('account/canned-responses/{id}', [App\Http\Controllers\CannedResponseController::class, 'destroy'])->whereNumber('id')->name('account.canned-responses.destroy');
    Route::get('account/price-alerts', [App\Http\Controllers\PriceAlertController::class, 'index'])->name('account.price-alerts');
    Route::get('account/stock-alerts', [App\Http\Controllers\StockAlertController::class, 'index'])->name('account.stock-alerts');
    Route::post('account/stock-alerts', [App\Http\Controllers\StockAlertController::class, 'store'])->name('account.stock-alerts.store');
    Route::delete('account/stock-alerts/{id}', [App\Http\Controllers\StockAlertController::class, 'destroy'])->whereNumber('id')->name('account.stock-alerts.destroy');
    Route::post('account/price-alerts', [App\Http\Controllers\PriceAlertController::class, 'store'])->name('account.price-alerts.store');
    Route::delete('account/price-alerts/{id}', [App\Http\Controllers\PriceAlertController::class, 'destroy'])->whereNumber('id')->name('account.price-alerts.destroy');
    Route::get('account/webhooks', [App\Http\Controllers\WebhookController::class, 'index'])->name('account.webhooks');
    Route::post('account/webhooks', [App\Http\Controllers\WebhookController::class, 'store'])->name('account.webhooks.store');
    Route::delete('account/webhooks/{id}', [App\Http\Controllers\WebhookController::class, 'destroy'])->whereNumber('id')->name('account.webhooks.destroy');
    Route::get('account/provider-costs', [App\Http\Controllers\accountController::class, 'providerCosts'])->name('admin.provider-costs');
    Route::get('account/referrals', [App\Http\Controllers\accountController::class, 'referralLeaderboard'])->middleware('admin')->name('account.referrals');
    Route::post('account/loyalty/redeem', [App\Http\Controllers\accountController::class, 'redeemLoyalty'])->name('account.loyalty.redeem');
    Route::post('account/transactions/refund/{id}', [App\Http\Controllers\accountController::class, 'accountTransactionsRefund'])->middleware(['admin', 'recent.password']);
    Route::get('account/datapin', [App\Http\Controllers\accountController::class, 'accountDatapin'])->name('account.datapin');
    Route::get('account/datapin/{pin}', [App\Http\Controllers\DataPinController::class, 'show'])->whereNumber('pin')->name('account.datapin.show');
    Route::delete('account/datapin/{pin}', [App\Http\Controllers\DataPinController::class, 'destroy'])->whereNumber('pin')->name('account.datapin.destroy');
    Route::post('account/datapin/purchase', [App\Http\Controllers\DataPinController::class, 'purchase'])->middleware('throttle:10,1')->name('account.datapin.purchase');
    Route::get('account/reminders', [App\Http\Controllers\BillReminderController::class, 'index'])->name('account.reminders');
    Route::post('account/reminders', [App\Http\Controllers\BillReminderController::class, 'store'])->middleware('throttle:10,1')->name('account.reminders.store');
    Route::put('account/reminders/{id}', [App\Http\Controllers\BillReminderController::class, 'update'])->name('account.reminders.update');
    Route::post('account/reminders/{id}/toggle', [App\Http\Controllers\BillReminderController::class, 'toggle'])->name('account.reminders.toggle');
    Route::delete('account/reminders/{id}', [App\Http\Controllers\BillReminderController::class, 'destroy'])->name('account.reminders.destroy');
    Route::get('account/favorites', [App\Http\Controllers\accountController::class, 'accountFavorite'])->name('account.favorites');
    Route::post('account/profile/notifications', [App\Http\Controllers\accountController::class, 'updateNotificationPreferences'])->name('account.profile.notifications');
    Route::post('account/favorites', [App\Http\Controllers\SavedRecipientController::class, 'store'])->name('account.favorites.store');
    Route::get('account/favorites/{id}/use', [App\Http\Controllers\SavedRecipientController::class, 'use'])->name('account.favorites.use');
    Route::delete('account/favorites/{id}', [App\Http\Controllers\SavedRecipientController::class, 'destroy'])->name('account.favorites.destroy');
    Route::get('account/support-cases', [App\Http\Controllers\SupportCaseController::class, 'index'])->name('account.support-cases');
    Route::post('account/reminders/{id}/purchase', [App\Http\Controllers\BillReminderController::class, 'purchase'])->name('account.reminders.purchase');
    Route::get('account/history', [App\Http\Controllers\accountController::class, 'accountHistory']);

    Route::get('account/insufficient', [App\Http\Controllers\transactController::class, 'insufficient'])->name('insufficient');
    Route::post('account/insufficient-fund', [App\Http\Controllers\transactController::class, 'insufficientFund'])->name('insufficient-fund');

    Route::post('account/unique-account', [App\Http\Controllers\accountController::class, 'uniqueAccount'])
        ->middleware('throttle:3,1')
        ->name('unique');
    // Route::post('account/top-up-wallet', [App\Http\Controllers\transactController::class, 'topUpWallet'])->name('top-up-wallet');

    Route::get('account/whatsapp', [App\Http\Controllers\accountController::class, 'whatsapp'])->name('whatsapp');
    Route::post('account/whatsapp', [App\Http\Controllers\transactController::class, 'AppHandle'])->name('whatsappcheck');

    Route::get('account/whatsapp-otp', [App\Http\Controllers\accountController::class, 'whatsappOtp']);
    Route::post('account/whatsapp-otp', [App\Http\Controllers\accountController::class, 'whatsappOtpHandle'])->name('whatsapp-otp');

    Route::post('refund/{reference}', [App\Http\Controllers\transactController::class, 'refundTransaction'])
        ->middleware(['admin', 'recent.password', 'throttle:5,1'])
        ->name('refund');

    Route::post('account/xmas', [App\Http\Controllers\transactController::class, 'xmas'])
        ->middleware(['admin', 'recent.password', 'throttle:1,1'])
        ->name('mas');
    Route::get('account/datadial', [App\Http\Controllers\accountController::class, 'accountDatadial'])->name('account.datadial');
    Route::post('account/datadial', [App\Http\Controllers\transactController::class, 'dataDial'])->name('account.datadial.store');
    Route::delete('/account/datadial/{id}', [App\Http\Controllers\transactController::class, 'dataDialDelete'])->whereNumber('id')->name('account.datadial.destroy');

    //slider management for admin
    Route::middleware('admin')->group(function () {
        Route::post('account/telegram/webhook/register', [App\Http\Controllers\telegramController::class, 'setWebhook'])
            ->middleware(['recent.password', 'throttle:3,1'])
            ->name('admin.telegram.webhook.register');
        Route::get('account/emails', [App\Http\Controllers\EmailAdminController::class, 'index'])->name('admin.emails');
        Route::post('account/emails/sync', [App\Http\Controllers\EmailAdminController::class, 'syncMailbox'])->name('admin.emails.sync');
        Route::get('account/emails/{id}', [App\Http\Controllers\EmailAdminController::class, 'show'])->whereNumber('id')->name('admin.emails.show');
        Route::get('account/emails/compose', [App\Http\Controllers\EmailAdminController::class, 'composePage'])->name('admin.emails.compose');
        Route::post('account/emails/compose', [App\Http\Controllers\EmailAdminController::class, 'compose'])->name('admin.emails.compose.send');
        Route::get('account/emails/templates', [App\Http\Controllers\EmailAdminController::class, 'templatesPage'])->name('admin.emails.templates');
        Route::get('account/emails/campaigns', [App\Http\Controllers\EmailCampaignController::class, 'index'])->name('admin.emails.campaigns');
        Route::post('account/emails/templates', [App\Http\Controllers\EmailAdminController::class, 'storeTemplate'])->name('admin.emails.templates.store');
        Route::put('account/emails/templates/{id}', [App\Http\Controllers\EmailAdminController::class, 'updateTemplate'])->name('admin.emails.templates.update');
        Route::post('account/emails/{id}/reply', [App\Http\Controllers\EmailAdminController::class, 'reply'])->name('admin.emails.reply');
        Route::post('account/emails/campaigns', [App\Http\Controllers\EmailCampaignController::class, 'store'])->name('admin.emails.campaigns.store');
        Route::get('account/kyc/admin', [App\Http\Controllers\KycController::class, 'adminIndex'])->name('admin.kyc');
        Route::post('account/kyc/{id}/review', [App\Http\Controllers\KycController::class, 'review'])->whereNumber('id')->middleware('recent.password')->name('admin.kyc.review');
        Route::get('account/broadcasts', [App\Http\Controllers\BroadcastController::class, 'index'])->name('admin.broadcasts');
        Route::get('account/announcements', [App\Http\Controllers\AnnouncementAdminController::class, 'index'])->name('admin.announcements');
        Route::post('account/announcements', [App\Http\Controllers\AnnouncementAdminController::class, 'store'])->name('admin.announcements.store');
        Route::post('account/announcements/{id}/toggle', [App\Http\Controllers\AnnouncementAdminController::class, 'toggle'])->whereNumber('id')->name('admin.announcements.toggle');
        Route::delete('account/announcements/{id}', [App\Http\Controllers\AnnouncementAdminController::class, 'destroy'])->whereNumber('id')->name('admin.announcements.destroy');
        Route::post('account/broadcasts', [App\Http\Controllers\BroadcastController::class, 'store'])->middleware('recent.password')->name('admin.broadcasts.store');
        Route::post('account/broadcasts/test', [App\Http\Controllers\BroadcastController::class, 'test'])->name('admin.broadcasts.test');
        Route::post('account/broadcasts/templates', [App\Http\Controllers\BroadcastController::class, 'storeTemplate'])->name('admin.broadcasts.templates.store');
        Route::put('account/broadcasts/templates/{id}', [App\Http\Controllers\BroadcastController::class, 'updateTemplate'])->whereNumber('id')->name('admin.broadcasts.templates.update');
        Route::post('account/broadcasts/{id}/pause', [App\Http\Controllers\BroadcastController::class, 'pause'])->whereNumber('id')->name('admin.broadcasts.pause');
        Route::post('account/broadcasts/{id}/resume', [App\Http\Controllers\BroadcastController::class, 'resume'])->whereNumber('id')->name('admin.broadcasts.resume');
        Route::post('account/broadcasts/{id}/cancel', [App\Http\Controllers\BroadcastController::class, 'cancel'])->whereNumber('id')->name('admin.broadcasts.cancel');
        Route::post('account/broadcasts/{id}/retry', [App\Http\Controllers\BroadcastController::class, 'retryFailed'])->whereNumber('id')->name('admin.broadcasts.retry');
        Route::get('account/promo-codes', [App\Http\Controllers\PromoCodeController::class, 'adminIndex'])->name('admin.promo-codes');
        Route::post('account/promo-codes', [App\Http\Controllers\PromoCodeController::class, 'store'])->name('admin.promo-codes.store');
        Route::post('account/promo-codes/{id}/toggle', [App\Http\Controllers\PromoCodeController::class, 'toggle'])->whereNumber('id')->name('admin.promo-codes.toggle');
        Route::post('account/cashback-rules', [App\Http\Controllers\PromoCodeController::class, 'storeCashbackRule'])->name('admin.cashback-rules.store');
        Route::post('account/cashback-rules/{id}/toggle', [App\Http\Controllers\PromoCodeController::class, 'toggleCashbackRule'])->whereNumber('id')->name('admin.cashback-rules.toggle');
        Route::get('account/support-cases/all', [App\Http\Controllers\SupportCaseController::class, 'adminIndex'])->name('admin.support-cases');
        Route::put('account/support-cases/{id}', [App\Http\Controllers\SupportCaseController::class, 'resolve'])->name('admin.support-cases.update');
        Route::get('account/users', [App\Http\Controllers\accountController::class, 'adminUsers'])->name('account.users');
        Route::get('account/users/{id}', [App\Http\Controllers\accountController::class, 'adminUserDetails'])->whereNumber('id')->name('account.users.show');
        Route::post('account/users/{id}/reseller', [App\Http\Controllers\accountController::class, 'toggleReseller'])->whereNumber('id')->name('account.users.reseller');
        Route::post('account/users/{id}/kyc', [App\Http\Controllers\accountController::class, 'toggleKyc'])->whereNumber('id')->name('account.users.kyc');
        Route::post('account/users/{id}/permissions', [App\Http\Controllers\accountController::class, 'updatePermissions'])->whereNumber('id')->name('account.users.permissions');
        Route::get('account/esims/admin', [App\Http\Controllers\AdminEsimController::class, 'esims'])->name('admin.esims');
        Route::post('account/esims/admin/{esim}/status', [App\Http\Controllers\AdminEsimController::class, 'updateStatus'])->whereNumber('esim')->name('admin.esims.status');
        Route::get('account/esim-plans/admin', [App\Http\Controllers\AdminEsimController::class, 'plans'])->name('admin.esim-plans');
        Route::post('account/esim-plans/admin', [App\Http\Controllers\AdminEsimController::class, 'storePlan'])->name('admin.esim-plans.store');
        Route::post('account/esim-plans/admin/{plan}/toggle', [App\Http\Controllers\AdminEsimController::class, 'togglePlan'])->whereNumber('plan')->name('admin.esim-plans.toggle');
        Route::get('account/audit', [App\Http\Controllers\AdminAuditController::class, 'index'])->name('admin.audit');
        Route::post('account/audit/events/{id}/resolve', [App\Http\Controllers\AdminAuditController::class, 'resolve'])->whereNumber('id')->name('admin.audit.events.resolve');
        Route::post('account/audit/provider-health/{id}/reset', [App\Http\Controllers\AdminAuditController::class, 'resetProvider'])->whereNumber('id')->name('admin.audit.providers.reset');
        Route::get('account/operations', [App\Http\Controllers\AdminOperationsController::class, 'index'])->name('admin.operations');
        Route::get('account/reconciliation', [App\Http\Controllers\AdminOperationsController::class, 'reconciliation'])->name('admin.reconciliation');
        Route::post('account/operations/events/{id}/resolve', [App\Http\Controllers\AdminOperationsController::class, 'resolveEvent'])->name('admin.operations.events.resolve');
        Route::post('account/operations/datapins/{id}/recover', [App\Http\Controllers\AdminOperationsController::class, 'recoverPin'])->name('admin.operations.datapin.recover');
        Route::get('account/slider', [App\Http\Controllers\SliderController::class, 'index'])->name('slider.index');


        Route::post('account/slider/onboard', [App\Http\Controllers\SliderController::class, 'onboard'])->name('slider.onboard');
        Route::post('account/slider/app', [App\Http\Controllers\SliderController::class, 'app'])->name('slider.app');
        Route::post('account/slider/web', [App\Http\Controllers\SliderController::class, 'web'])->name('slider.web');


        Route::post('account/slider/active/{id}', [App\Http\Controllers\SliderController::class, 'active'])->name('slider.active');
        Route::post('account/slider/inactive/{id}', [App\Http\Controllers\SliderController::class, 'inactive'])->name('slider.inactive');
        Route::post('account/slider/delete/{id}', [App\Http\Controllers\SliderController::class, 'destroy'])->name('slider.destroy');
    });
    Route::middleware('throttle:30,1')->prefix('account/telegram-chat')->name('telegram-chat.')->group(function () {
        Route::get('conversations', [App\Http\Controllers\TelegramChatController::class, 'conversations'])->name('conversations');
        Route::get('conversations/{id}', [App\Http\Controllers\TelegramChatController::class, 'messages'])->whereNumber('id')->name('messages');
        Route::post('conversations/{id}', [App\Http\Controllers\TelegramChatController::class, 'reply'])->whereNumber('id')->name('reply');
    });
});
