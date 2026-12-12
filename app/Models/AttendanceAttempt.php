<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;

/**
 * Audit SETIAP attempt absensi — termasuk yang ditolak (§7).
 * Sumber bukti investigasi fraud, bukan pengganti tabel attendances.
 */
class AttendanceAttempt extends Model
{
    use MassPrunable;
    protected $fillable = [
        'user_id',
        'application_id',
        'instance_id',
        'attendance_id',
        'attendance_type',
        'attempt_uuid',
        'idempotency_key',
        'latitude',
        'longitude',
        'accuracy',
        'altitude',
        'speed',
        'heading',
        'client_timestamp',
        'server_received_at',
        'distance_to_instance',
        'location_margin',
        'ip_address',
        'user_agent',
        'session_hash',
        'risk_score',
        'fraud_status',
        'risk_indicators',
    ];

    protected $casts = [
        'server_received_at' => 'datetime',
        'risk_indicators' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function instance()
    {
        return $this->belongsTo(Instansi::class);
    }

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    public function fraudEvents()
    {
        return $this->hasMany(AttendanceFraudEvent::class);
    }

    /**
     * Hanya prune attempt bersih (tanpa indikasi fraud) yang melewati retensi.
     * Attempt yang ditandai suspicious/flagged atau memiliki fraud events dipertahankan permanen.
     */
    public function prunable(): Builder
    {
        $days = max(30, (int) config('database.prune_clean_attempts_days', 180));

        return static::query()
            ->where('created_at', '<=', now()->subDays($days))
            ->where(function (Builder $query) {
                $query->whereNull('fraud_status')
                    ->orWhere('fraud_status', 'clean');
            })
            ->where(function (Builder $query) {
                $query->whereNull('risk_score')
                    ->orWhere('risk_score', 0);
            })
            ->whereDoesntHave('fraudEvents');
    }
}
