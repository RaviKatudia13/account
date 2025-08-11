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
        // $schedule->command('inspire')->hourly();

        // Send due reminders daily at 9:00 AM
        $schedule->command('dues:send-reminders')
            ->dailyAt('11:00') // Changed from '09:00' by user
            ->withoutOverlapping()
            ->runInBackground();

        // Send payment collection reminders daily at 11:00 AM
        $schedule->command('payments:send-collection-reminders')
            ->dailyAt('11:00')
            ->withoutOverlapping()
            ->runInBackground();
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
