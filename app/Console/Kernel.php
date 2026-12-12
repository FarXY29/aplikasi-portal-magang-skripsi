<?php

namespace App\Console;

use App\Models\AttendanceAttempt;
use App\Models\AuditLog;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('internship:complete-expired')->daily();
        $schedule->command('app:send-ending-notifications')->dailyAt('08:00');
        $schedule->command('backups:prune')->hourly();
        if (config('database.scheduled_backup_enabled', false)) {
            $schedule->command('backups:scheduled')->dailyAt('01:30');
        }

        // Pembersihan berkala untuk menjaga ukuran database tetap ramping
        $schedule->command('auth:clear-resets')->everyFifteenMinutes();
        $schedule->command('queue:prune-failed --hours=168')->weekly();
        $schedule->command('queue:prune-batches --hours=168')->weekly();

        if (config('database.prune_enabled', false)) {
            $schedule->command('model:prune', [
                '--model' => [
                    AttendanceAttempt::class,
                    AuditLog::class,
                ],
            ])->dailyAt('02:30');
            $schedule->command('notifications:prune')->weeklyOn(0, '03:00');
        }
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
