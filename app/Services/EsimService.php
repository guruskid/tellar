<?php

namespace App\Services;

use App\Models\Esim;
use App\Models\EsimPlan;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Services\Esim\EsimProviderInterface;
use App\Services\Esim\SandboxEsimProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EsimService
{
    public function provider(): EsimProviderInterface
    {
        $name = config('tellar.esim.provider', 'sandbox');

        return match ($name) {
            'sandbox' => new SandboxEsimProvider(),
            default => new SandboxEsimProvider(),
        };
    }

    /**
     * @throws \RuntimeException
     */
    public function purchase(User $user, EsimPlan $plan, ?Wallet $wallet = null, string $channel = 'wallet'): Esim
    {
        if (! $plan->active) {
            throw new \RuntimeException('This eSIM plan is no longer available.');
        }

        $wallet = $wallet ?: $user->wallet;

        if (! $wallet) {
            throw new \RuntimeException('You need a wallet to purchase an eSIM.');
        }

        if ((float) $wallet->current_balance < (float) $plan->price) {
            throw new \RuntimeException('Insufficient wallet balance for this eSIM.');
        }

        return DB::transaction(function () use ($user, $plan, $wallet, $channel) {
            $lockedWallet = Wallet::whereKey($wallet->id)->lockForUpdate()->firstOrFail();
            $lockedPlan = EsimPlan::whereKey($plan->id)->lockForUpdate()->firstOrFail();

            if (! $lockedPlan->active) {
                throw new \RuntimeException('This eSIM plan is no longer available.');
            }

            if ((float) $lockedWallet->current_balance < (float) $lockedPlan->price) {
                throw new \RuntimeException('Insufficient wallet balance for this eSIM.');
            }

            $order_id = 'ESIM-' . Str::upper(Str::random(8));

            $provisioned = $this->provider()->provision($lockedPlan, $user);

            $transaction = Transaction::create([
                'user_id' => $user->id,
                'order_id' => $order_id,
                'email' => $user->email,
                'status' => 'success',
                'amount' => $lockedPlan->price,
                'channel' => $channel,
                'type' => 'eSIM purchase - ' . $lockedPlan->name,
                'customer' => $user->email,
                'paid_at' => now(),
            ]);

            $esim = Esim::create([
                'user_id' => $user->id,
                'esim_plan_id' => $lockedPlan->id,
                'provider' => $lockedPlan->provider,
                'order_id' => $order_id,
                'transaction_id' => (string) $transaction->id,
                'iccid' => $provisioned['iccid'],
                'msisdn' => $provisioned['msisdn'],
                'activation_code' => $provisioned['activation_code'],
                'qr_code_url' => $provisioned['qr_code_url'],
                'status' => 'active',
                'price' => $lockedPlan->price,
                'activated_at' => now(),
                'expires_at' => now()->addDays($lockedPlan->validity_days),
                'metadata' => $provisioned['metadata'],
            ]);

            $transaction->update(['reference' => $esim->iccid]);

            $lockedWallet->decrement('current_balance', $lockedPlan->price);

            return $esim->fresh(['plan', 'user']);
        });
    }
}
