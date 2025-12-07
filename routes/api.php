<?php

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
Route::post('auth/signup', [App\Http\Controllers\Auth\RegisterController::class, 'apiRegister']);
Route::post('auth/signup/{referral}', [App\Http\Controllers\Auth\RegisterController::class, 'registerWithReferral']);
Route::post('auth/signin', [App\Http\Controllers\Auth\LoginController::class, 'apiLogin']);
Route::post('auth/forget', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'apiSendResetLinkEmail']);
Route::post('auth/otp/verify', [App\Http\Controllers\Auth\OtpController::class, 'apiVerifyOtp']);
Route::post('auth/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'apiReset']);
Route::post('auth/otp/resend', [App\Http\Controllers\Auth\OtpController::class, 'apiResendOtp']);
Route::post('auth/otp/complete', [App\Http\Controllers\Auth\OtpController::class, 'completeRegistration']);

// Route::get('airtimenonuser', [App\Http\Controllers\Airtime::class, 'apiAirtime']);
Route::post('airtime', [App\Http\Controllers\Airtime::class, 'apiAirtime']);
Route::post('data', [App\Http\Controllers\Data::class, 'apiData']);
Route::get('dataplan', [App\Http\Controllers\Data::class, 'getDataPlans']);
Route::post('electric', [App\Http\Controllers\Electricity::class, 'apiElectricity']);
Route::post('electric/validate', [App\Http\Controllers\Electricity::class, 'electvent']);
Route::get('electric/providers', [App\Http\Controllers\Electricity::class, 'getElectricityProviders']);
Route::get('/transactions/search', [App\Http\Controllers\transactController::class, 'apiTransactions']);
Route::get('dashboard', [App\Http\Controllers\ProfileController::class, 'apiDashboard']);
Route::get('onboarding', [App\Http\Controllers\SliderController::class, 'getOnboardingSliders']);


Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::post('auth/signout', [App\Http\Controllers\Auth\LogoutApi::class, 'apiLogout']);

    //profile routes
    Route::get('profile', [App\Http\Controllers\ProfileController::class, 'apiProfile']);
    Route::post('profile/update', [App\Http\Controllers\ProfileController::class, 'apiUpdateProfile']);
    Route::post('profile/password/change', [App\Http\Controllers\ProfileController::class, 'apiChangePassword']);
    Route::post('profile/delete', [App\Http\Controllers\ProfileController::class, 'apiDeleteProfile']);
    Route::post('profile/restore', [App\Http\Controllers\ProfileController::class, 'apiRestoreProfile']);
});
