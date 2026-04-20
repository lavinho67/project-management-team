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
        // Send deadline reminder notifications every day at 00:00
        $schedule->command('send:deadline-reminders')
            ->dailyAt('00:00')
            ->name('send_deadline_reminders')
            ->withoutOverlapping()
            ->onSuccess(function () {
                \Log::info('✅ Deadline reminders sent successfully at ' . now());
            })
            ->onFailure(function () {
                \Log::error('❌ Deadline reminders failed at ' . now());
            });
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
