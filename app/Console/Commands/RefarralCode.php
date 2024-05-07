<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RefarralCode extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:refarral-code';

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
        // Retrieve users meeting the conditions
        $users = User::where('status', 'active')
            ->whereNotNull('email_verified_at')
            ->whereNull('referral') // only select users with null referral
            ->get();


        // Loop through each user and update referral column
        foreach ($users as $user) {
            $user->update(['referral' => Str::random(6)]);
        }

        // // Optionally, log the updated users
        // foreach ($users as $user) {
        //     Log::info('Updated referral for user: ' . $user->email);
        // }
    }
}
