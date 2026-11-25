<?php

use App\Http\Controllers\Airtime;
use App\Http\Controllers\Api\V1\AnnouncementController as ApiAnnouncementController;
use App\Http\Controllers\Api\V1\BillReminderController as ApiBillReminderController;
use App\Http\Controllers\Api\V1\CatalogController as ApiCatalogController;
use App\Http\Controllers\Api\V1\DataDialController as ApiDataDialController;
use App\Http\Controllers\Api\V1\DataPinController as ApiDataPinController;
use App\Http\Controllers\Api\V1\DeviceController as ApiDeviceController;
use App\Http\Controllers\Api\V1\EsimController as ApiEsimController;
use App\Http\Controllers\Api\V1\FavouriteController as ApiFavouriteController;
use App\Http\Controllers\Api\V1\KycController as ApiKycController;
use App\Http\Controllers\Api\V1\LoyaltyController as ApiLoyaltyController;
use App\Http\Controllers\Api\V1\NotificationController as ApiNotificationController;
use App\Http\Controllers\Api\V1\PaymentController as ApiPaymentController;
use App\Http\Controllers\Api\V1\PriceAlertController as ApiPriceAlertController;
use App\Http\Controllers\Api\V1\PromoController as ApiPromoController;
use App\Http\Controllers\Api\V1\ScheduledPurchaseController as ApiScheduledPurchaseController;
use App\Http\Controllers\Api\V1\StockAlertController as ApiStockAlertController;
use App\Http\Controllers\Api\V1\SupportController as ApiSupportController;
use App\Http\Controllers\Api\V1\TeamController as ApiTeamController;
use App\Http\Controllers\Api\V1\TransactionPinController as ApiTransactionPinController;
use App\Http\Controllers\Api\V1\VirtualAccountController as ApiVirtualAccountController;
use App\Http\Controllers\Api\V1\WalletController as ApiWalletController;
use App\Http\Controllers\Api\V1\WhatsAppController as ApiWhatsAppController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutApi;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Data;
use App\Http\Controllers\Electricity;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\transactController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::post('auth/signup', [RegisterController::class, 'apiRegister'])->middleware('throttle:6,1');
Route::post('auth/signup/{referral}', [RegisterController::class, 'registerWithReferral'])->middleware('throttle:6,1');
Route::post('auth/signin', [LoginController::class, 'apiLogin'])->middleware('throttle:10,1');
Route::post('auth/forget', [ForgotPasswordController::class, 'apiSendResetLinkEmail'])->middleware('throttle:6,1');
Route::post('auth/otp/verify', [OtpController::class, 'apiVerifyOtp'])->middleware('throttle:10,1');
Route::post('auth/reset', [ResetPasswordController::class, 'apiReset'])->middleware('throttle:6,1');
Route::post('auth/otp/resend', [OtpController::class, 'apiResendOtp'])->middleware('throttle:6,1');
Route::post('auth/otp/complete', [OtpController::class, 'completeRegistration'])->middleware('throttle:6,1');
Route::post('auth/two-factor/verify', [LoginController::class, 'apiTwoFactorVerify'])
    ->middleware('throttle:10,1');

// Route::get('airtimenonuser', [App\Http\Controllers\Airtime::class, 'apiAirtime']);
Route::post('airtime', [Airtime::class, 'apiAirtime'])->middleware(['throttle:20,1', 'transaction.pin']);
Route::post('data', [Data::class, 'apiData'])->middleware(['throttle:20,1', 'transaction.pin']);
Route::get('dataplan', [Data::class, 'getDataPlans']);
Route::post('electric', [Electricity::class, 'apiElectricity'])->middleware(['throttle:10,1', 'transaction.pin']);
Route::post('electric/validate', [Electricity::class, 'electvent'])->middleware('throttle:20,1');
Route::get('electric/providers', [Electricity::class, 'getElectricityProviders']);
Route::get('dashboard', [ProfileController::class, 'apiDashboard']);
Route::get('onboarding', [SliderController::class, 'getOnboardingSliders']);

