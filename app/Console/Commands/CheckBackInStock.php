<?php

namespace App\Console\Commands;

use App\Models\Dataprice;
use App\Models\NetworkStockState;
use App\Models\StockAlert;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class CheckBackInStock extends Command
{
    protected $signature = 'app:check-back-in-stock';

    protected $description = 'Notify users when a network comes back in stock';

    public function handle(NotificationService $notifications): int
    {
        $networks = Dataprice::distinct()->pluck('network');

        foreach ($networks as $network) {
            $inStock = Dataprice::where('network', $network)->exists();
            $state = NetworkStockState::firstOrNew(['network' => $network]);
            $wasInStock = (bool) $state->in_stock;

            if ($inStock && ! $wasInStock) {
                StockAlert::where('active', true)->where('network', $network)->get()->each(function (StockAlert $alert) use ($notifications, $network) {
                    $user = $alert->user;
                    if (! $user) {
                        return;
                    }

                    $notifications->send(
                        $user,
                        'stock_alert',
                        'Back in stock',
                        "Data plans for {$network} are available again.",
                        url('/data'),
                        ['in_app', 'email']
                    );

                    $alert->update(['last_notified_at' => now()]);
                });
            }

            $state->fill(['in_stock' => $inStock, 'checked_at' => now()])->save();
        }

        return self::SUCCESS;
    }
}
