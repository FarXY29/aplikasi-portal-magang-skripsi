<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PruneReadNotifications extends Command
{
    protected $signature = 'notifications:prune
        {--days= : Retention window in days for read notifications (defaults to config database.prune_read_notifications_days)}
        {--dry-run : Report how many read notifications would be deleted without deleting them}';

    protected $description = 'Prune read database notifications older than the retention window while preserving unread notifications';

    public function handle(): int
    {
        $daysOption = $this->option('days');
        $days = max(1, (int) ($daysOption !== null ? $daysOption : config('database.prune_read_notifications_days', 90)));
        $cutoff = now()->subDays($days);

        $query = DB::table('notifications')
            ->whereNotNull('read_at')
            ->where('read_at', '<=', $cutoff);

        $count = $query->count();

        if ($this->option('dry-run')) {
            $this->info("[Dry-run] {$count} read notification(s) older than {$days} day(s) would be pruned.");

            return self::SUCCESS;
        }

        $deleted = 0;
        do {
            $batchDeleted = DB::table('notifications')
                ->whereNotNull('read_at')
                ->where('read_at', '<=', $cutoff)
                ->limit(1000)
                ->delete();
            $deleted += $batchDeleted;
        } while ($batchDeleted > 0);

        $this->info("Pruned {$deleted} read notification(s) older than {$days} day(s).");

        return self::SUCCESS;
    }
}
