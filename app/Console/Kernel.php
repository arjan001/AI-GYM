<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Session reminders every day at 09:00
        $schedule->command('notifications:send-scheduled --type=session-reminder')
            ->dailyAt('09:00');

        // Feedback requests every day at 20:00
        $schedule->command('notifications:send-scheduled --type=feedback-request')
            ->dailyAt('20:00');

        // Motivation messages every 3 days at 18:00
        $schedule->command('notifications:send-scheduled --type=motivation')
            ->cron('0 18 */3 * *');

        // Exercise tips every Monday at 10:00
        $schedule->command('notifications:send-scheduled --type=exercise-tips')
            ->weeklyOn(1, '10:00');

        // Cleanup: prune old logs weekly
        $schedule->command('logs:clear')->weeklyOn(7, '02:00');
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}