<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Attendance;
use App\Models\AttendanceAttempt;
use App\Models\DailyLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

class SidebarNavigationService
{
    private const BADGE_CACHE_TTL_SECONDS = 60;

    /**
     * Bangun struktur navigasi sidebar dan bottom nav mobile untuk pengguna saat ini.
     *
     * @return array{
     *     groups: list<array{label: string, items: list<array<string, mixed>>}>,
     *     mobileBottomItems: list<array<string, mixed>>,
     *     roleLabel: string
     * }
     */
    public function forUser(?User $user, ?Request $request = null): array
    {
        if (! $user) {
            return [
                'groups' => [],
                'mobileBottomItems' => [],
                'roleLabel' => '',
            ];
        }

        $request ??= request();
        $role = (string) $user->role;
        $badges = $this->resolveBadges($user);

        return [
            'groups' => $this->buildGroups($role, $badges, $request),
            'mobileBottomItems' => $this->buildMobileBottomItems($role, $badges, $request),
            'roleLabel' => $this->roleLabel($role),
        ];
    }

    public function roleLabel(string $role): string
    {
        return match ($role) {
            'admin_kota' => 'Admin Kota',
            'admin_instansi' => 'Admin Instansi',
            'pembimbing_lapangan' => 'Pembimbing Lapangan',
            'pembimbing' => 'Pembimbing Sekolah',
            'peserta' => 'Peserta Magang',
            default => ucwords(str_replace('_', ' ', $role)),
        };
    }

    public static function cacheKey(User $user): ?string
    {
        return match ($user->role) {
            'admin_instansi' => $user->instansi_id ? 'sidebar_badges:admin_instansi:'.$user->instansi_id : null,
            'pembimbing_lapangan' => 'sidebar_badges:pembimbing_lapangan:'.$user->id,
            default => null,
        };
    }

    public static function forgetCache(User $user): void
    {
        $key = self::cacheKey($user);

        if ($key !== null) {
            Cache::forget($key);
        }
    }

