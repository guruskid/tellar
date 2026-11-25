<?php

namespace App\Console\Commands;

use App\Models\DataPin;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ExpireDataPins extends Command
{
    protected $signature = 'datapins:expire';
    protected $description = 'Expire stale DataPins and refund unused redemption value to creators.';

    public function handle(): int
    {
        $expired = DataPin::where('status', 'unused')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();

        $count = 0;
        foreach ($expired as $pin) {
            $expiry = DB::transaction(function () use ($pin) {
                $lockedPin = DataPin::whereKey($pin->id)->lockForUpdate()->first();
                if (! $lockedPin || $lockedPin->status !== 'unused' || ! $lockedPin->expires_at || $lockedPin->expires_at->isFuture()) {
                    return null;
                }

                $remaining = $lockedPin->remainingRedemptions();
                $refund = (int) $lockedPin->price * $remaining;
                $user = $lockedPin->user;

                if ($refund > 0 && $lockedPin->user_id) {
                    $wallet = Wallet::where('user_id', $lockedPin->user_id)->lockForUpdate()->first();
                    if (! $wallet) {
                        return null;
                    }

                    $wallet->increment('current_balance', $refund);
                    Transaction::create([
                        'user_id' => $lockedPin->user_id,
                        'order_id' => 'DPXPR-' . Str::upper(Str::random(8)),
                        'email' => $user?->email ?? '',
                        'status' => 'success',
                        'amount' => $refund,
                        'channel' => 'datapin',
                        'type' => 'DataPin expiry refund',
                        'reference' => $lockedPin->purchase_order_id,
                        'customer' => 'DataPin refund',
                        'paid_at' => now(),
                    ]);
                }

                $lockedPin->update([
                    'status' => 'expired',
                    'redeemed_at' => now(),
                    'refunded_amount' => $refund > 0 && $lockedPin->user_id ? $refund : 0,
                ]);

                return ['remaining' => $remaining, 'refund' => $refund, 'user' => $user, 'suffix' => $lockedPin->code_suffix];
            });

            if ($expiry === null) {
                continue;
            }

            $user = $expiry['user'];
            if ($expiry['refund'] > 0 && $user && $user->email) {
                try {
                    Mail::raw(
                        "Your DataPin (ending in {$expiry['suffix']}) has expired. "
                        . "Unused redemptions: {$expiry['remaining']}. "
                        . "NGN " . number_format($expiry['refund']) . " has been refunded to your wallet.",
                        function ($message) use ($user) {
                            $message->to($user->email)->subject('DataPin expired - refund issued');
                        }
                    );
                } catch (\Throwable $e) {
                    // A mail failure must not roll back or repeat the wallet refund.
                }
            }

            $count++;
        }

        $this->info("Expired {$count} DataPin(s).");

        return Command::SUCCESS;
    }
}
