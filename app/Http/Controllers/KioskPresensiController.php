<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Instansi;
use App\Services\Attendance\DynamicQrService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class KioskPresensiController extends Controller
{
    public function __construct(
        private readonly DynamicQrService $qrService,
    ) {}

    /**
     * Tampilkan halaman Kiosk Standalone untuk Monitor/TV/Tablet kantor instansi.
     */
    public function showKiosk(Request $request, ?string $kiosk_token = null): View
    {
        $instansi = $this->resolveInstansi($request, $kiosk_token);

        // GET publik tidak boleh menulis baris instansi pada setiap kunjungan;
        // token hanya dibuat bila belum ada.
        if (empty($instansi->kiosk_token)) {
            $instansi->ensureKioskToken();
        }

        $tokenData = $this->qrService->generateTokenData($instansi);
        $qrSvg = $this->qrService->generateQrSvg($tokenData['token'], 320);

        // URL bertanda tangan untuk poller kiosk (layar publik tanpa sesi login).
        $liveQrSignedUrl = URL::temporarySignedRoute(
            'kiosk.live_qr',
            now()->addHours(12),
            ['kiosk_token' => $instansi->kiosk_token]
        );

        $kiosk = $this->buildViewData($instansi, $tokenData, $liveQrSignedUrl);

        return view('kiosk.presensi', compact('instansi', 'tokenData', 'qrSvg', 'liveQrSignedUrl', 'kiosk'));
    }

    /**
     * API Fetch live dynamic QR code baru (JSON).
     */
    public function fetchLiveQr(Request $request, ?string $kiosk_token = null): JsonResponse
    {
        $instansi = $this->resolveInstansi($request, $kiosk_token);

        $tokenData = $this->qrService->generateTokenData($instansi);
        $svg = $this->qrService->generateQrSvg($tokenData['token'], 320);

        return response()->json([
            'success' => true,
            'svg' => $svg,
            'remaining_seconds' => $tokenData['remaining_seconds'],
            'interval' => $tokenData['interval'],
            'expires_at' => $tokenData['expires_at'],
            'server_time' => $tokenData['server_time'],
        ]);
    }

    /**
     * Siapkan data tampilan terstruktur agar Blade tetap bersih dan bebas logika bisnis.
     *
     * @param  array{token: string, interval: int, step: int, remaining_seconds: int, expires_at: int, server_time: int}  $tokenData
     * @return array<string, mixed>
     */
    private function buildViewData(Instansi $instansi, array $tokenData, string $liveQrSignedUrl): array
    {
        $timezone = (string) config('app.timezone', 'Asia/Makassar');
        $timezoneLabel = $this->resolveTimezoneLabel($timezone);
        $interval = max(1, (int) ($tokenData['interval'] ?? DynamicQrService::ROTATION_INTERVAL));
        $remainingSeconds = max(0, (int) $tokenData['remaining_seconds']);
        $progressPercent = round(max(0, min(100, ($remainingSeconds / $interval) * 100)), 2);

        $user = Auth::user();
        $canAccessDashboard = $user !== null && $user->hasPortalRole(['admin_instansi', 'pembimbing_lapangan']);

        $fetchUrl = ! empty($instansi->kiosk_token)
            ? $liveQrSignedUrl
            : route('dinas.kiosk.live_qr.auth', [], false);

        return [
            'can_access_dashboard' => $canAccessDashboard,
            'dashboard_url' => $canAccessDashboard ? route('dinas.dashboard') : null,
            'fetch_url' => $fetchUrl,
            'timezone' => $timezone,
            'timezone_label' => $timezoneLabel,
            'initial_date' => Carbon::now($timezone)->locale('id')->translatedFormat('l, d F Y'),
            'jam_masuk' => Carbon::parse($instansi->jam_mulai_masuk ?? '07:30')->format('H:i'),
            'jam_pulang' => Carbon::parse($instansi->jam_mulai_pulang ?? '16:00')->format('H:i'),
            'radius_absen' => (int) ($instansi->radius_absen ?? 100),
            'interval' => $interval,
            'remaining_seconds' => $remainingSeconds,
            'progress_percent' => $progressPercent,
            'server_time' => (int) $tokenData['server_time'],
            'instructions' => [
                [
                    'icon' => 'fa-mobile-screen-button',
                    'title' => '1. Buka Portal Peserta',
                    'prefix' => 'Login ke akun magang Anda melalui browser HP dan buka menu ',
                    'highlight' => 'Dashboard Peserta',
                    'suffix' => '.',
                ],
                [
                    'icon' => 'fa-qrcode',
                    'title' => '2. Pindai Kode QR',
                    'prefix' => 'Klik tombol ',
                    'highlight' => 'Absen Datang / Pulang',
                    'suffix' => ' untuk membuka kamera dan scan kode dinamis di layar ini.',
                ],
                [
                    'icon' => 'fa-shield-halved',
                    'title' => '3. Kehadiran Tervalidasi',
                    'prefix' => 'Sistem memvalidasi koordinat GPS kantor & token keamanan secara instan dalam 1 klik.',
                    'highlight' => null,
                    'suffix' => null,
                ],
            ],
        ];
    }

    /**
     * Konversi nama timezone IANA Indonesia ke singkatan tampilan lokal.
     */
    private function resolveTimezoneLabel(string $timezone): string
    {
        return match ($timezone) {
            'Asia/Jakarta', 'Asia/Pontianak' => 'WIB',
            'Asia/Makassar' => 'WITA',
            'Asia/Jayapura' => 'WIT',
            default => Carbon::now($timezone)->format('T'),
        };
    }

    /**
     * Resolve instansi baik melalui public kiosk_token maupun authenticated user session.
     */
    private function resolveInstansi(Request $request, ?string $kiosk_token): Instansi
    {
        if (! empty($kiosk_token)) {
            return Instansi::where('kiosk_token', $kiosk_token)->firstOrFail();
        }

        $user = Auth::user();
        if ($user && $user->instansi) {
            return $user->instansi;
        }

        abort(403, 'Akses Kiosk tidak diizinkan. Token kantor tidak ditemukan.');
    }
}
