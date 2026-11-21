<?php

namespace App\Console\Commands;

use App\Models\Dataprice;
use App\Models\PriceAlert;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class CheckPriceAlerts extends Command
{
    protected $signature = 'app:check-price-alerts';

    protected $description = 'Notify users when data plan prices drop below their thresholds';

    public function handle(NotificationService $notifications): int
    {
        PriceAlert::where('active', true)->get()->each(function (PriceAlert $alert) use ($notifications) {
            $minPrice = Dataprice::where('network', $alert->network)->min('price');
            if ($minPrice === null || (float) $minPrice > (float) $alert->threshold_price) {
                return;
            }

            if ($alert->last_notified_at && $alert->last_notified_at->isToday()) {
                return;
            }

            $user = $alert->user;
            if (! $user) {
                return;
            }

            $notifications->send(
                $user,
                'price_alert',
                'Price drop alert',
                "Data prices for {$alert->network} are now as low as NGN " . number_format((float) $minPrice, 2) . ", below your threshold of NGN " . number_format((float) $alert->threshold_price, 2) . ".",
                url('/data'),
                ['in_app', 'email']
            );

            $alert->update(['last_notified_at' => now()]);
        });

        return self::SUCCESS;
    }
}
