<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Katalog terpusat untuk klasifikasi aksi, tingkat keparahan (severity),
 * label ramah manusia, ikon, dan parsing User-Agent pada Audit Trail.
 */
final class AuditEventCatalog
{
    public const SEVERITY_INFO = 'info';

    public const SEVERITY_WARNING = 'warning';

    public const SEVERITY_CRITICAL = 'critical';

    /**
     * Daftar kategori resmi Audit Trail.
     *
     * @return array<string, array{label: string, icon: string, color: string}>
     */
    public static function categories(): array
    {
        return [
            'auth' => ['label' => 'Autentikasi & Sesi', 'icon' => 'fas fa-key', 'color' => 'sky'],
            'users' => ['label' => 'Pengguna & Peran', 'icon' => 'fas fa-users-cog', 'color' => 'teal'],
            'instansi' => ['label' => 'Instansi / OPD', 'icon' => 'fas fa-building', 'color' => 'cyan'],
            'lowongan' => ['label' => 'Lowongan Magang', 'icon' => 'fas fa-briefcase', 'color' => 'emerald'],
            'application' => ['label' => 'Permohonan & Seleksi', 'icon' => 'fas fa-file-signature', 'color' => 'blue'],
            'attendance' => ['label' => 'Presensi & Anti-Fraud', 'icon' => 'fas fa-fingerprint', 'color' => 'amber'],
            'logbook' => ['label' => 'Logbook Harian', 'icon' => 'fas fa-book-open', 'color' => 'violet'],
            'certificate' => ['label' => 'Sertifikat Resmi', 'icon' => 'fas fa-certificate', 'color' => 'emerald'],
            'master_data' => ['label' => 'Master Akademik', 'icon' => 'fas fa-graduation-cap', 'color' => 'slate'],
            'system' => ['label' => 'Sistem & Backup', 'icon' => 'fas fa-server', 'color' => 'slate'],
        ];
    }

    /**
     * Daftar tingkat keparahan (severity).
     *
     * @return array<string, array{label: string, badge: string, dot: string, icon: string}>
     */
    public static function severities(): array
    {
        return [
            self::SEVERITY_INFO => [
                'label' => 'Info',
                'badge' => 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700',
                'dot' => 'bg-teal-500',
                'icon' => 'fas fa-circle-info',
            ],
            self::SEVERITY_WARNING => [
                'label' => 'Peringatan',
                'badge' => 'bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800/70',
                'dot' => 'bg-amber-500',
                'icon' => 'fas fa-triangle-exclamation',
            ],
            self::SEVERITY_CRITICAL => [
                'label' => 'Kritis',
                'badge' => 'bg-rose-50 dark:bg-rose-950/50 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800/70',
                'dot' => 'bg-rose-500',
                'icon' => 'fas fa-shield-exclamation',
            ],
        ];
    }

