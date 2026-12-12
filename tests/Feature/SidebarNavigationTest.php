<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Attendance;
use App\Models\AttendanceAttempt;
use App\Models\DailyLog;
use App\Models\Instansi;
use App\Models\InternshipPosition;
use App\Models\User;
use App\Services\SidebarNavigationService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Str;
use Tests\TestCase;

class SidebarNavigationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_kota_sidebar_renders_semantic_groups_audit_trail_and_active_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin_kota',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('id="app-sidebar"', false);
        $response->assertSee('Master Data');
        $response->assertSee('Monitoring &amp; Laporan', false);
        $response->assertSee('Sistem');
        $response->assertSee('Audit Trail');
        $response->assertSee(route('admin.audit_trail'), false);
        $response->assertSee('aria-current="page"', false);

        // Upward account popover items & no duplicate sidebar collapse chevron
        $response->assertSee('Pengaturan Profil');
        $response->assertSee('Beranda Publik');
        $response->assertSee('Mode Gelap');
        $response->assertDontSee('fa-angle-left', false);
        $response->assertDontSee('fa-grid-horizontal', false);
    }

    public function test_admin_instansi_sidebar_renders_fraud_monitoring_kiosk_and_live_badges(): void
    {
        $instansi = Instansi::create([
            'nama_dinas' => 'Dinas Sidebar Test',
            'kode_unit_kerja' => 'DST-01',
            'alamat' => 'Jl. Sidebar No. 1',
            'nama_pejabat' => 'Kepala Dinas Test',
            'nip_pejabat' => '198001012005011001',
        ]);

        $adminInstansi = User::factory()->create([
            'role' => 'admin_instansi',
            'instansi_id' => $instansi->id,
        ]);

        $position = InternshipPosition::create([
            'instansi_id' => $instansi->id,
            'judul_posisi' => 'Staf IT Magang',
            'kuota' => 5,
            'deskripsi' => 'Posisi uji sidebar',
            'status' => 'buka',
        ]);

        $peserta = User::factory()->create([
            'role' => 'peserta',
        ]);

        $application = Application::create([
            'user_id' => $peserta->id,
            'internship_position_id' => $position->id,
            'status' => ApplicationStatus::Pending->value,
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->addMonth()->toDateString(),
        ]);

        AttendanceAttempt::create([
            'user_id' => $peserta->id,
            'application_id' => $application->id,
            'instance_id' => $instansi->id,
            'attendance_type' => 'clock_in',
            'attempt_uuid' => (string) Str::uuid(),
            'server_received_at' => now(),
            'risk_score' => 65,
            'fraud_status' => 'high',
        ]);

        SidebarNavigationService::forgetCache($adminInstansi);

        $response = $this->actingAs($adminInstansi)->get(route('dinas.dashboard'));

        $response->assertOk();
        $response->assertSee('Rekrutmen &amp; Peserta', false);
        $response->assertSee('Monitoring Fraud');
        $response->assertSee(route('dinas.monitoring.fraud'), false);
        $response->assertSee('Layar QR Kiosk');
        $response->assertSee(route('dinas.kiosk.presensi'), false);
        $response->assertSee('target="_blank"', false);
        $response->assertSee('aria-label="1 perlu ditinjau"', false);
    }

    public function test_pembimbing_lapangan_sidebar_and_mobile_bottom_nav_sync_logbook_and_badges(): void
    {
        $instansi = Instansi::create([
            'nama_dinas' => 'Dinas Lapangan Test',
            'kode_unit_kerja' => 'DLT-01',
            'alamat' => 'Jl. Lapangan No. 2',
            'nama_pejabat' => 'Pejabat Lapangan',
            'nip_pejabat' => '198101012006011001',
        ]);

        $pembimbing = User::factory()->create([
            'role' => 'pembimbing_lapangan',
            'instansi_id' => $instansi->id,
        ]);

        $position = InternshipPosition::create([
            'instansi_id' => $instansi->id,
            'judul_posisi' => 'Analis Data',
            'kuota' => 3,
            'deskripsi' => 'Posisi uji lapangan',
            'status' => 'buka',
        ]);

        $peserta = User::factory()->create([
            'role' => 'peserta',
        ]);

        $application = Application::create([
            'user_id' => $peserta->id,
            'internship_position_id' => $position->id,
            'pembimbing_lapangan_id' => $pembimbing->id,
            'status' => ApplicationStatus::Diterima->value,
            'tanggal_mulai' => now()->subWeek()->toDateString(),
            'tanggal_selesai' => now()->addMonth()->toDateString(),
        ]);

        DailyLog::create([
            'application_id' => $application->id,
            'tanggal' => now()->toDateString(),
            'kegiatan' => 'Uji logbook pending untuk badge sidebar.',
            'status_validasi' => 'pending',
        ]);

        Attendance::create([
            'application_id' => $application->id,
            'date' => now()->toDateString(),
            'status' => 'izin',
            'validation_status' => 'pending',
            'description' => 'Izin keperluan kampus',
        ]);

        SidebarNavigationService::forgetCache($pembimbing);

        $response = $this->actingAs($pembimbing)->get(route('pembimbing_lapangan.dashboard'));

        $response->assertOk();
        $response->assertSee('Validasi Logbook');
        $response->assertSee('Absensi Peserta');
        $response->assertSee(route('pembimbing_lapangan.logbook.index'), false);
        $response->assertSee('aria-label="1 perlu ditinjau"', false);
    }

    public function test_peserta_and_pembimbing_sekolah_sidebars_render_expected_links(): void
    {
        $peserta = User::factory()->create([
            'role' => 'peserta',
        ]);

        $pesertaResponse = $this->actingAs($peserta)->get(route('peserta.dashboard'));
        $pesertaResponse->assertOk();
        $pesertaResponse->assertSee('Aktivitas Magang');
        $pesertaResponse->assertSee('Logbook Harian');
        $pesertaResponse->assertSee('Absensi Kehadiran');
        $pesertaResponse->assertSee('Sertifikat Magang');
        $pesertaResponse->assertSee('aria-current="page"', false);

        $pembimbingSekolah = User::factory()->create([
            'role' => 'pembimbing',
        ]);

        $pembimbingResponse = $this->actingAs($pembimbingSekolah)->get(route('pembimbing.dashboard'));
        $pembimbingResponse->assertOk();
        $pembimbingResponse->assertSee('Daftar Mahasiswa');
        $pembimbingResponse->assertSee('aria-current="page"', false);
        $pembimbingResponse->assertDontSee('Dashboard Beranda');
    }

    public function test_sidebar_link_component_caps_large_badges_at_99_plus(): void
    {
        $rendered = Blade::render(
            '<x-ui.sidebar-link href="/test" label="Pelamar Masuk" icon="fas fa-envelope" :badge="125" :active="true" />'
        );

        $this->assertStringContainsString('99+', $rendered);
        $this->assertStringContainsString('aria-current="page"', $rendered);
        $this->assertStringContainsString('Pelamar Masuk', $rendered);
    }
}
