<?php

declare(strict_types=1);

namespace App\Http\Controllers\AdminKota;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminKota\AuditLogFilterRequest;
use App\Models\AuditLog;
use App\Services\AuditLogService;
use App\Services\AuditTrailQueryService;
use App\Services\PdfExportService;
use App\Support\AuditEventCatalog;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditLogController extends Controller
{
    public function __construct(
        private readonly AuditTrailQueryService $queryService,
        private readonly AuditLogService $auditLogService,
        private readonly PdfExportService $pdfService,
    ) {}

    /**
     * Menampilkan Konsol Audit Trail & Keamanan Sistem.
     */
    public function index(AuditLogFilterRequest $request): View
    {
        $filters = $request->filters();
        $auditLogs = $this->queryService
            ->buildFilteredQuery($filters)
            ->paginate($filters['per_page'])
            ->withQueryString();

        $inspectorPayloads = [];
        foreach ($auditLogs->items() as $log) {
            /** @var AuditLog $log */
            $inspectorPayloads[$log->id] = $this->queryService->serializeLogForInspector($log);
        }

        $stats = $this->queryService->getKpiStats();
        $trend = $this->queryService->getSevenDayTrend();
        $filterOptions = $this->queryService->getFilterOptions();
        $activePivots = $this->queryService->buildActivePivots($filters, $request->query());

        $hasActiveFilters = collect($filters)
            ->except(['preset', 'sort', 'per_page'])
            ->contains(fn (mixed $value): bool => $value !== '' && $value !== null)
            || ($filters['preset'] !== 'all');

        return view('admin_kota.audit_trail', [
            'auditLogs' => $auditLogs,
            'inspectorPayloads' => $inspectorPayloads,
            'stats' => $stats,
            'trend' => $trend,
            'filters' => $filters,
            'actions' => $filterOptions['actions'],
            'models' => $filterOptions['models'],
            'categories' => $filterOptions['categories'],
            'severities' => $filterOptions['severities'],
            'roles' => $filterOptions['roles'],
            'activePivots' => $activePivots,
            'hasActiveFilters' => $hasActiveFilters,
        ]);
    }

    /**
     * Ekspor hasil filter Audit Trail ke format CSV (streaming + sanitasi formula injection).
     */
    public function exportCsv(AuditLogFilterRequest $request): StreamedResponse
    {
        $filters = $request->filters();
        $snapshotMaxId = AuditLog::max('id');
        $query = $this->queryService->buildFilteredQuery($filters);
        if ($snapshotMaxId !== null) {
            $query->where('id', '<=', $snapshotMaxId);
        }
        $totalMatched = (clone $query)->count();

        $this->auditLogService->record('audit_trail.exported', null, [
            'format' => 'csv',
            'matched_rows' => $totalMatched,
            'filters' => array_filter($filters, fn (mixed $v): bool => $v !== '' && $v !== null && $v !== 'all'),
        ]);

        $filename = 'audit-trail-'.now()->format('Ymd-His').'.csv';

        return response()->stream(function () use ($query): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }

            // UTF-8 BOM untuk kompatibilitas Microsoft Excel
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'ID',
                'Waktu',
                'Severity',
                'Kategori',
                'Aksi',
                'Label Aksi',
                'Ringkasan',
                'Aktor',
                'Email Aktor',
                'Peran Aktor',
                'Objek Target',
                'ID Target',
                'IP Address',
                'Perangkat / Browser',
                'Metadata (JSON)',
            ]);

            $query->chunk(500, function ($logs) use ($out): void {
                foreach ($logs as $log) {
                    /** @var AuditLog $log */
                    $meta = $log->actionMeta();
                    $ua = $log->parsedUserAgent();
                    $role = $log->user
                        ? ucwords(str_replace('_', ' ', (string) ($log->user->getPrimaryPortalRole() ?? $log->user->role ?? '-')))
                        : 'Sistem';

                    fputcsv($out, [
                        $log->id,
                        $log->created_at?->format('Y-m-d H:i:s') ?? '-',
                        strtoupper((string) ($log->severity ?: $meta['severity'])),
                        $this->sanitizeCsvCell($log->category ?: $meta['category']),
                        $this->sanitizeCsvCell($log->action),
                        $this->sanitizeCsvCell($meta['label']),
                        $this->sanitizeCsvCell($log->summary ?: AuditEventCatalog::buildSummary($log->action, $log->auditable_type, $log->auditable_id, is_array($log->metadata) ? $log->metadata : [])),
                        $this->sanitizeCsvCell($log->user?->name ?? 'System / Unauthenticated'),
                        $this->sanitizeCsvCell($log->user?->email ?? '-'),
                        $this->sanitizeCsvCell($role),
                        $this->sanitizeCsvCell($log->modelLabel()),
                        $this->sanitizeCsvCell($log->auditable_id ?? '-'),
                        $this->sanitizeCsvCell($log->ip_address ?? '-'),
                        $this->sanitizeCsvCell("{$ua['browser']} / {$ua['os']} ({$ua['device']})"),
                        $this->sanitizeCsvCell($log->metadata ? json_encode($log->metadata, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '{}'),
                    ]);
                }
            });

            fclose($out);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'no-store, private',
        ]);
    }

    /**
     * Ekspor laporan resmi Audit Trail ke format PDF (landscape A4 dengan Kop Kota).
     */
    public function exportPdf(AuditLogFilterRequest $request): Response
    {
        $filters = $request->filters();
        $query = $this->queryService->buildFilteredQuery($filters);
        $totalMatched = (clone $query)->count();

        $limit = 300;
        $logs = $query->limit($limit)->get();

        $this->auditLogService->record('audit_trail.exported', null, [
            'format' => 'pdf',
            'matched_rows' => $totalMatched,
            'exported_rows' => $logs->count(),
            'filters' => array_filter($filters, fn (mixed $v): bool => $v !== '' && $v !== null && $v !== 'all'),
        ]);

        $filename = 'Laporan-Audit-Trail-'.now()->format('Ymd-His').'.pdf';

        return $this->pdfService->stream(
            'pdf.admin_kota.audit_trail',
            [
                'logs' => $logs,
                'totalMatched' => $totalMatched,
                'limit' => $limit,
                'filters' => $filters,
                'categories' => AuditEventCatalog::categories(),
                'severities' => AuditEventCatalog::severities(),
            ],
            $filename,
            'a4',
            'landscape',
            true
        );
    }

    /**
     * Neutralize spreadsheet formula prefixes (CSV/DDE injection defense).
     */
    private function sanitizeCsvCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && preg_match('/^[\s]*[=+\-@\t\r]/', $str) === 1) {
            return "'".$str;
        }

        return $str;
    }
}
