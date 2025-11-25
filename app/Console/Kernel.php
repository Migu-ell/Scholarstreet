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
        // Auto-graduate scholars whose end_date has passed - runs daily at midnight
        // DISABLED: This feature has been temporarily disabled as it requires 24/7 server uptime
        // $schedule->command('scholars:graduate-expired')
        //     ->daily()
        //     ->at('00:00')
        //     ->withoutOverlapping();
        
        // Prune notifications older than 180 days monthly on the 1st at 02:00
        $schedule->command('notifications:prune --days=180')
            ->monthlyOn(1, '02:00')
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

    protected $routeMiddleware = [
        'student' => \App\Http\Middleware\StudentMiddleware::class,
    ];
}
