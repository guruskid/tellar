<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\WhatsAppService;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Jobs\SendWhatsAppJob;

class SendWhatsAppMessages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-whats-app-messages';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send WhatsApp messages from an Excel sheet and remove sent numbers.';

    /**
     * Execute the console command.
     */

    public function handle()
    {
        $this->info('Queueing WhatsApp messages...');

        $users = User::whereNull('whatsapp_sent_at')
            ->whereNotNull('whatsappNumber')
            ->get();

        $delay = 0;

        foreach ($users as $user) {

            SendWhatsAppJob::dispatch($user)
                ->delay(now()->addSeconds($delay));

            $delay += 10; // 10 seconds spacing
        }

        $this->info('All messages queued successfully.');

        return Command::SUCCESS;
    }
}
