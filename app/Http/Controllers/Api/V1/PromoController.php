<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use App\Models\PromoRedemption;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Services\CheckoutPromoService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PromoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $redemptions = PromoRedemption::with('promoCode')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(fn (PromoRedemption $redemption) => [
                'id' => $redemption->id,
                'code' => $redemption->promoCode?->code,
                'bonus_amount' => (float) $redemption->bonus_amount,
                'created_at' => $redemption->created_at?->toIso8601String(),
            ])
            ->values();

        return ApiResponse::success($redemptions, 'Promo history retrieved successfully');
    }

    public function quote(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40'],
            'amount' => ['required', 'numeric', 'min:1'],
            'service' => ['required', 'in:airtime,data,electricity'],
        ]);

        $quote = app(CheckoutPromoService::class)->quote(
            $data['code'],
            $request->user(),
            $data['service'],
            (float) $data['amount']
        );

        if (! $quote['valid']) {
            return ApiResponse::error(
                $quote['message'] ?? 'This promo code is not valid for this purchase.',
                422,
                [],
                'invalid_promo_code'
            );
        }

        return ApiResponse::success([
            'code' => $quote['code'],
            'discount' => $quote['discount'],
            'payable' => $quote['payable'],
            'message' => $quote['message'],
        ], $quote['message']);
    }

    public function redeem(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40'],
            'amount' => ['nullable', 'numeric', 'min:100'],
        ]);

        $promoCode = PromoCode::where('code', strtoupper(trim($data['code'])))->first();

        if (! $promoCode || ! $promoCode->isValid()) {
            return ApiResponse::error('This promo code is invalid or expired.', 422, [], 'invalid_promo_code');
        }

        if ($promoCode->isCheckout()) {
            return ApiResponse::error('This code is applied at checkout, not as a wallet bonus.', 422, [], 'checkout_promo');
        }

        $user = $request->user();

        if (PromoRedemption::where('promo_code_id', $promoCode->id)->where('user_id', $user->id)->exists()) {
            return ApiResponse::error('You have already redeemed this promo code.', 422, [], 'promo_already_redeemed');
        }

        $bonus = (float) $promoCode->value;
        if ($promoCode->type === 'percent') {
            $baseAmount = (float) ($data['amount'] ?? 0);
            if ($baseAmount < 100) {
                return ApiResponse::error('Enter the purchase amount for a percentage promo code.', 422, [], 'promo_amount_required');
            }
            $bonus = round($baseAmount * ((float) $promoCode->value / 100), 2);
        }

        if ($bonus <= 0) {
            return ApiResponse::error('This promo code has no value.', 422, [], 'promo_no_value');
        }

        DB::transaction(function () use ($promoCode, $bonus, $user) {
            PromoRedemption::create([
                'promo_code_id' => $promoCode->id,
                'user_id' => $user->id,
                'bonus_amount' => $bonus,
            ]);

            $promoCode->increment('used_count');

            $wallet = Wallet::firstOrCreate(['user_id' => $user->id], [
                'current_balance' => 0,
                'previous_balance' => 0,
                'first_deposit' => 0,
                'last_deposit' => 0,
                'last_withdrawal' => 0,
                'total_deposits' => 0,
                'total_withdrawals' => 0,
                'total_earnings' => 0,
                'total_balance' => 0,
            ]);
            $wallet->increment('current_balance', $bonus);

            Transaction::create([
                'user_id' => $user->id,
                'order_id' => 'PROMO-'.Str::upper(Str::random(8)),
                'email' => $user->email,
                'status' => 'success',
                'amount' => $bonus,
                'channel' => 'promo',
                'type' => 'Promo Bonus',
                'reference' => $promoCode->code,
                'customer' => $user->number,
                'paid_at' => now(),
            ]);
        });

        return ApiResponse::success([
            'code' => $promoCode->code,
            'bonus_amount' => $bonus,
        ], 'Promo code redeemed. ₦'.number_format($bonus, 2).' added to your wallet.');
    }
}
