<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\CreateDatabaseBackup;
use App\Models\DatabaseBackup;
use Illuminate\Console\Command;

class RunScheduledDatabaseBackup extends Command
{
    protected $signature = 'backups:scheduled {--sync : Run backup synchronously instead of queueing}';

    protected $description = 'Create an automated scheduled database backup with configured retention';

    public function handle(): int
    {
        $backup = DatabaseBackup::create([
            'requested_by' => null,
            'type' => 'scheduled',
            'filename' => 'scheduled_backup_'.now()->format('Ymd_His').'.sql.gz',
            'status' => 'queued',
        ]);

        if ($this->option('sync')) {
            CreateDatabaseBackup::dispatchSync($backup);
            $this->info("Scheduled backup completed: {$backup->fresh()->stored_path}");
        } else {
            CreateDatabaseBackup::dispatch($backup);
            $this->info("Scheduled backup queued (ID: {$backup->id}).");
        }

        return self::SUCCESS;
    }
}