    /**
     * @return array<string, int>
     */
    private function resolveBadges(User $user): array
    {
        $cacheKey = self::cacheKey($user);

        if ($cacheKey === null) {
            return [];
        }

        try {
            return Cache::remember($cacheKey, self::BADGE_CACHE_TTL_SECONDS, function () use ($user): array {
                return match ($user->role) {
                    'admin_instansi' => $this->computeAdminInstansiBadges((int) $user->instansi_id),
                    'pembimbing_lapangan' => $this->computePembimbingLapanganBadges((int) $user->id),
                    default => [],
                };
            });
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * @return array{pelamar: int, fraud: int}
     */
    private function computeAdminInstansiBadges(int $instansiId): array
    {
        if ($instansiId <= 0) {
            return ['pelamar' => 0, 'fraud' => 0];
        }

        $pendingApplicants = Application::query()
            ->whereHas('position', fn ($query) => $query->where('instansi_id', $instansiId))
            ->whereIn('status', [ApplicationStatus::Pending->value, ApplicationStatus::Menunggu->value])
            ->count();

        $flaggedFraud = AttendanceAttempt::query()
            ->where('instance_id', $instansiId)
            ->where('server_received_at', '>=', now()->subDays(7)->startOfDay())
            ->whereNotNull('fraud_status')
            ->where('fraud_status', '!=', 'low')
            ->count();

        return [
            'pelamar' => $pendingApplicants,
            'fraud' => $flaggedFraud,
        ];
    }

    /**
     * @return array{logbook: int, attendance: int}
     */
    private function computePembimbingLapanganBadges(int $pembimbingLapanganId): array
    {
        if ($pembimbingLapanganId <= 0) {
            return ['logbook' => 0, 'attendance' => 0];
        }

        $pendingLogbooks = DailyLog::query()
            ->whereHas('application', fn ($query) => $query->where('pembimbing_lapangan_id', $pembimbingLapanganId))
            ->where('status_validasi', 'pending')
            ->count();

        $pendingAttendance = Attendance::query()
            ->whereHas('application', fn ($query) => $query->where('pembimbing_lapangan_id', $pembimbingLapanganId))
            ->whereIn('status', ['izin', 'sakit'])
            ->where('validation_status', 'pending')
            ->count();

        return [
            'logbook' => $pendingLogbooks,
            'attendance' => $pendingAttendance,
        ];
    }

    /**
     * @param  array<string, int>  $badges
     * @return list<array{label: string, items: list<array<string, mixed>>}>
     */
    private function buildGroups(string $role, array $badges, Request $request): array
    {
        return match ($role) {
            'admin_kota' => [
                [
                    'label' => 'Utama',
                    'items' => [
                        $this->item('Dashboard', 'dashboard', 'fas fa-th-large', ['dashboard', 'admin.dashboard'], $request),
                    ],
                ],
                [
                    'label' => 'Master Data',
                    'items' => [
                        $this->item('Kelola Data Instansi', 'admin.instansi.index', 'fas fa-building', ['admin.instansi.*'], $request),
                        $this->item('Master Jurusan & Rumpun', 'admin.master.majors.index', 'fas fa-graduation-cap', ['admin.master.*'], $request),
                        $this->item('Manajemen Pengguna', 'admin.users.index', 'fas fa-users-cog', ['admin.users.index', 'admin.users.create', 'admin.users.edit'], $request),
                    ],
                ],
                [
                    'label' => 'Monitoring & Laporan',
                    'items' => [
                        $this->item('Monitoring Logbook', 'admin.users.logbooks', 'fas fa-book', ['admin.users.logbooks*'], $request),
                        $this->item('Registri Sertifikat', 'admin.certificates.index', 'fas fa-certificate', ['admin.certificates.*'], $request),
                        $this->item('Pusat Laporan', 'admin.laporan.hub', 'fas fa-chart-pie', ['admin.laporan', 'admin.laporan.*'], $request),
                    ],
                ],
                [
                    'label' => 'Sistem',
                    'items' => [
                        $this->item('Audit Trail', 'admin.audit_trail', 'fas fa-history', ['admin.audit_trail'], $request),
                        $this->item('Pengaturan Sistem', 'admin.settings.index', 'fas fa-cogs', ['admin.settings.*'], $request),
                    ],
                ],
            ],

            'admin_instansi' => [
                [
                    'label' => 'Utama',
                    'items' => [
                        $this->item('Dashboard', 'dashboard', 'fas fa-th-large', ['dashboard', 'dinas.dashboard'], $request),
                    ],
                ],
                [
                    'label' => 'Rekrutmen & Peserta',
                    'items' => [
                        $this->item('Kelola Lowongan', 'dinas.lowongan.index', 'fas fa-briefcase', ['dinas.lowongan.*'], $request),
                        $this->item('Pelamar Masuk', 'dinas.pelamar', 'fas fa-envelope-open-text', ['dinas.pelamar', 'dinas.pelamar.*'], $request, badge: $badges['pelamar'] ?? 0),
                        $this->item('Monitoring Peserta', 'dinas.peserta.index', 'fas fa-user-check', ['dinas.peserta.*'], $request),
                        $this->item('Data Pembimbing', 'dinas.pembimbing_lapangan.index', 'fas fa-chalkboard-teacher', ['dinas.pembimbing_lapangan.*'], $request),
                    ],
                ],
                [
                    'label' => 'Monitoring & Laporan',
                    'items' => [
                        $this->item('Monitoring Fraud', 'dinas.monitoring.fraud', 'fas fa-shield-alt', ['dinas.monitoring.fraud', 'dinas.monitoring.fraud.*'], $request, badge: $badges['fraud'] ?? 0, tone: 'amber'),
                        $this->item('Pusat Laporan', 'dinas.laporan.hub', 'fas fa-chart-pie', ['dinas.laporan.*'], $request),
                    ],
                ],
                [
                    'label' => 'Operasional & Pengaturan',
                    'items' => [
                        $this->item('Layar QR Kiosk', 'dinas.kiosk.presensi', 'fas fa-qrcode', ['dinas.kiosk.presensi'], $request, external: true),
                        $this->item('Pengaturan Dinas', 'dinas.settings', 'fas fa-sliders-h', ['dinas.settings', 'dinas.pejabat.*'], $request),
                    ],
                ],
            ],

            'peserta' => [
                [
                    'label' => 'Utama',
                    'items' => [
                        $this->item('Dashboard', 'dashboard', 'fas fa-th-large', ['dashboard', 'peserta.dashboard'], $request),
                    ],
                ],
                [
                    'label' => 'Aktivitas Magang',
                    'items' => [
                        $this->item('Logbook Harian', 'peserta.logbook.index', 'fas fa-book-open', ['peserta.logbook.*'], $request),
                        $this->item('Absensi Kehadiran', 'peserta.absensi.index', 'fas fa-user-clock', ['peserta.absensi.*'], $request),
                        $this->item('Sertifikat Magang', 'peserta.sertifikat', 'fas fa-award', ['peserta.sertifikat'], $request),
                    ],
                ],
            ],

            'pembimbing_lapangan' => [
                [
                    'label' => 'Utama',
                    'items' => [
                        $this->item('Dashboard', 'dashboard', 'fas fa-th-large', ['dashboard', 'pembimbing_lapangan.dashboard'], $request),
                    ],
                ],
                [
                    'label' => 'Monitoring Lapangan',
                    'items' => [
                        $this->item('Validasi Logbook', 'pembimbing_lapangan.logbook.index', 'fas fa-book-open', ['pembimbing_lapangan.logbook*'], $request, badge: $badges['logbook'] ?? 0),
                        $this->item('Absensi Peserta', 'pembimbing_lapangan.attendance.index', 'fas fa-clipboard-list', ['pembimbing_lapangan.attendance.*'], $request, badge: $badges['attendance'] ?? 0),
                    ],
                ],
            ],

            'pembimbing' => [
                [
                    'label' => 'Utama',
                    'items' => [
                        $this->item('Daftar Mahasiswa', 'pembimbing.dashboard', 'fas fa-user-graduate', ['dashboard', 'pembimbing.dashboard', 'pembimbing.peserta.*'], $request),
                    ],
                ],
            ],

            default => [
                [
                    'label' => 'Utama',
                    'items' => [
                        $this->item('Dashboard', 'dashboard', 'fas fa-th-large', ['dashboard'], $request),
                    ],
                ],
            ],
        };
    }

    /**
     * @param  array<string, int>  $badges
     * @return list<array<string, mixed>>
     */
    private function buildMobileBottomItems(string $role, array $badges, Request $request): array
    {
        return match ($role) {
            'peserta' => [
                $this->item('Beranda', 'dashboard', 'fas fa-home', ['dashboard', 'peserta.dashboard'], $request),
                $this->item('Logbook', 'peserta.logbook.index', 'fas fa-book-open', ['peserta.logbook.*'], $request),
                $this->item('Absensi', 'peserta.absensi.index', 'fas fa-user-clock', ['peserta.absensi.*'], $request),
                $this->item('Sertifikat', 'peserta.sertifikat', 'fas fa-award', ['peserta.sertifikat'], $request),
            ],
            'admin_instansi' => [
                $this->item('Beranda', 'dashboard', 'fas fa-home', ['dashboard', 'dinas.dashboard'], $request),
                $this->item('Lowongan', 'dinas.lowongan.index', 'fas fa-briefcase', ['dinas.lowongan.*'], $request),
                $this->item('Pelamar', 'dinas.pelamar', 'fas fa-envelope-open-text', ['dinas.pelamar', 'dinas.pelamar.*'], $request, badge: $badges['pelamar'] ?? 0),
                $this->item('Peserta', 'dinas.peserta.index', 'fas fa-user-check', ['dinas.peserta.*'], $request),
            ],
            'admin_kota' => [
                $this->item('Beranda', 'dashboard', 'fas fa-home', ['dashboard', 'admin.dashboard'], $request),
                $this->item('Instansi', 'admin.instansi.index', 'fas fa-building', ['admin.instansi.*'], $request),
                $this->item('Pengguna', 'admin.users.index', 'fas fa-users-cog', ['admin.users.index', 'admin.users.create', 'admin.users.edit'], $request),
                $this->item('Laporan', 'admin.laporan.hub', 'fas fa-chart-pie', ['admin.laporan', 'admin.laporan.*'], $request),
            ],
            'pembimbing_lapangan' => [
                $this->item('Beranda', 'dashboard', 'fas fa-home', ['dashboard', 'pembimbing_lapangan.dashboard'], $request),
                $this->item('Logbook', 'pembimbing_lapangan.logbook.index', 'fas fa-book-open', ['pembimbing_lapangan.logbook*'], $request, badge: $badges['logbook'] ?? 0),
                $this->item('Absensi', 'pembimbing_lapangan.attendance.index', 'fas fa-clipboard-list', ['pembimbing_lapangan.attendance.*'], $request, badge: $badges['attendance'] ?? 0),
                $this->item('Profil', 'profile.edit', 'fas fa-user-circle', ['profile.*'], $request),
            ],
            'pembimbing' => [
                $this->item('Mahasiswa', 'pembimbing.dashboard', 'fas fa-user-graduate', ['dashboard', 'pembimbing.dashboard', 'pembimbing.peserta.*'], $request),
                $this->item('Profil', 'profile.edit', 'fas fa-user-circle', ['profile.*'], $request),
            ],
            default => [
                $this->item('Beranda', 'dashboard', 'fas fa-home', ['dashboard'], $request),
                $this->item('Profil', 'profile.edit', 'fas fa-user-circle', ['profile.*'], $request),
            ],
        };
    }

    /**
     * @param  list<string>  $activePatterns
     * @return array<string, mixed>
     */
    private function item(
        string $label,
        string $routeName,
        string $icon,
        array $activePatterns,
        Request $request,
        int $badge = 0,
        string $tone = 'teal',
        bool $external = false,
    ): array {
        return [
            'label' => $label,
            'route' => $routeName,
            'href' => Route::has($routeName) ? route($routeName) : '#',
            'icon' => $icon,
            'active' => $request->routeIs(...$activePatterns),
            'badge' => max(0, $badge),
            'tone' => $tone,
            'external' => $external,
        ];
    }
}
