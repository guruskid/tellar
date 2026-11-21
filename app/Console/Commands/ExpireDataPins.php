<?php

namespace App\Console\Commands;

use App\Models\DataPin;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Console\Command;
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
            $remaining = $pin->remainingRedemptions();
            $refund = (int) $pin->price * $remaining;

            if ($refund > 0 && $pin->user_id) {
                $wallet = Wallet::where('user_id', $pin->user_id)->lockForUpdate()->first();
                if ($wallet) {
                    $wallet->increment('current_balance', $refund);
                    Transaction::create([
                        'user_id' => $pin->user_id,
                        'order_id' => 'DPXPR-' . Str::upper(Str::random(8)),
                        'email' => $pin->user?->email ?? '',
                        'status' => 'success',
                        'amount' => $refund,
                        'channel' => 'datapin',
                        'type' => 'DataPin expiry refund',
                        'reference' => $pin->purchase_order_id,
                        'customer' => 'DataPin refund',
                        'paid_at' => now(),
                    ]);
                }

                $user = $pin->user;
                if ($user && $user->email) {
                    try {
                        Mail::raw(
                            "Your DataPin (ending in {$pin->code_suffix}) has expired. "
                            . "Unused redemptions: {$remaining}. "
                            . "NGN " . number_format($refund) . " has been refunded to your wallet.",
                            function ($message) use ($user) {
                                $message->to($user->email)->subject('DataPin expired - refund issued');
                            }
                        );
                    } catch (\Throwable $e) {
                        // ignore mail failures
                    }
                }
            }

            $pin->update(['status' => 'expired', 'redeemed_at' => now(), 'refunded_amount' => $refund]);
            $count++;
        }

        $this->info("Expired {$count} DataPin(s).");

        return Command::SUCCESS;
    }
}