// eSIM catalogue and management (shared with the mobile v1 API).
Route::get('esim/plans', [ApiCatalogController::class, 'esimPlans']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('esims', [ApiEsimController::class, 'index']);
    Route::post('purchases/esim/{plan}', [ApiEsimController::class, 'purchase'])
        ->whereNumber('plan')
        ->middleware(['throttle:10,1', 'transaction.pin']);
    Route::post('esims/{id}/suspend', [ApiEsimController::class, 'suspend'])
        ->whereNumber('id');
    Route::post('esims/{id}/resume', [ApiEsimController::class, 'resume'])
        ->whereNumber('id');
    Route::post('esims/{id}/renew', [ApiEsimController::class, 'renew'])
        ->whereNumber('id')
        ->middleware('transaction.pin');
    Route::delete('esims/{id}', [ApiEsimController::class, 'destroy'])
        ->whereNumber('id');

    // Wallet funding.
    Route::get('wallet', [ApiWalletController::class, 'show']);
    Route::get('wallet/statement', [transactController::class, 'apiWalletStatement']);
    Route::get('virtual-account', [ApiVirtualAccountController::class, 'show']);
    Route::post('virtual-account', [ApiVirtualAccountController::class, 'store'])
        ->middleware('throttle:3,1');
    Route::get('whatsapp', [ApiWhatsAppController::class, 'show']);
    Route::post('whatsapp/start', [ApiWhatsAppController::class, 'start'])
        ->middleware('throttle:3,1');
    Route::post('whatsapp/verify', [ApiWhatsAppController::class, 'verify'])
        ->middleware('throttle:10,1');
    Route::post('wallet/top-up', [ApiWalletController::class, 'topUp'])
        ->middleware('throttle:10,1');

    // Transaction PIN used to approve purchases and transfers.
    Route::get('transaction-pin', [ApiTransactionPinController::class, 'status']);
    Route::post('transaction-pin', [ApiTransactionPinController::class, 'store'])
        ->middleware('throttle:10,1');
    Route::post('transaction-pin/verify', [ApiTransactionPinController::class, 'verify'])
        ->middleware('throttle:10,1');

    // Support cases.
    Route::get('support-cases', [ApiSupportController::class, 'index']);
    Route::get('support-cases/{id}', [ApiSupportController::class, 'show'])
        ->whereNumber('id');
    Route::post('support-cases', [ApiSupportController::class, 'store'])
        ->middleware('throttle:5,1');

    // Devices for push notifications.
    Route::post('devices', [ApiDeviceController::class, 'store']);
    Route::delete('devices', [ApiDeviceController::class, 'destroy']);

    Route::get('notifications', [ApiNotificationController::class, 'index']);
    Route::post('notifications/read-all', [ApiNotificationController::class, 'markAllRead']);
    Route::post('notifications/{id}/read', [ApiNotificationController::class, 'markRead'])
        ->whereNumber('id');
    Route::delete('notifications/{id}', [ApiNotificationController::class, 'destroy'])
        ->whereNumber('id');

    // KYC.
    Route::get('kyc', [ApiKycController::class, 'show']);
    Route::post('kyc', [ApiKycController::class, 'submit'])
        ->middleware('throttle:5,1');

    // Favourites.
    Route::get('favourites', [ApiFavouriteController::class, 'index']);
    Route::post('favourites', [ApiFavouriteController::class, 'store'])
        ->middleware('throttle:20,1');
    Route::delete('favourites/{id}', [ApiFavouriteController::class, 'destroy'])
        ->whereNumber('id');

    // Promo codes.
    Route::get('promo', [ApiPromoController::class, 'index']);
    Route::post('promo/quote', [ApiPromoController::class, 'quote'])
        ->middleware('throttle:20,1');
    Route::post('promo/redeem', [ApiPromoController::class, 'redeem'])
        ->middleware('throttle:5,1');

    // Loyalty points.
    Route::get('loyalty', [ApiLoyaltyController::class, 'index']);
    Route::post('loyalty/redeem', [ApiLoyaltyController::class, 'redeem'])
        ->middleware('throttle:10,1');

    // Teams.
    Route::get('teams', [ApiTeamController::class, 'index']);
    Route::post('teams', [ApiTeamController::class, 'store']);
    Route::post('teams/{id}/invite', [ApiTeamController::class, 'invite'])
        ->whereNumber('id');
    Route::post('teams/{id}/fund', [ApiTeamController::class, 'fund'])
        ->whereNumber('id')
        ->middleware('transaction.pin');
    Route::post('teams/{id}/withdraw', [ApiTeamController::class, 'withdraw'])
        ->whereNumber('id')
        ->middleware('transaction.pin');
    Route::post('teams/{id}/settings', [ApiTeamController::class, 'updateSettings'])
        ->whereNumber('id');
    Route::post('teams/{id}/members/{memberId}', [ApiTeamController::class, 'updateMember'])
        ->whereNumber('id')
        ->whereNumber('memberId');
    Route::delete('teams/{id}/members/{memberId}', [ApiTeamController::class, 'removeMember'])
        ->whereNumber('id')
        ->whereNumber('memberId');
    Route::post('teams/{id}/requests/{requestId}/approve', [ApiTeamController::class, 'approveRequest'])
        ->whereNumber('id')
        ->whereNumber('requestId')
        ->middleware('transaction.pin');
    Route::post('teams/{id}/requests/{requestId}/reject', [ApiTeamController::class, 'rejectRequest'])
        ->whereNumber('id')
        ->whereNumber('requestId');
});

