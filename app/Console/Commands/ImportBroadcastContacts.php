<?php

namespace App\Console\Commands;

use App\Models\BroadcastCampaign;
use App\Services\BroadcastService;
use Illuminate\Console\Command;

class ImportBroadcastContacts extends Command
{
    protected $signature = 'app:import-broadcast-contacts';

    protected $description = 'Import uploaded CSV contact lists into broadcast campaigns';

    public function handle(BroadcastService $service): int
    {
        BroadcastCampaign::where('status', 'importing')
            ->orderBy('id')
            ->limit(10)
            ->get()
            ->each(function (BroadcastCampaign $campaign) use ($service) {
                $service->importCampaignRecipients($campaign);
            });

        return self::SUCCESS;
    }
}