    /**
     * Pemetaan aksi yang diketahui ke metadata terstruktur.
     *
     * @return array<string, array{label: string, category: string, severity: string, icon: string, tone: string}>
     */
    public static function definitions(): array
    {
        return [
            // Autentikasi
            'auth.login' => ['label' => 'Login Berhasil', 'category' => 'auth', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-right-to-bracket', 'tone' => 'emerald'],
            'auth.login_failed' => ['label' => 'Login Gagal', 'category' => 'auth', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-user-lock', 'tone' => 'amber'],
            'auth.logout' => ['label' => 'Logout Sesi', 'category' => 'auth', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-right-from-bracket', 'tone' => 'slate'],
            'auth.registered' => ['label' => 'Registrasi Akun Baru', 'category' => 'auth', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-user-plus', 'tone' => 'teal'],
            'auth.password_changed' => ['label' => 'Kata Sandi Diubah', 'category' => 'auth', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-key', 'tone' => 'amber'],
            'auth.password_reset' => ['label' => 'Reset Kata Sandi', 'category' => 'auth', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-unlock-keyhole', 'tone' => 'amber'],

            // Pengguna & Profil
            'user.created' => ['label' => 'Pengguna Dibuat', 'category' => 'users', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-user-plus', 'tone' => 'emerald'],
            'user.updated' => ['label' => 'Pengguna Diperbarui', 'category' => 'users', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-user-pen', 'tone' => 'blue'],
            'user.role_changed' => ['label' => 'Peran Pengguna Diubah', 'category' => 'users', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-user-shield', 'tone' => 'amber'],
            'user.deleted' => ['label' => 'Pengguna Dihapus', 'category' => 'users', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-user-xmark', 'tone' => 'rose'],
            'profile.updated' => ['label' => 'Profil Diperbarui', 'category' => 'users', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-id-card', 'tone' => 'blue'],
            'profile.deleted' => ['label' => 'Akun Dihapus Mandiri', 'category' => 'users', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-user-minus', 'tone' => 'rose'],
            'pembimbing_lapangan.created' => ['label' => 'Pembimbing Lapangan Dibuat', 'category' => 'users', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-user-tie', 'tone' => 'emerald'],
            'pembimbing_lapangan.updated' => ['label' => 'Pembimbing Lapangan Diperbarui', 'category' => 'users', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-user-pen', 'tone' => 'blue'],
            'pembimbing_lapangan.deleted' => ['label' => 'Pembimbing Lapangan Dihapus', 'category' => 'users', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-user-xmark', 'tone' => 'rose'],

            // Instansi
            'instansi.created' => ['label' => 'Instansi Dibuat', 'category' => 'instansi', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-building', 'tone' => 'emerald'],
            'instansi.updated' => ['label' => 'Instansi Diperbarui', 'category' => 'instansi', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-building-circle-check', 'tone' => 'blue'],
            'instansi.deleted' => ['label' => 'Instansi Dihapus', 'category' => 'instansi', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-building-circle-xmark', 'tone' => 'rose'],
            'instansi.pejabat_updated' => ['label' => 'Pejabat Instansi Diperbarui', 'category' => 'instansi', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-stamp', 'tone' => 'blue'],
            'instansi.settings_updated' => ['label' => 'Pengaturan Instansi Diubah', 'category' => 'instansi', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-sliders', 'tone' => 'blue'],
            'instansi.kiosk_token_regenerated' => ['label' => 'Token Kiosk Diperbarui', 'category' => 'instansi', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-qrcode', 'tone' => 'amber'],

            // Lowongan
            'lowongan.created' => ['label' => 'Lowongan Dibuat', 'category' => 'lowongan', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-briefcase', 'tone' => 'emerald'],
            'lowongan.updated' => ['label' => 'Lowongan Diperbarui', 'category' => 'lowongan', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-pen-to-square', 'tone' => 'blue'],
            'lowongan.deleted' => ['label' => 'Lowongan Dihapus', 'category' => 'lowongan', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-trash', 'tone' => 'rose'],

            // Permohonan Magang
            'application.accepted' => ['label' => 'Permohonan Diterima', 'category' => 'application', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-circle-check', 'tone' => 'emerald'],
            'application.rejected' => ['label' => 'Permohonan Ditolak', 'category' => 'application', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-circle-xmark', 'tone' => 'rose'],
            'application.cancelled' => ['label' => 'Permohonan Dibatalkan', 'category' => 'application', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-ban', 'tone' => 'amber'],
            'application.finished' => ['label' => 'Magang Selesai & Lulus', 'category' => 'application', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-award', 'tone' => 'teal'],
            'application.expelled' => ['label' => 'Peserta Dikeluarkan', 'category' => 'application', 'severity' => self::SEVERITY_CRITICAL, 'icon' => 'fas fa-user-slash', 'tone' => 'rose'],
            'application.promoted_from_waiting_list' => ['label' => 'Promosi Daftar Tunggu', 'category' => 'application', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-arrow-up-right-dots', 'tone' => 'teal'],
            'application.mentor_assigned' => ['label' => 'Pembimbing Ditetapkan', 'category' => 'application', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-user-check', 'tone' => 'blue'],
            'application.graded' => ['label' => 'Nilai Magang Disimpan', 'category' => 'application', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-star-half-stroke', 'tone' => 'teal'],

            // Presensi & Anti-Fraud
            'attendance.clocked_in' => ['label' => 'Absen Masuk', 'category' => 'attendance', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-clock', 'tone' => 'emerald'],
            'attendance.clocked_out' => ['label' => 'Absen Pulang', 'category' => 'attendance', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-clock-rotate-left', 'tone' => 'blue'],
            'attendance.permission_requested' => ['label' => 'Pengajuan Izin / Sakit', 'category' => 'attendance', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-file-medical', 'tone' => 'blue'],
            'attendance.validated' => ['label' => 'Presensi Divalidasi', 'category' => 'attendance', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-check-double', 'tone' => 'teal'],
            'attendance.request.replayed' => ['label' => 'Replay Request Absensi', 'category' => 'attendance', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-repeat', 'tone' => 'amber'],
            'attendance.fraud.flagged' => ['label' => 'Absensi Ditandai Fraud', 'category' => 'attendance', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-flag', 'tone' => 'amber'],
            'attendance.fraud.blocked' => ['label' => 'Absensi Diblokir (Fraud)', 'category' => 'attendance', 'severity' => self::SEVERITY_CRITICAL, 'icon' => 'fas fa-shield-virus', 'tone' => 'rose'],
            'attendance.impossible_travel' => ['label' => 'Anomali Perpindahan Mustahil', 'category' => 'attendance', 'severity' => self::SEVERITY_CRITICAL, 'icon' => 'fas fa-location-crosshairs', 'tone' => 'rose'],
            'attendance.location.anomaly' => ['label' => 'Anomali Lokasi GPS', 'category' => 'attendance', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-map-pin', 'tone' => 'amber'],
            'attendance.dispute_submitted' => ['label' => 'Sanggahan Presensi Diajukan', 'category' => 'attendance', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-scale-balanced', 'tone' => 'blue'],
            'attendance.dispute_approved' => ['label' => 'Sanggahan Disetujui', 'category' => 'attendance', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-thumbs-up', 'tone' => 'emerald'],
            'attendance.dispute_rejected' => ['label' => 'Sanggahan Ditolak', 'category' => 'attendance', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-thumbs-down', 'tone' => 'amber'],

            // Logbook
            'daily_log.created' => ['label' => 'Logbook Ditambahkan', 'category' => 'logbook', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-plus-circle', 'tone' => 'emerald'],
            'daily_log.updated' => ['label' => 'Logbook Diperbarui', 'category' => 'logbook', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-pen', 'tone' => 'blue'],
            'daily_log.revised' => ['label' => 'Logbook Direvisi', 'category' => 'logbook', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-rotate', 'tone' => 'blue'],
            'daily_log.deleted' => ['label' => 'Logbook Dihapus', 'category' => 'logbook', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-trash', 'tone' => 'rose'],
            'daily_log.validated' => ['label' => 'Logbook Divalidasi', 'category' => 'logbook', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-clipboard-check', 'tone' => 'teal'],

            // Sertifikat
            'certificate.revoked' => ['label' => 'Sertifikat Dicabut', 'category' => 'certificate', 'severity' => self::SEVERITY_CRITICAL, 'icon' => 'fas fa-ban', 'tone' => 'rose'],
            'certificate.restored' => ['label' => 'Sertifikat Dipulihkan', 'category' => 'certificate', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-rotate-left', 'tone' => 'emerald'],

            // Master Akademik
            'major.created' => ['label' => 'Program Studi Dibuat', 'category' => 'master_data', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-graduation-cap', 'tone' => 'emerald'],
            'major.updated' => ['label' => 'Program Studi Diperbarui', 'category' => 'master_data', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-pen', 'tone' => 'blue'],
            'major.status_toggled' => ['label' => 'Status Prodi Diubah', 'category' => 'master_data', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-toggle-on', 'tone' => 'teal'],
            'major.deleted' => ['label' => 'Program Studi Dihapus', 'category' => 'master_data', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-trash', 'tone' => 'rose'],
            'major_category.created' => ['label' => 'Rumpun Keilmuan Dibuat', 'category' => 'master_data', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-layer-group', 'tone' => 'emerald'],
            'major_category.updated' => ['label' => 'Rumpun Keilmuan Diperbarui', 'category' => 'master_data', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-pen', 'tone' => 'blue'],
            'major_category.deleted' => ['label' => 'Rumpun Keilmuan Dihapus', 'category' => 'master_data', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-trash', 'tone' => 'rose'],

            // Sistem & Backup
            'system_settings.updated' => ['label' => 'Pengaturan Sistem Diubah', 'category' => 'system', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-gear', 'tone' => 'amber'],
            'database_backup.completed' => ['label' => 'Backup Database Selesai', 'category' => 'system', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-database', 'tone' => 'emerald'],
            'database_backup.failed' => ['label' => 'Backup Database Gagal', 'category' => 'system', 'severity' => self::SEVERITY_CRITICAL, 'icon' => 'fas fa-triangle-exclamation', 'tone' => 'rose'],
            'database_backup.downloaded' => ['label' => 'Backup Database Diunduh', 'category' => 'system', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-download', 'tone' => 'amber'],
            'database_backup.deleted' => ['label' => 'Backup Database Dihapus', 'category' => 'system', 'severity' => self::SEVERITY_WARNING, 'icon' => 'fas fa-trash', 'tone' => 'rose'],
            'audit_trail.exported' => ['label' => 'Audit Trail Diekspor', 'category' => 'system', 'severity' => self::SEVERITY_INFO, 'icon' => 'fas fa-file-export', 'tone' => 'teal'],
        ];
    }

    /**
     * Resolve metadata aksi (dengan fallback cerdas untuk aksi kustom/baru).
     *
     * @return array{action: string, label: string, category: string, severity: string, icon: string, tone: string, badge_class: string}
     */
    public static function resolve(string $action): array
    {
        $definitions = self::definitions();

        if (isset($definitions[$action])) {
            $def = $definitions[$action];
        } else {
            $category = self::inferCategory($action);
            $severity = self::inferSeverity($action);
            $tone = self::inferTone($action, $severity);
            $def = [
                'label' => Str::headline(str_replace(['.', '_'], ' ', $action)),
                'category' => $category,
                'severity' => $severity,
                'icon' => self::inferIcon($action, $severity),
                'tone' => $tone,
            ];
        }

        return [
            'action' => $action,
            'label' => $def['label'],
            'category' => $def['category'],
            'severity' => $def['severity'],
            'icon' => $def['icon'],
            'tone' => $def['tone'],
            'badge_class' => self::toneBadgeClass($def['tone']),
        ];
    }

    public static function inferCategory(string $action): string
    {
        $prefix = Str::before($action, '.');

        return match ($prefix) {
            'auth' => 'auth',
            'user', 'profile', 'pembimbing_lapangan' => 'users',
            'instansi' => 'instansi',
            'lowongan' => 'lowongan',
            'application' => 'application',
            'attendance' => 'attendance',
            'daily_log' => 'logbook',
            'certificate' => 'certificate',
            'major', 'major_category' => 'master_data',
            default => 'system',
        };
    }

    public static function inferSeverity(string $action): string
    {
        if (Str::contains($action, ['blocked', 'revoked', 'expelled', 'impossible_travel', 'failed'])) {
            return Str::contains($action, 'login_failed') ? self::SEVERITY_WARNING : self::SEVERITY_CRITICAL;
        }

        if (Str::contains($action, ['delete', 'fraud', 'anomaly', 'replay', 'rejected', 'cancelled', 'password', 'role_changed', 'kiosk_token', 'downloaded'])) {
            return self::SEVERITY_WARNING;
        }

        return self::SEVERITY_INFO;
    }

    private static function inferTone(string $action, string $severity): string
    {
        if ($severity === self::SEVERITY_CRITICAL || Str::contains($action, 'delete')) {
            return 'rose';
        }
        if ($severity === self::SEVERITY_WARNING) {
            return 'amber';
        }
        if (Str::contains($action, ['create', 'accept', 'approve', 'complete', 'login'])) {
            return 'emerald';
        }
        if (Str::contains($action, ['update', 'edit', 'revise'])) {
            return 'blue';
        }

        return 'slate';
    }

    private static function inferIcon(string $action, string $severity): string
    {
        if ($severity === self::SEVERITY_CRITICAL) {
            return 'fas fa-shield-exclamation';
        }
        if (Str::contains($action, 'delete')) {
            return 'fas fa-trash';
        }
        if (Str::contains($action, 'create')) {
            return 'fas fa-plus-circle';
        }
        if (Str::contains($action, 'update')) {
            return 'fas fa-pen';
        }

        return 'fas fa-clock-rotate-left';
    }

    public static function toneBadgeClass(string $tone): string
    {
        return match ($tone) {
            'emerald' => 'bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800/70',
            'teal' => 'bg-teal-50 dark:bg-teal-950/50 text-teal-700 dark:text-teal-300 border-teal-200 dark:border-teal-800/70',
            'blue' => 'bg-blue-50 dark:bg-blue-950/50 text-blue-700 dark:text-blue-300 border-blue-200 dark:border-blue-800/70',
            'amber' => 'bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800/70',
            'rose' => 'bg-rose-50 dark:bg-rose-950/50 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800/70',
            default => 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700',
        };
    }

    public static function modelLabel(?string $auditableType): string
    {
        if (! $auditableType) {
            return 'Sistem';
        }

        $base = class_basename($auditableType);

        return match ($base) {
            'User' => 'Pengguna',
            'Instansi' => 'Instansi / OPD',
            'InternshipPosition' => 'Lowongan',
            'Application' => 'Permohonan',
            'Attendance' => 'Presensi',
            'AttendanceAttempt' => 'Percobaan Presensi',
            'AttendanceDispute' => 'Sanggahan Presensi',
            'DailyLog' => 'Logbook',
            'Certificate' => 'Sertifikat',
            'DatabaseBackup' => 'Backup DB',
            'Major' => 'Program Studi',
            'MajorCategory' => 'Rumpun Keilmuan',
            'Setting' => 'Pengaturan',
            default => $base,
        };
    }

    /**
     * Buat ringkasan teks ramah manusia untuk tampilan baris & PDF/CSV.
     *
     * @param  array<string, mixed>  $metadata
     */
    public static function buildSummary(
        string $action,
        ?string $auditableType = null,
        int|string|null $auditableId = null,
        array $metadata = []
    ): string {
        $resolved = self::resolve($action);
        $label = $resolved['label'];

        $contextParts = [];

        foreach (['target_name', 'nama_dinas', 'judul_posisi', 'name', 'deleted_name', 'email', 'filename', 'nomor_sertifikat'] as $key) {
            if (! empty($metadata[$key]) && is_scalar($metadata[$key])) {
                $contextParts[] = (string) $metadata[$key];
                break;
            }
        }

        if (isset($metadata['changes']) && is_array($metadata['changes']) && $metadata['changes'] !== []) {
            $changedFields = array_keys($metadata['changes']);
            $preview = implode(', ', array_slice($changedFields, 0, 3));
            if (count($changedFields) > 3) {
                $preview .= ' +'.(count($changedFields) - 3).' lainnya';
            }
            $contextParts[] = "ubah: {$preview}";
        } elseif (! empty($metadata['reason']) && is_scalar($metadata['reason'])) {
            $contextParts[] = Str::limit((string) $metadata['reason'], 60);
        } elseif (! empty($metadata['status_validasi']) && is_scalar($metadata['status_validasi'])) {
            $contextParts[] = 'status: '.$metadata['status_validasi'];
        } elseif (! empty($metadata['risk_score']) && is_scalar($metadata['risk_score'])) {
            $contextParts[] = 'skor risiko: '.$metadata['risk_score'];
        } elseif (! empty($metadata['format']) && is_scalar($metadata['format'])) {
            $contextParts[] = 'format '.strtoupper((string) $metadata['format']);
        } elseif ($auditableType && $auditableId !== null) {
            $contextParts[] = self::modelLabel($auditableType).' #'.$auditableId;
        }

        $summary = $contextParts !== []
            ? $label.' — '.implode(' • ', $contextParts)
            : $label;

        return Str::limit($summary, 250);
    }

    /**
     * Parsing User-Agent ringan tanpa dependensi eksternal.
     *
     * @return array{browser: string, os: string, device: string, icon: string, raw: string}
     */
    public static function parseUserAgent(?string $userAgent): array
    {
        $ua = trim((string) ($userAgent ?? ''));
        if ($ua === '') {
            return [
                'browser' => 'Tidak Diketahui',
                'os' => 'Sistem / CLI',
                'device' => 'Server',
                'icon' => 'fas fa-terminal',
                'raw' => '-',
            ];
        }

        if (stripos($ua, 'Symfony') !== false || stripos($ua, 'PHPUnit') !== false || stripos($ua, 'curl') !== false) {
            return [
                'browser' => stripos($ua, 'curl') !== false ? 'cURL' : 'Automated Client',
                'os' => 'CLI / Test',
                'device' => 'Bot / CLI',
                'icon' => 'fas fa-terminal',
                'raw' => $ua,
            ];
        }

        $browser = match (true) {
            str_contains($ua, 'Edg/') => 'Microsoft Edge',
            str_contains($ua, 'OPR/') || str_contains($ua, 'Opera') => 'Opera',
            str_contains($ua, 'Chrome/') && ! str_contains($ua, 'Chromium') => 'Google Chrome',
            str_contains($ua, 'Firefox/') => 'Mozilla Firefox',
            str_contains($ua, 'Safari/') && ! str_contains($ua, 'Chrome') => 'Safari',
            default => 'Browser Lainnya',
        };

        $os = match (true) {
            str_contains($ua, 'Windows NT 10') => 'Windows 10/11',
            str_contains($ua, 'Windows') => 'Windows',
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'iPhone') || str_contains($ua, 'iPad') => 'iOS',
            str_contains($ua, 'Mac OS X') => 'macOS',
            str_contains($ua, 'Linux') => 'Linux',
            default => 'OS Tidak Diketahui',
        };

        $isMobile = str_contains($ua, 'Mobile') || str_contains($ua, 'Android') || str_contains($ua, 'iPhone');
        $isTablet = str_contains($ua, 'iPad') || str_contains($ua, 'Tablet');

        $device = $isTablet ? 'Tablet' : ($isMobile ? 'Mobile' : 'Desktop');
        $icon = $isTablet ? 'fas fa-tablet-screen-button' : ($isMobile ? 'fas fa-mobile-screen-button' : 'fas fa-desktop');

        return [
            'browser' => $browser,
            'os' => $os,
            'device' => $device,
            'icon' => $icon,
            'raw' => $ua,
        ];
    }
}
