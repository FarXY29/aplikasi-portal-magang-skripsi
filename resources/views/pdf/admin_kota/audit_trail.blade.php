<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Audit Trail &amp; Keamanan Sistem</title>
    <style>
        @page {
            margin: 1.2cm 1.4cm 1.4cm 1.4cm;
            size: A4 landscape;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 9pt;
            color: #111;
            line-height: 1.3;
        }
        .judul-laporan {
            text-align: center;
            margin: 10px 0 10px 0;
            font-weight: bold;
            font-size: 12pt;
            text-transform: uppercase;
            text-decoration: underline;
            letter-spacing: 0.5px;
        }
        .meta-info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 8.5pt;
            color: #333;
        }
        .meta-info td {
            border: none;
            padding: 1px 0;
        }
        .notice-box {
            border: 1px solid #b45309;
            background-color: #fffbeb;
            color: #92400e;
            padding: 5px 8px;
            margin-bottom: 8px;
            font-size: 8pt;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            margin-bottom: 10px;
        }
        table.data-table thead {
            display: table-header-group;
        }
        table.data-table tr {
            page-break-inside: avoid;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #333;
            padding: 4px 6px;
            text-align: left;
            vertical-align: top;
            font-size: 8pt;
        }
        table.data-table th {
            background-color: #f1f5f9;
            text-align: center;
            font-weight: bold;
            font-size: 7.5pt;
            text-transform: uppercase;
        }
        .badge {
            display: inline-block;
            padding: 1px 5px;
            border-radius: 3px;
            font-size: 7pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-info { background-color: #e2e8f0; color: #334155; }
        .badge-warning { background-color: #fef3c7; color: #92400e; }
        .badge-critical { background-color: #ffe4e6; color: #9f1239; }
        .text-center { text-align: center; }
        .mono { font-family: "Courier New", Courier, monospace; font-size: 7.5pt; }
        .muted { color: #555; font-size: 7.5pt; }
    </style>
</head>
<body>
    @include('pdf.partials._kop_admin_kota')

    <div class="judul-laporan">LAPORAN AUDIT TRAIL &amp; KEAMANAN SISTEM SIMAGANG</div>

    <table class="meta-info">
        <tr>
            <td style="width: 55%;">
                <strong>Dicetak Tanggal:</strong> {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WITA<br>
                <strong>Pencetak:</strong> {{ Auth::user()->name ?? 'Super Admin' }} (Admin Kota)
            </td>
            <td style="width: 45%; text-align: right; vertical-align: top;">
                <strong>Total Sesuai Filter:</strong> {{ number_format($totalMatched) }} Entri<br>
                <strong>Periode Filter:</strong>
                {{ $filters['date_from'] ?: 'Awal' }} s/d {{ $filters['date_to'] ?: 'Sekarang' }}
            </td>
        </tr>
    </table>

    @if($totalMatched > $limit)
        <div class="notice-box">
            <strong>Catatan:</strong> Laporan PDF menampilkan {{ number_format($limit) }} entri terbaru dari total {{ number_format($totalMatched) }} data yang cocok. Gunakan fitur <strong>Export CSV</strong> untuk mengunduh seluruh baris tanpa batas.
        </div>
    @endif

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 13%;">Waktu &amp; IP</th>
                <th style="width: 8%;">Level</th>
                <th style="width: 19%;">Aktor &amp; Peran</th>
                <th style="width: 17%;">Aksi &amp; Kategori</th>
                <th style="width: 26%;">Ringkasan Aktivitas</th>
                <th style="width: 13%;">Objek Target</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $index => $log)
                @php
                    $meta = $log->actionMeta();
                    $sev = $log->severity ?: $meta['severity'];
                    $catKey = $log->category ?: $meta['category'];
                    $catLabel = $categories[$catKey]['label'] ?? ucfirst($catKey);
                    $role = $log->user
                        ? ucwords(str_replace('_', ' ', (string) ($log->user->getPrimaryPortalRole() ?? $log->user->role ?? '-')))
                        : 'Sistem';
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <div class="mono">{{ $log->created_at?->format('d/m/Y H:i:s') }}</div>
                        <div class="muted mono">{{ $log->ip_address ?: '-' }}</div>
                    </td>
                    <td class="text-center">
                        <span class="badge badge-{{ $sev }}">{{ strtoupper($sev) }}</span>
                    </td>
                    <td>
                        @if($log->user)
                            <strong>{{ $log->user->name }}</strong><br>
                            <span class="muted">{{ $log->user->email }}</span><br>
                            <span class="muted">({{ $role }})</span>
                        @else
                            <span class="muted">System / Unauthenticated</span>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $meta['label'] }}</strong><br>
                        <span class="muted">{{ $catLabel }}</span><br>
                        <span class="muted mono">{{ $log->action }}</span>
                    </td>
                    <td>
                        {{ $log->summary ?: \App\Support\AuditEventCatalog::buildSummary($log->action, $log->auditable_type, $log->auditable_id, is_array($log->metadata) ? $log->metadata : []) }}
                    </td>
                    <td>
                        @if($log->auditable_type)
                            <strong>{{ $log->modelLabel() }}</strong><br>
                            <span class="muted mono">{{ class_basename($log->auditable_type) }}{{ $log->auditable_id !== null ? ' #'.$log->auditable_id : '' }}</span>
                        @else
                            <span class="muted">Sistem Global</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data log audit untuk kriteria filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @include('pdf.partials._ttd_admin_kota')

    @include('pdf.partials._footer_page_number')
</body>
</html>
