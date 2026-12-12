<?php

namespace App\Jobs;

use App\Models\DatabaseBackup;
use App\Services\AuditLogService;
use App\Support\AuditEventCatalog;
use Ifsnop\Mysqldump\Mysqldump;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CreateDatabaseBackup implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public function __construct(public DatabaseBackup $backup)
    {
        $this->onQueue('maintenance');
    }

    public function handle(): void
    {
        $this->backup->update(['status' => 'processing', 'error_message' => null]);

        try {
            $connection = config('database.default');
            $settings = config("database.connections.{$connection}");
            if (($settings['driver'] ?? null) !== 'mysql') {
                throw new RuntimeException('Backup database hanya tersedia untuk koneksi MySQL.');
            }

            $useGzip = function_exists('gzopen');
            $filename = $this->backup->filename;
            if ($useGzip && ! str_ends_with($filename, '.gz')) {
                $filename .= '.gz';
            }

            $directory = 'backups/'.now()->format('Y/m');
            $path = $directory.'/'.$filename;
            Storage::disk('private')->makeDirectory($directory);

            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                $settings['host'],
                $settings['port'] ?? 3306,
                $settings['database'],
            );

            $dumpSettings = [
                'add-drop-table' => true,
                'add-locks' => true,
                'extended-insert' => true,
                'single-transaction' => true,
                'lock-tables' => false,
                'add-drop-trigger' => true,
                'disable-foreign-keys-check' => true,
                'compress' => $useGzip ? Mysqldump::GZIP : Mysqldump::NONE,
            ];

            $pdoSettings = [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            ];

            $fullPath = Storage::disk('private')->path($path);
            $dump = new Mysqldump(
                $dsn,
                $settings['username'],
                $settings['password'],
                $dumpSettings,
                $pdoSettings
            );
            $dump->start($fullPath);

            $sizeBytes = is_file($fullPath) ? (int) filesize($fullPath) : null;
            $checksum = is_file($fullPath) ? hash_file('sha256', $fullPath) : null;
            $expiresAt = $this->backup->type === 'scheduled'
                ? now()->addDays(max(1, (int) config('database.backup_retention_days', 14)))
                : now()->addMinutes(30);

            $this->backup->update([
                'filename' => $filename,
                'stored_path' => $path,
                'file_size_bytes' => $sizeBytes,
                'checksum_sha256' => $checksum,
                'status' => 'completed',
                'completed_at' => now(),
                'expires_at' => $expiresAt,
            ]);

            app(AuditLogService::class)->record(
                action: 'database_backup.completed',
                auditable: $this->backup,
                metadata: [
                    'filename' => $filename,
                    'type' => $this->backup->type ?? 'manual',
                    'file_size_bytes' => $sizeBytes,
                    'checksum_sha256' => $checksum,
                ],
                userId: $this->backup->requested_by ? (int) $this->backup->requested_by : null,
            );
        } catch (\Throwable $exception) {
            $this->backup->update([
                'status' => 'failed',
                'error_message' => $exception->getMessage() ?: 'Backup gagal dibuat. Periksa log sistem untuk detail.',
            ]);

            app(AuditLogService::class)->record(
                action: 'database_backup.failed',
                auditable: $this->backup,
                metadata: [
                    'filename' => $this->backup->filename,
                    'type' => $this->backup->type ?? 'manual',
                    'error' => $exception->getMessage() ?: 'Backup gagal dibuat.',
                ],
                userId: $this->backup->requested_by ? (int) $this->backup->requested_by : null,
                severity: AuditEventCatalog::SEVERITY_CRITICAL,
            );

            Log::error('Database backup failed.', [
                'backup_id' => $this->backup->id,
                'exception' => $exception,
            ]);

            throw $exception;
        }
    }
}
