<?php

namespace App\Services;

use App\Models\PaymentReceipt;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\RateLimiter;

class WalletCreditService
{
    public function __construct(private OperationalEventRecorder $events, private NotificationService $notifications)
    {
    }

    public function credit(string $provider, string $reference, User $user, float $amount, array $details): bool
    {
        $reference = trim($reference);
        // Wallet balances are stored as whole Naira; keep the receipt and ledger
        // amount identical to the balance change.
        $amount = (float) round($amount);
        if ($reference === '' || $amount <= 0) {
            $this->events->record('payment.credit_rejected', 'Wallet credit callback had an invalid reference or amount.', [
                'provider' => $provider,
                'user_id' => $user->id,
                'amount' => $amount,
            ], 'critical', $user->id);
            return false;
        }

        $hash = hash('sha256', strtolower($provider) . ':' . $reference);
        $now = now();
        $orderId = (string) ($details['order_id'] ?? Str::upper(Str::random(12)));

        $credited = DB::transaction(function () use ($provider, $reference, $user, $amount, $details, $hash, $now, $orderId) {
            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
            if (!$wallet) {
                $this->events->record('payment.credit_wallet_missing', 'Verified payment could not be credited because the customer wallet is missing.', [
                    'provider' => $provider,
                    'reference' => $reference,
                    'amount' => $amount,
                ], 'critical', $user->id);
                return false;
            }

            $inserted = DB::table('payment_receipts')->insertOrIgnore([
                'provider' => strtolower($provider),
                'external_reference' => $reference,
                'reference_hash' => $hash,
                'user_id' => $user->id,
                'order_id' => $orderId,
                'amount' => $amount,
                'status' => 'processing',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            if ($inserted !== 1) {
                $this->events->record('payment.duplicate_callback', 'A repeated payment callback was ignored.', [
                    'provider' => $provider,
                    'reference' => $reference,
                    'amount' => $amount,
                ], 'warning', $user->id);
                return false;
            }

            // Also guard replays of payments recorded before the receipt table was introduced.
            $priorCredit = Transaction::where('reference', $reference)
                ->where('user_id', $user->id)
                ->where(function ($query) {
                    $query->where('type', 'like', '%Wallet Top Up%')
                        ->orWhere('type', 'like', '%Bank Transfer%');
                })
                ->exists();
            if ($priorCredit) {
                DB::table('payment_receipts')->where('reference_hash', $hash)->update([
                    'status' => 'duplicate',
                    'updated_at' => now(),
                ]);
                $this->events->record('payment.duplicate_historical', 'A callback matching a previously recorded wallet credit was ignored.', [
                    'provider' => $provider,
                    'reference' => $reference,
                    'amount' => $amount,
                ], 'warning', $user->id);
                return false;
            }

            $wallet->increment('current_balance', (int) round($amount));
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'order_id' => $orderId,
                'email' => $user->email,
                'status' => $details['status'] ?? 'success',
                'amount' => $amount,
                'channel' => $details['channel'] ?? 'wallet',
                'type' => $details['type'] ?? 'Wallet Top Up',
                'reference' => $reference,
                'customer' => $details['customer'] ?? $user->number,
                'paid_at' => $details['paid_at'] ?? now(),
            ]);

            DB::table('payment_receipts')->where('reference_hash', $hash)->update([
                'transaction_id' => $transaction->id,
                'status' => 'credited',
                'credited_at' => now(),
                'updated_at' => now(),
            ]);

            return true;
        }, 3);

        if ($credited) {
            $this->notifications->send(
                $user,
                'wallet',
                'Wallet credited',
                'Your Tellar wallet was credited with NGN ' . number_format($amount, 2) . '. Reference: ' . $reference . '.',
                url('/account')
            );

            if ($amount >= 50000 && $user->kyc_status !== 'verified' && $user->kyc_status !== 'submitted') {
                $user->forceFill([
                    'kyc_status' => 'pending',
                    'kyc_verified_at' => null,
                ])->save();

                $this->notifications->send(
                    $user,
                    'kyc',
                    'Complete your KYC',
                    'A wallet credit of NGN ' . number_format($amount, 2) . ' requires identity verification. Please complete your KYC to keep your account unrestricted. Contact support if you need help.',
                    url('/account/profile#kyc'),
                    ['in_app', 'email', 'whatsapp', 'telegram']
                );

                $this->events->recordOnce('kyc.required_after_deposit', 'A high-value deposit requires KYC completion.', [
                    'user_id' => $user->id,
                    'reference' => $reference,
                    'amount' => $amount,
                ], 'info', $user->id);
            }

            $limitKey = 'wallet-credit-burst:' . $user->id;
            $burst = RateLimiter::tooManyAttempts($limitKey, 5);
            RateLimiter::hit($limitKey, 600);
            if ($amount >= 50000 || $burst) {
                $this->events->recordOnce('wallet.unusual_credit', 'A high-value or frequent wallet credit needs review.', [
                    'user_id' => $user->id,
                    'reference' => $reference,
                    'amount' => $amount,
                    'high_value' => $amount >= 50000,
                    'credit_burst' => $burst,
                ], 'warning', $user->id);
            }
        }

        return $credited;
    }
}
