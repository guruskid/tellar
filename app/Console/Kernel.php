<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('app:update-data-price')->everyThirtyMinutes();
        $schedule->command('app:delete-inactive-users')->everyMinute();
        $schedule->command('app:update-transaction')->everyMinute();
        $schedule->command('app:calculate-cashback')->everyTwoMinutes();
        $schedule->command('app:pay-back')->monthly();
        $schedule->command('app:referral-reward')->everyThirtyMinutes();
        // $schedule->command('app:refarral-code')->everyMinute();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
