<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\WhatsappApi;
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
    public function handle()
    {
        $threshold = Carbon::now()->subMinutes(5);

        $usersToDelete = WhatsappApi::where('updated_at', '<=', $threshold)->get();

        foreach ($usersToDelete as $user) {
            $user->delete();
            $this->info("User deleted: $user->email");
        }

        $this->info('Inactive users deleted.');
    }
}
