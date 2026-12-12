<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\AuditEventCatalog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use LogicException;

class AuditLog extends Model
{
    use HasFactory;
    use MassPrunable;

    protected $fillable = [
        'user_id',
        'action',
        'category',
        'severity',
        'summary',
        'auditable_type',
        'auditable_id',
        'metadata',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (AuditLog $log): void {
            $resolved = AuditEventCatalog::resolve((string) $log->action);

            if (empty($log->category)) {
                $log->category = $resolved['category'];
            }

            if (empty($log->severity)) {
                $log->severity = $resolved['severity'];
            }

            if (empty($log->summary)) {
                $log->summary = AuditEventCatalog::buildSummary(
                    (string) $log->action,
                    $log->auditable_type,
                    $log->auditable_id,
                    is_array($log->metadata) ? $log->metadata : []
                );
            }
        });

        // Append-only integrity guard: log audit tidak boleh diubah atau dihapus satuan
        static::updating(function (): void {
            throw new LogicException('Audit log records are immutable and cannot be modified.');
        });

        static::deleting(function (): void {
            throw new LogicException('Audit log records are append-only and cannot be deleted individually.');
        });
    }

    /**
     * Retensi berkala untuk model:prune (hanya non-critical yang melewati masa retensi).
     * Event berkategori severity = critical dipertahankan permanen untuk kepatuhan keamanan.
     */
    public function prunable(): Builder
    {
        $days = max(30, (int) config('database.prune_audit_logs_days', 365));

        return static::query()
            ->where('created_at', '<=', now()->subDays($days))
            ->where('severity', '!=', AuditEventCatalog::SEVERITY_CRITICAL);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return array{action: string, label: string, category: string, severity: string, icon: string, tone: string, badge_class: string}
     */
    public function actionMeta(): array
    {
        return AuditEventCatalog::resolve((string) $this->action);
    }

    public function modelLabel(): string
    {
        return AuditEventCatalog::modelLabel($this->auditable_type);
    }

    /**
     * @return array{browser: string, os: string, device: string, icon: string, raw: string}
     */
    public function parsedUserAgent(): array
    {
        return AuditEventCatalog::parseUserAgent($this->user_agent);
    }
}
