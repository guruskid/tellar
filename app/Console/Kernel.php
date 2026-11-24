<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('app:update-data-price')->everyThirtyMinutes();
        $schedule->command('app:delete-inactive-users')->everyMinute();
        $schedule->command('app:update-transaction')->everyMinute()->withoutOverlapping();
        $schedule->command('app:calculate-cashback')->everyTwoMinutes()->withoutOverlapping();
        $schedule->command('app:pay-back')->monthly()->withoutOverlapping();
        $schedule->command('app:referral-reward')->everyThirtyMinutes()->withoutOverlapping();
        $schedule->command('app:send-bill-reminders')->everyMinute()->withoutOverlapping();
        $schedule->command('app:process-autopay-reminders')->everyMinute()->withoutOverlapping();
        $schedule->command('app:sync-support-mailbox')->everyFiveMinutes()->withoutOverlapping();
        $schedule->command('app:send-email-campaigns')->everyMinute()->withoutOverlapping();
        $schedule->command('app:send-broadcasts')->everyMinute()->withoutOverlapping();
        $schedule->command('app:check-kyc-expiry')->dailyAt('02:00')->withoutOverlapping();
        $schedule->command('app:check-price-alerts')->dailyAt('09:00')->withoutOverlapping();
        $schedule->command('app:check-back-in-stock')->everyThirtyMinutes()->withoutOverlapping();
        $schedule->command('app:run-scheduled-purchases')->everyFifteenMinutes()->withoutOverlapping();
        $schedule->command('app:retry-webhook-deliveries')->everyFiveMinutes()->withoutOverlapping();
        $schedule->command('app:import-broadcast-contacts')->everyMinute()->withoutOverlapping();
        $schedule->command('app:reconcile-wallets')->everyFifteenMinutes()->withoutOverlapping();
        $schedule->command('app:reconcile-provider-payments')->hourly()->withoutOverlapping();
        $schedule->command('app:send-low-balance-alerts')->hourly()->withoutOverlapping();
        $schedule->command('app:escalate-support-cases')->hourly()->withoutOverlapping();
        $schedule->command('app:send-datapin-expiry-reminders')->dailyAt('08:00')->withoutOverlapping();
        $schedule->command('app:send-birthday-greetings')->dailyAt('08:05')->withoutOverlapping();
        $schedule->command('datapins:expire')->hourly()->withoutOverlapping();
        // $schedule->command('app:refarral-code')->everyMinute();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
