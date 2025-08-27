<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Apply user rankings daily at 02:00 server time
        $schedule->command('rankings:apply')->dailyAt('02:00')->withoutOverlapping();
        // Pay ranking salaries monthly on the 1st at 02:30
        $schedule->command('rankings:pay-salaries')->monthlyOn(1, '02:30')->withoutOverlapping();
        // Heartbeat every minute to detect if scheduler is running
        $schedule->command('scheduler:heartbeat')->everyMinute()->withoutOverlapping();
        // Credit profits daily at 00:10
        $schedule->command('profits:credit-daily')->dailyAt('00:10')->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}


