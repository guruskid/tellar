<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\UserNotification;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;

class SendLowBalanceAlerts extends Command
{
    protected $signature = 'app:send-low-balance-alerts';

    protected $description = 'Notify customers whose wallet balance is below the configured threshold';

    public function handle(): int
    {
        $threshold = (float) config('tellar.low_balance_threshold', 0);

        if ($threshold <= 0) {
            return self::SUCCESS;
        }

        $users = User::with('wallet')->get()->filter(function (User $user) use ($threshold) {
            return $user->wallet
                && $user->notify_low_balance
                && (float) $user->wallet->current_balance < $threshold;
        });

        foreach ($users as $user) {
            $alreadyNotified = UserNotification::where('user_id', $user->id)
                ->where('type', 'low_balance')
                ->where('created_at', '>=', now()->subDay())
                ->exists();

            if ($alreadyNotified) {
                continue;
            }

            $balance = number_format((float) $user->wallet->current_balance, 2);
            app(NotificationService::class)->send(
                $user,
                'low_balance',
                'Your Tellar wallet balance is low',
                'Your current balance is NGN ' . $balance . '. Top up your wallet to keep paying bills without interruptions.',
                route('account'),
                ['in_app', 'email', 'whatsapp']
            );
        }

        return self::SUCCESS;
    }
}
