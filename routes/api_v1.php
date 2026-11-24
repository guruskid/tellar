<?php

use App\Http\Controllers\Api\V1\ApiAccessController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CatalogController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\EsimController;
use App\Http\Controllers\Api\V1\FavouriteController;
use App\Http\Controllers\Api\V1\InfoController;
use App\Http\Controllers\Api\V1\KycController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\ProfileController;
use App\Http\Controllers\Api\V1\PurchaseController;
use App\Http\Controllers\Api\V1\SupportController;
use App\Http\Controllers\Api\V1\TransactionController;
use App\Http\Controllers\Api\V1\TransactionPinController;
use App\Http\Controllers\Api\V1\WalletController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Mobile API (v1)
|--------------------------------------------------------------------------
|
| Versioned JSON API used by the Tellar mobile application. All responses use
| the envelope documented in App\Support\ApiResponse. Authenticated routes
| accept a Sanctum bearer token: Authorization: Bearer <token>.
|
*/

Route::get('/', InfoController::class)->name('info');

Route::prefix('auth')->name('auth.')->group(function () {
    Route::post('register', [AuthController::class, 'register'])
        ->middleware('throttle:6,1')->name('register');
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')->name('login');
    Route::post('email/verify', [AuthController::class, 'verifyEmail'])
        ->middleware('throttle:10,1')->name('email.verify');
    Route::post('email/resend', [AuthController::class, 'resendVerification'])
        ->middleware('throttle:6,1')->name('email.resend');
    Route::post('two-factor/verify', [AuthController::class, 'twoFactorVerify'])
        ->middleware('throttle:10,1')->name('two-factor.verify');
    Route::post('forgot-password', [AuthController::class, 'forgotPassword'])
        ->middleware('throttle:6,1')->name('password.forgot');
    Route::post('reset-password/verify', [AuthController::class, 'verifyResetCode'])
        ->middleware('throttle:10,1')->name('password.verify-code');
    Route::post('reset-password', [AuthController::class, 'resetPassword'])
        ->middleware('throttle:6,1')->name('password.reset');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [AuthController::class, 'me'])->name('me');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::post('logout-all', [AuthController::class, 'logoutAll'])->name('logout-all');
        Route::post('change-password', [AuthController::class, 'changePassword'])->name('password.change');
    });
});

// Public catalogue and marketing content.
Route::get('dashboard', [DashboardController::class, 'show'])->name('dashboard');
Route::get('content/onboarding', [DashboardController::class, 'onboarding'])->name('content.onboarding');
Route::get('catalog/networks', [CatalogController::class, 'networks'])->name('catalog.networks');
Route::get('catalog/data-plans', [CatalogController::class, 'dataPlans'])->name('catalog.data-plans');
Route::get('catalog/electricity-providers', [CatalogController::class, 'electricityProviders'])->name('catalog.electricity-providers');
Route::post('catalog/electricity/validate-meter', [CatalogController::class, 'validateMeter'])
    ->middleware('throttle:20,1')->name('catalog.electricity.validate-meter');
Route::get('catalog/esim-plans', [CatalogController::class, 'esimPlans'])->name('catalog.esim-plans');

Route::middleware('auth:sanctum')->group(function () {
    // Profile.
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Transaction PIN used to approve purchases and transfers.
    Route::get('transaction-pin', [TransactionPinController::class, 'status'])->name('transaction-pin.status');
    Route::post('transaction-pin', [TransactionPinController::class, 'store'])->middleware('throttle:10,1')->name('transaction-pin.store');
    Route::post('transaction-pin/verify', [TransactionPinController::class, 'verify'])->middleware('throttle:10,1')->name('transaction-pin.verify');

    // Wallet and ledger.
    Route::get('wallet', [WalletController::class, 'show'])->name('wallet.show');
    Route::get('wallet/statement', [WalletController::class, 'statement'])->name('wallet.statement');
    Route::post('wallet/top-up', [WalletController::class, 'topUp'])
        ->middleware('throttle:10,1')->name('wallet.top-up');

    // Transactions.
    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/{identifier}', [TransactionController::class, 'show'])->name('transactions.show');

    // Purchases.
    Route::post('purchases/airtime', [PurchaseController::class, 'airtime'])
        ->middleware(['throttle:20,1', 'transaction.pin'])->name('purchases.airtime');
    Route::post('purchases/data', [PurchaseController::class, 'data'])
        ->middleware(['throttle:20,1', 'transaction.pin'])->name('purchases.data');
    Route::post('purchases/electricity', [PurchaseController::class, 'electricity'])
        ->middleware(['throttle:20,1', 'transaction.pin'])->name('purchases.electricity');
    Route::post('purchases/esim/{plan}', [EsimController::class, 'purchase'])
        ->whereNumber('plan')->middleware(['throttle:10,1', 'transaction.pin'])->name('purchases.esim');

    // Notifications.
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('notifications/{id}/read', [NotificationController::class, 'markRead'])->whereNumber('id')->name('notifications.read');
    Route::delete('notifications/{id}', [NotificationController::class, 'destroy'])->whereNumber('id')->name('notifications.destroy');

    // KYC.
    Route::get('kyc', [KycController::class, 'show'])->name('kyc.show');
    Route::post('kyc', [KycController::class, 'submit'])->middleware('throttle:5,1')->name('kyc.submit');

    // Saved recipients.
    Route::get('favourites', [FavouriteController::class, 'index'])->name('favourites.index');
    Route::post('favourites', [FavouriteController::class, 'store'])->name('favourites.store');
    Route::delete('favourites/{id}', [FavouriteController::class, 'destroy'])->whereNumber('id')->name('favourites.destroy');

    // Support.
    Route::get('support-cases', [SupportController::class, 'index'])->name('support-cases.index');
    Route::post('support-cases', [SupportController::class, 'store'])->name('support-cases.store');
    Route::get('support-cases/{id}', [SupportController::class, 'show'])->whereNumber('id')->name('support-cases.show');

    // Owned eSIMs.
    Route::get('esims', [EsimController::class, 'index'])->name('esims.index');
    Route::get('esims/{id}', [EsimController::class, 'show'])->whereNumber('id')->name('esims.show');
    Route::post('esims/{id}/suspend', [EsimController::class, 'suspend'])->whereNumber('id')->name('esims.suspend');
    Route::post('esims/{id}/resume', [EsimController::class, 'resume'])->whereNumber('id')->name('esims.resume');
    Route::post('esims/{id}/renew', [EsimController::class, 'renew'])->whereNumber('id')->middleware('transaction.pin')->name('esims.renew');

    // Developer access.
    Route::get('api-tokens', [ApiAccessController::class, 'tokens'])->name('api-tokens.index');
    Route::post('api-tokens', [ApiAccessController::class, 'createToken'])->name('api-tokens.store');
    Route::delete('api-tokens/{id}', [ApiAccessController::class, 'destroyToken'])->whereNumber('id')->name('api-tokens.destroy');
    Route::get('api-usage', [ApiAccessController::class, 'usage'])->name('api-usage');
    Route::get('webhooks', [ApiAccessController::class, 'webhooks'])->name('webhooks.index');
    Route::post('webhooks', [ApiAccessController::class, 'createWebhook'])->name('webhooks.store');
    Route::delete('webhooks/{id}', [ApiAccessController::class, 'destroyWebhook'])->whereNumber('id')->name('webhooks.destroy');
});
