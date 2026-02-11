<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\WhatsappApi;
use App\Models\TelegramApi;
use Carbon\Carbon;

class DeleteInactiveUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-inactive-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    // public function handle()
    // {
    //     $threshold = Carbon::now()->subMinutes(5);

    //     $telegramUsersToDelete = TelegramApi::where('updated_at', '<=', $threshold)->get();
    //     $whatsappUsersToDelete = WhatsappApi::where('updated_at', '<=', $threshold)->get();

    //     $usersToDelete = $telegramUsersToDelete->merge($whatsappUsersToDelete);

    //     foreach ($usersToDelete as $user) {
    //         $user->delete();
    //     }
    // }

    public function handle()
    {
        $threshold = Carbon::now()->subMinutes(5);

        // Process Telegram users in chunks
        TelegramApi::where('updated_at', '<=', $threshold)
            ->chunk(100, function ($telegramUsers) {
                foreach ($telegramUsers as $user) {
                    $user->delete();
                }
            });

        // Process WhatsApp users in chunks
        WhatsappApi::where('updated_at', '<=', $threshold)
            ->chunk(100, function ($whatsappUsers) {
                foreach ($whatsappUsers as $user) {
                    $user->delete();
                }
            });
    }
}
