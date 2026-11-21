<?php

namespace App\Console\Commands;

use App\Models\DataPin;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendDataPinExpiryReminders extends Command
{
    protected $signature = 'app:send-datapin-expiry-reminders';

    protected $description = 'Remind customers about DataPins expiring soon';

    public function handle(): int
    {
        $pins = DataPin::where('status', 'unused')
            ->whereNotNull('expires_at')
            ->whereBetween('expires_at', [now(), now()->addDays(7)])
            ->with('user')
            ->get()
            ->groupBy('user_id');

        foreach ($pins as $userId => $userPins) {
            $user = $userPins->first()->user;
            if (! $user) {
                continue;
            }

            $count = $userPins->count();
            $earliest = $userPins->min('expires_at');

            app(NotificationService::class)->send(
                $user,
                'datapin',
                'DataPin expiry reminder',
                $count . ' unused DataPin' . ($count === 1 ? '' : 's') . ' expire by ' . \Carbon\Carbon::parse($earliest)->format('M d, Y') . '. Redeem or share them before they expire.',
                route('account.datapin')
            );
        }

        return self::SUCCESS;
    }
}
