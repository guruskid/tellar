<?php

namespace App\Services;

use App\Models\PromoCode;
use App\Models\PromoRedemption;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CheckoutPromoService
{
    /**
     * Validate a checkout promo code and return the discount quote.
     *
     * @return array{valid: bool, code: string, promo: PromoCode|null, discount: float, payable: float, message: string|null}
     */
    public function quote(?string $code, ?User $user, string $service, float $amount): array
    {
        $amount = round(max(0, $amount), 2);
        $normalized = strtoupper(trim((string) $code));

        $quote = [
            'valid' => false,
            'code' => $normalized,
            'promo' => null,
            'discount' => 0.0,
            'payable' => $amount,
            'message' => null,
        ];

        if ($normalized === '') {
            return $quote;
        }

        if (! $user) {
            return $quote + ['message' => 'Sign in to use a promo code.'];
        }

        $promo = PromoCode::where('code', $normalized)->first();

        if (! $promo || ! $promo->isCheckout()) {
            return $quote + ['message' => 'This promo code is not valid for checkout.'];
        }

        if (! $promo->isValid()) {
            return $quote + ['promo' => $promo, 'message' => 'This promo code is inactive or has expired.'];
        }

        if (! $promo->appliesTo($service)) {
            return $quote + ['promo' => $promo, 'message' => 'This promo code cannot be used for ' . $service . '.'];
        }

        if ($promo->min_amount !== null && $amount < (float) $promo->min_amount) {
            return $quote + [
                'promo' => $promo,
                'message' => 'This promo code needs a minimum spend of NGN ' . number_format((float) $promo->min_amount, 2) . '.',
            ];
        }

        if ($promo->per_user_limit !== null
            && PromoRedemption::where('promo_code_id', $promo->id)->where('user_id', $user->id)->count() >= $promo->per_user_limit) {
            return $quote + ['promo' => $promo, 'message' => 'You have already used this promo code.'];
        }

        if ($promo->first_purchase_only && $this->hasCompletedPurchase($user)) {
            return $quote + ['promo' => $promo, 'message' => 'This promo code is only valid on your first purchase.'];
        }

        $discount = $promo->discountFor($amount);

        if ($discount <= 0) {
            return $quote + ['promo' => $promo, 'message' => 'This promo code has no discount value for this order.'];
        }

        return [
            'valid' => true,
            'code' => $normalized,
            'promo' => $promo,
            'discount' => $discount,
            'payable' => round(max(0, $amount - $discount), 2),
            'message' => 'Promo applied: NGN ' . number_format($discount, 2) . ' off.',
        ];
    }

    public function consume(
        PromoCode $promo,
        User $user,
        string $service,
        float $amount,
        float $discount,
        ?Transaction $transaction = null,
        ?string $orderId = null
    ): PromoRedemption {
        return DB::transaction(function () use ($promo, $user, $service, $amount, $discount, $transaction, $orderId) {
            $locked = PromoCode::whereKey($promo->id)->lockForUpdate()->firstOrFail();

            if ($locked->max_uses !== null && $locked->used_count >= $locked->max_uses) {
                throw new \RuntimeException('This promo code has reached its usage limit.');
            }

            $redemption = PromoRedemption::create([
                'promo_code_id' => $locked->id,
                'user_id' => $user->id,
                'bonus_amount' => 0,
                'amount_before' => $amount,
                'discount_amount' => $discount,
                'service' => $service,
                'order_id' => $orderId,
                'transaction_id' => $transaction?->id,
            ]);

            $locked->increment('used_count');

            return $redemption;
        });
    }

    private function hasCompletedPurchase(User $user): bool
    {
        return Transaction::query()
            ->where('user_id', $user->id)
            ->whereIn('channel', ['web', 'App', 'app', 'whatsapp', 'telegram', 'ussd'])
            ->whereIn(DB::raw('LOWER(status)'), ['success', 'successful', 'approved', 'delivered', 'completed'])
            ->exists();
    }
}