// Automation: reminders, scheduled purchases, price and stock alerts.
Route::middleware('auth:sanctum')->prefix('automation')->group(function () {
    Route::get('reminders', [ApiBillReminderController::class, 'index']);
    Route::post('reminders', [ApiBillReminderController::class, 'store'])
        ->middleware('throttle:10,1');
    Route::put('reminders/{id}', [ApiBillReminderController::class, 'update'])
        ->whereNumber('id');
    Route::post('reminders/{id}/toggle', [ApiBillReminderController::class, 'toggle'])
        ->whereNumber('id');
    Route::delete('reminders/{id}', [ApiBillReminderController::class, 'destroy'])
        ->whereNumber('id');

    Route::get('schedules', [ApiScheduledPurchaseController::class, 'index']);
    Route::post('schedules', [ApiScheduledPurchaseController::class, 'store'])
        ->middleware('throttle:10,1');
    Route::post('schedules/{id}/toggle', [ApiScheduledPurchaseController::class, 'toggle'])
        ->whereNumber('id');
    Route::delete('schedules/{id}', [ApiScheduledPurchaseController::class, 'destroy'])
        ->whereNumber('id');

    Route::get('price-alerts', [ApiPriceAlertController::class, 'index']);
    Route::post('price-alerts', [ApiPriceAlertController::class, 'store'])
        ->middleware('throttle:20,1');
    Route::post('price-alerts/{id}/toggle', [ApiPriceAlertController::class, 'toggle'])
        ->whereNumber('id');
    Route::delete('price-alerts/{id}', [ApiPriceAlertController::class, 'destroy'])
        ->whereNumber('id');

    Route::get('stock-alerts', [ApiStockAlertController::class, 'index']);
    Route::post('stock-alerts', [ApiStockAlertController::class, 'store'])
        ->middleware('throttle:20,1');
    Route::post('stock-alerts/{id}/toggle', [ApiStockAlertController::class, 'toggle'])
        ->whereNumber('id');
    Route::delete('stock-alerts/{id}', [ApiStockAlertController::class, 'destroy'])
        ->whereNumber('id');
});

// Data PINs and DataDial.
Route::middleware('auth:sanctum')->group(function () {
    Route::get('data-pins/sizes', [ApiDataPinController::class, 'sizes']);
    Route::post('data-pins/lookup', [ApiDataPinController::class, 'lookup'])
        ->middleware('throttle:10,1');
    Route::post('data-pins/redeem', [ApiDataPinController::class, 'redeem'])
        ->middleware(['throttle:5,1', 'transaction.pin']);
    Route::get('data-pins', [ApiDataPinController::class, 'index']);
    Route::get('data-pins/{id}', [ApiDataPinController::class, 'show'])
        ->whereNumber('id');
    Route::post('data-pins', [ApiDataPinController::class, 'purchase'])
        ->middleware(['throttle:10,1', 'transaction.pin']);
    Route::delete('data-pins/{id}', [ApiDataPinController::class, 'destroy'])
        ->whereNumber('id');

    Route::get('data-dial', [ApiDataDialController::class, 'index']);
    Route::post('data-dial', [ApiDataDialController::class, 'store'])
        ->middleware('throttle:20,1');
    Route::delete('data-dial/{id}', [ApiDataDialController::class, 'destroy'])
        ->whereNumber('id');
});

// Public transaction lookup by transaction ID or provider reference only.
Route::get('transactions/lookup', [transactController::class, 'apiTransactionLookup'])
    ->middleware('throttle:30,1');

// Latest active admin announcement shown when the app opens.
Route::get('announcements/active', [ApiAnnouncementController::class, 'active'])
    ->middleware('throttle:60,1');

// Verify a gateway payment and fulfil the order.
Route::post('payments/verify', [ApiPaymentController::class, 'verify'])
    ->middleware('throttle:20,1');

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('/transactions/search', [transactController::class, 'apiTransactions']);
    Route::get('transactions/{id}', [transactController::class, 'apiTransactionDetails'])
        ->whereNumber('id');
    Route::post('transactions/{id}/repeat', [transactController::class, 'apiRepeatPurchase'])
        ->whereNumber('id');
    Route::post('auth/signout', [LogoutApi::class, 'apiLogout']);

    // profile routes
    Route::get('profile', [ProfileController::class, 'apiProfile']);
    Route::post('profile/update', [ProfileController::class, 'apiUpdateProfile']);
    Route::get('settings', [ProfileController::class, 'apiSettings']);
    Route::post('settings', [ProfileController::class, 'apiUpdateSettings']);
    Route::post('auth/signout-all', [ProfileController::class, 'apiLogoutAll']);
    Route::post('profile/password/change', [ProfileController::class, 'apiChangePassword']);
    Route::post('profile/delete', [ProfileController::class, 'apiDeleteProfile']);
});
