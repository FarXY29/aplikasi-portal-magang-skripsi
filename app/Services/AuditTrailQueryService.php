<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use App\Support\AuditEventCatalog;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuditTrailQueryService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function buildFilteredQuery(array $filters): Builder
    {
        $query = AuditLog::query()->with('user.roles');

        $preset = (string) ($filters['preset'] ?? 'all');
        $this->applyPreset($query, $preset);

        if (! empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (! empty($filters['severity'])) {
            $query->where('severity', $filters['severity']);
        }

        if (! empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (! empty($filters['model_type'])) {
            $query->where('auditable_type', $filters['model_type']);
        }

        if (! empty($filters['auditable_id'])) {
            $query->where('auditable_id', $filters['auditable_id']);
        }

        if (! empty($filters['user_id'])) {
            $query->where('user_id', (int) $filters['user_id']);
        }

        if (! empty($filters['ip'])) {
            $query->where('ip_address', $filters['ip']);
        }

        if (! empty($filters['role'])) {
            $role = (string) $filters['role'];
            $query->whereHas('user', fn (Builder $u) => $u->portalRole($role));
        }

        if (! empty($filters['date_from'])) {
            $query->where('created_at', '>=', Carbon::parse((string) $filters['date_from'])->startOfDay());
        }

        if (! empty($filters['date_to'])) {
            $query->where('created_at', '<=', Carbon::parse((string) $filters['date_to'])->endOfDay());
        }

        if (! empty($filters['search'])) {
            $search = (string) $filters['search'];
            $query->where(function (Builder $q) use ($search): void {
                $q->whereHas('user', function (Builder $u) use ($search): void {
                    $u->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                    ->orWhere('auditable_id', 'like', "%{$search}%")
                    ->orWhere('auditable_type', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        $sort = (string) ($filters['sort'] ?? 'latest');
        if ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc')->orderBy('id', 'asc');
        } elseif ($sort === 'severity') {
            $query->orderByRaw("CASE severity WHEN 'critical' THEN 1 WHEN 'warning' THEN 2 ELSE 3 END")
                ->orderBy('created_at', 'desc')
                ->orderBy('id', 'desc');
        } else {
            $query->orderBy('created_at', 'desc')->orderBy('id', 'desc');
        }

        return $query;
    }

    /**
     * @return array{total: int, today: int, warning_count: int, critical_count: int, active_actors_today: int}
     */
    public function getKpiStats(): array
    {
        $todayStart = now()->startOfDay();
        $sevenDaysAgo = now()->subDays(6)->startOfDay();

        $row = DB::table('audit_logs')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as today', [$todayStart])
            ->selectRaw("SUM(CASE WHEN severity = 'warning' AND created_at >= ? THEN 1 ELSE 0 END) as warning_7d", [$sevenDaysAgo])
            ->selectRaw("SUM(CASE WHEN severity = 'critical' THEN 1 ELSE 0 END) as critical_total")
            ->first();

        $activeActorsToday = (int) DB::table('audit_logs')
            ->where('created_at', '>=', $todayStart)
            ->whereNotNull('user_id')
            ->distinct('user_id')
            ->count('user_id');

        return [
            'total' => (int) ($row->total ?? 0),
            'today' => (int) ($row->today ?? 0),
            'warning_count' => (int) ($row->warning_7d ?? 0),
            'critical_count' => (int) ($row->critical_total ?? 0),
            'active_actors_today' => $activeActorsToday,
        ];
    }

    /**
     * Tren 7 hari terakhir untuk Chart.js (info, warning, critical per hari).
     *
     * @return array{labels: array<int, string>, info: array<int, int>, warning: array<int, int>, critical: array<int, int>, total_7d: int}
     */
    public function getSevenDayTrend(): array
    {
        $startDate = now()->subDays(6)->startOfDay();

        $rows = DB::table('audit_logs')
            ->selectRaw('DATE(created_at) as log_date')
            ->selectRaw("SUM(CASE WHEN severity = 'info' THEN 1 ELSE 0 END) as info_count")
            ->selectRaw("SUM(CASE WHEN severity = 'warning' THEN 1 ELSE 0 END) as warning_count")
            ->selectRaw("SUM(CASE WHEN severity = 'critical' THEN 1 ELSE 0 END) as critical_count")
            ->where('created_at', '>=', $startDate)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('log_date')
            ->get()
            ->keyBy('log_date');

        $labels = [];
        $info = [];
        $warning = [];
        $critical = [];
        $total7d = 0;

        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $key = $day->format('Y-m-d');
            $bucket = $rows->get($key);

            $iCount = (int) ($bucket->info_count ?? 0);
            $wCount = (int) ($bucket->warning_count ?? 0);
            $cCount = (int) ($bucket->critical_count ?? 0);

            $labels[] = $day->locale('id')->translatedFormat('d M');
            $info[] = $iCount;
            $warning[] = $wCount;
            $critical[] = $cCount;
            $total7d += ($iCount + $wCount + $cCount);
        }

        return [
            'labels' => $labels,
            'info' => $info,
            'warning' => $warning,
            'critical' => $critical,
            'total_7d' => $total7d,
        ];
    }

    /**
     * @return array{actions: array<string, string>, models: array<string, string>, categories: array<string, array{label: string, icon: string, color: string}>, severities: array<string, array{label: string, badge: string, dot: string, icon: string}>, roles: array<string, string>}
     */
    public function getFilterOptions(): array
    {
        $rawActions = AuditLog::query()
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        $actions = [];
        foreach ($rawActions as $action) {
            $resolved = AuditEventCatalog::resolve((string) $action);
            $actions[(string) $action] = $resolved['label'].' ('.$action.')';
        }

        $rawModels = AuditLog::query()
            ->select('auditable_type')
            ->whereNotNull('auditable_type')
            ->distinct()
            ->orderBy('auditable_type')
            ->pluck('auditable_type');

        $models = [];
        foreach ($rawModels as $modelClass) {
            $models[(string) $modelClass] = AuditEventCatalog::modelLabel((string) $modelClass).' ('.class_basename((string) $modelClass).')';
        }

        $roles = [
            'admin_kota' => 'Admin Kota',
            'admin_instansi' => 'Admin Instansi',
            'pembimbing_lapangan' => 'Pembimbing Lapangan',
            'pembimbing' => 'Pembimbing Akademik',
            'peserta' => 'Peserta Magang',
        ];

        return [
            'actions' => $actions,
            'models' => $models,
            'categories' => AuditEventCatalog::categories(),
            'severities' => AuditEventCatalog::severities(),
            'roles' => $roles,
        ];
    }

    /**
     * Bangun label konteks untuk active pivot chips (aktor / IP / objek target).
     *
     * @param  array<string, mixed>  $filters
     * @return array<int, array{label: string, value: string, remove_url: string}>
     */
    public function buildActivePivots(array $filters, array $currentQuery): array
    {
        $pivots = [];

        if (! empty($filters['user_id'])) {
            $actor = User::find((int) $filters['user_id'], ['id', 'name', 'email']);
            $q = $currentQuery;
            unset($q['user_id'], $q['page']);
            $pivots[] = [
                'label' => 'Aktor',
                'value' => $actor ? "{$actor->name} ({$actor->email})" : 'User #'.$filters['user_id'],
                'remove_url' => route('admin.audit_trail', $q),
            ];
        }

        if (! empty($filters['ip'])) {
            $q = $currentQuery;
            unset($q['ip'], $q['page']);
            $pivots[] = [
                'label' => 'IP Address',
                'value' => (string) $filters['ip'],
                'remove_url' => route('admin.audit_trail', $q),
            ];
        }

        if (! empty($filters['model_type']) && ! empty($filters['auditable_id'])) {
            $q = $currentQuery;
            unset($q['model_type'], $q['auditable_id'], $q['page']);
            $pivots[] = [
                'label' => 'Objek Target',
                'value' => AuditEventCatalog::modelLabel((string) $filters['model_type']).' #'.$filters['auditable_id'],
                'remove_url' => route('admin.audit_trail', $q),
            ];
        }

        return $pivots;
    }

    /**
     * Serialisasi satu baris AuditLog untuk slide-over inspector drawer.
     *
     * @return array<string, mixed>
     */
    public function serializeLogForInspector(AuditLog $log): array
    {
        $meta = $log->actionMeta();
        $severities = AuditEventCatalog::severities();
        $categories = AuditEventCatalog::categories();
        $severityKey = $log->severity ?: $meta['severity'];
        $categoryKey = $log->category ?: $meta['category'];
        $severityInfo = $severities[$severityKey] ?? $severities[AuditEventCatalog::SEVERITY_INFO];
        $categoryInfo = $categories[$categoryKey] ?? $categories['system'];

        $rawMetadata = is_array($log->metadata) ? $log->metadata : [];
        $changes = [];

        if (isset($rawMetadata['changes']) && is_array($rawMetadata['changes'])) {
            foreach ($rawMetadata['changes'] as $field => $diffPair) {
                if (is_array($diffPair) && (array_key_exists('old', $diffPair) || array_key_exists('new', $diffPair))) {
                    $changes[] = [
                        'field' => (string) $field,
                        'label' => Str::headline(str_replace('_', ' ', (string) $field)),
                        'old' => $this->formatDisplayValue($diffPair['old'] ?? null),
                        'new' => $this->formatDisplayValue($diffPair['new'] ?? null),
                    ];
                }
            }
        }

        $details = [];
        foreach ($rawMetadata as $key => $val) {
            if ($key === 'changes') {
                continue;
            }
            $details[] = [
                'key' => (string) $key,
                'label' => Str::headline(str_replace('_', ' ', (string) $key)),
                'value' => $this->formatDisplayValue($val),
            ];
        }

        $actorRole = $log->user
            ? ucwords(str_replace('_', ' ', (string) ($log->user->getPrimaryPortalRole() ?? $log->user->role ?? 'user')))
            : 'Sistem';

        $ua = $log->parsedUserAgent();

        return [
            'id' => $log->id,
            'action' => $log->action,
            'action_label' => $meta['label'],
            'action_icon' => $meta['icon'],
            'action_badge_class' => $meta['badge_class'],
            'category' => $categoryKey,
            'category_label' => $categoryInfo['label'],
            'category_icon' => $categoryInfo['icon'],
            'severity' => $severityKey,
            'severity_label' => $severityInfo['label'],
            'severity_badge_class' => $severityInfo['badge'],
            'summary' => $log->summary ?: AuditEventCatalog::buildSummary($log->action, $log->auditable_type, $log->auditable_id, $rawMetadata),
            'created_at' => $log->created_at?->format('d/m/Y H:i:s') ?? '-',
            'created_relative' => $log->created_at?->locale('id')->diffForHumans() ?? '-',
            'actor' => $log->user ? [
                'id' => $log->user->id,
                'name' => $log->user->name,
                'email' => $log->user->email,
                'role' => $actorRole,
                'initial' => strtoupper(substr($log->user->name, 0, 1)),
                'pivot_url' => route('admin.audit_trail', ['user_id' => $log->user->id]),
            ] : null,
            'target' => $log->auditable_type ? [
                'type' => $log->auditable_type,
                'short_type' => class_basename($log->auditable_type),
                'label' => $log->modelLabel(),
                'id' => $log->auditable_id,
                'pivot_url' => $log->auditable_id !== null
                    ? route('admin.audit_trail', ['model_type' => $log->auditable_type, 'auditable_id' => $log->auditable_id])
                    : route('admin.audit_trail', ['model_type' => $log->auditable_type]),
            ] : null,
            'ip_address' => $log->ip_address ?: '-',
            'ip_pivot_url' => $log->ip_address ? route('admin.audit_trail', ['ip' => $log->ip_address]) : null,
            'device' => $ua,
            'changes' => $changes,
            'details' => $details,
            'raw_metadata' => $rawMetadata,
        ];
    }

    private function applyPreset(Builder $query, string $preset): void
    {
        match ($preset) {
            'security' => $query->where(function (Builder $q): void {
                $q->where('category', 'auth')
                    ->orWhereIn('action', [
                        'user.role_changed',
                        'user.deleted',
                        'instansi.kiosk_token_regenerated',
                        'system_settings.updated',
                        'database_backup.downloaded',
                        'database_backup.deleted',
                        'database_backup.failed',
                        'certificate.revoked',
                        'certificate.restored',
                        'audit_trail.exported',
                    ]);
            }),
            'fraud' => $query->where(function (Builder $q): void {
                $q->where('action', 'like', 'attendance.fraud.%')
                    ->orWhereIn('action', [
                        'attendance.impossible_travel',
                        'attendance.location.anomaly',
                        'attendance.request.replayed',
                    ]);
            }),
            'changes' => $query->where(function (Builder $q): void {
                $q->where('action', 'like', '%.created')
                    ->orWhere('action', 'like', '%.updated')
                    ->orWhere('action', 'like', '%.deleted')
                    ->orWhere('action', 'like', '%.revised')
                    ->orWhere('action', 'like', '%.role_changed')
                    ->orWhere('action', 'like', '%.settings_updated')
                    ->orWhere('action', 'like', '%.pejabat_updated')
                    ->orWhere('action', 'like', '%.graded');
            }),
            'critical' => $query->whereIn('severity', [
                AuditEventCatalog::SEVERITY_WARNING,
                AuditEventCatalog::SEVERITY_CRITICAL,
            ]),
            default => null,
        };
    }

    private function formatDisplayValue(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }
        if (is_bool($value)) {
            return $value ? 'Ya' : 'Tidak';
        }
        if (is_array($value)) {
            return (string) json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return (string) $value;
    }
}
