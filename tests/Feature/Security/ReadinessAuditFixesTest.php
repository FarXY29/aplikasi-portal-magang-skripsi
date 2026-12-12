<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Enums\ApplicationStatus;
use App\Enums\AttendanceFraudStatus;
use App\Exceptions\InvalidApplicationStateTransitionException;
use App\Models\Application;
use App\Models\Attendance;
use App\Models\AttendanceAttempt;
use App\Models\Certificate;
use App\Models\Instansi;
use App\Models\InternshipPosition;
use App\Models\User;
use App\Providers\AppServiceProvider;
use App\Services\ApplicationStateTransitionService;
use App\Services\HtmlSanitizer;
use Carbon\Carbon;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Tests\TestCase;

class ReadinessAuditFixesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
    }

    public function test_html_sanitizer_strips_dangerous_tags_inside_unwrapped_containers(): void
    {
        $payload = '<div><script>alert(1)</script><section><img src="x" onerror="alert(2)"><div><iframe src="javascript:alert(3)"></iframe><p>Konten Aman</p></div></section></div>';

        $clean = HtmlSanitizer::clean($payload);

        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('alert(1)', $clean);
        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringNotContainsString('<iframe', $clean);
        $this->assertStringContainsString('<p>Konten Aman</p>', $clean);
    }

    public function test_untrusted_forwarded_host_header_cannot_poison_generated_urls(): void
    {
        config(['app.public_url' => null, 'app.url' => 'http://localhost']);

        $this->withHeaders([
            'X-Forwarded-Host' => 'evil.attacker.example',
            'X-Forwarded-Proto' => 'https',
        ])->get(route('login'));

        (new AppServiceProvider($this->app))->boot();

        $resetUrl = URL::route('password.reset', ['token' => 'tok123', 'email' => 'user@example.com']);

        $this->assertStringNotContainsString('evil.attacker.example', $resetUrl);
    }

    public function test_admin_instansi_cannot_reactivate_revoked_certificate(): void
    {
        $instansi = Instansi::factory()->create();
        $position = InternshipPosition::factory()->create(['instansi_id' => $instansi->id]);

        $adminInstansi = User::factory()->create([
            'role' => 'admin_instansi',
            'instansi_id' => $instansi->id,
        ]);
        $adminInstansi->assignRole('admin_instansi');

        $peserta = User::factory()->create(['role' => 'peserta']);
        $peserta->assignRole('peserta');

        $app = Application::create([
            'user_id' => $peserta->id,
            'internship_position_id' => $position->id,
            'cv_path' => '-',
            'surat_pengantar_path' => '-',
            'status' => 'selesai',
            'nilai_rata_rata' => 90,
            'nomor_sertifikat' => 'CERT-REV-001',
            'token_verifikasi' => 'token-revoked-001',
        ]);

        $certificate = Certificate::create([
            'application_id' => $app->id,
            'nomor_sertifikat' => 'CERT-REV-001',
            'token_verifikasi' => 'token-revoked-001',
            'status' => 'revoked',
            'revoked_at' => now(),
            'revoked_reason' => 'Pelanggaran integritas data.',
            'published_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($adminInstansi)->post(route('dinas.sertifikat.store', $app->id), [
            'nomor_sertifikat' => 'CERT-REV-001',
            'tanggal_sertifikat' => now()->toDateString(),
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertSame('revoked', $certificate->fresh()->status);
    }

    public function test_state_transition_revalidates_locked_status_against_stale_model(): void
    {
        $instansi = Instansi::factory()->create();
        $position = InternshipPosition::factory()->create(['instansi_id' => $instansi->id, 'kuota' => 5]);
        $peserta = User::factory()->create(['role' => 'peserta']);
        $peserta->assignRole('peserta');

        $app = Application::create([
            'user_id' => $peserta->id,
            'internship_position_id' => $position->id,
            'cv_path' => '-',
            'surat_pengantar_path' => '-',
            'status' => 'pending',
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai' => now()->addDays(30)->toDateString(),
        ]);

        // Ambil salinan stale sementara DB sudah berubah menjadi ditolak.
        $staleCopy = Application::findOrFail($app->id);
        Application::whereKey($app->id)->update(['status' => 'ditolak']);

        $this->expectException(InvalidApplicationStateTransitionException::class);

        app(ApplicationStateTransitionService::class)->transition($staleCopy, ApplicationStatus::Diterima);
    }

    public function test_clean_clock_out_preserves_higher_clock_in_fraud_score_and_status(): void
    {
        Carbon::setTestNow(Carbon::today()->setTime(17, 0, 0));

        try {
            config(['attendance.enabled' => true, 'attendance.require_nonce' => false, 'attendance.mode' => 'shadow']);

            $instansi = Instansi::factory()->create([
                'latitude' => -3.3194,
                'longitude' => 114.5908,
                'radius_absen' => 200,
                'jam_mulai_masuk' => '07:00:00',
                'jam_mulai_pulang' => '16:00:00',
                'qr_absensi_enabled' => false,
            ]);
            $position = InternshipPosition::factory()->create(['instansi_id' => $instansi->id]);
            $peserta = User::factory()->create(['role' => 'peserta']);
            $peserta->assignRole('peserta');

            $app = Application::create([
                'user_id' => $peserta->id,
                'internship_position_id' => $position->id,
                'cv_path' => '-',
                'surat_pengantar_path' => '-',
                'status' => 'diterima',
                'tanggal_mulai' => Carbon::today()->subDays(5)->toDateString(),
                'tanggal_selesai' => Carbon::today()->addDays(25)->toDateString(),
            ]);

            $attendance = Attendance::create([
                'application_id' => $app->id,
                'date' => Carbon::today()->toDateString(),
                'status' => 'hadir',
                'clock_in' => '08:00:00',
                'validation_status' => 'approved',
                'risk_score' => 85,
                'fraud_status' => AttendanceFraudStatus::VeryHigh->value,
            ]);

            $challenge = $this->actingAs($peserta)->getJson(route('peserta.absensi.challenge'))->assertOk()->json();

            $response = $this->actingAs($peserta)->post(route('peserta.absen.pulang'), [
                'latitude' => -3.3194,
                'longitude' => 114.5908,
                'accuracy' => 15,
                'nonce' => $challenge['nonce'],
            ]);

            $response->assertRedirect();
            $attendance->refresh();

            $this->assertNotNull($attendance->clock_out);
            $this->assertSame(85, $attendance->risk_score);
            $this->assertSame(AttendanceFraudStatus::VeryHigh->value, $attendance->fraud_status);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_profile_signature_upload_is_stored_on_private_disk(): void
    {
        Storage::fake('private');
        Storage::fake('public');

        $instansi = Instansi::factory()->create();
        $mentor = User::factory()->create([
            'role' => 'pembimbing_lapangan',
            'instansi_id' => $instansi->id,
        ]);
        $mentor->assignRole('pembimbing_lapangan');

        $png = UploadedFile::fake()->image('ttd.png', 200, 100);

        $response = $this->actingAs($mentor)->patch(route('profile.update'), [
            'name' => $mentor->name,
            'email' => $mentor->email,
            'signature' => $png,
        ]);

        $response->assertRedirect(route('profile.edit'));

        $mentor->refresh();
        $this->assertNotNull($mentor->signature);
        Storage::disk('private')->assertExists($mentor->signature);
        Storage::disk('public')->assertMissing($mentor->signature);
    }

    public function test_fraud_monitoring_counts_rejected_attempts_and_sanitizes_csv_formulas(): void
    {
        $instansi = Instansi::factory()->create();
        $position = InternshipPosition::factory()->create(['instansi_id' => $instansi->id]);

        $adminInstansi = User::factory()->create([
            'role' => 'admin_instansi',
            'instansi_id' => $instansi->id,
        ]);
        $adminInstansi->assignRole('admin_instansi');

        $peserta = User::factory()->create([
            'role' => 'peserta',
            'name' => '=CMD|"/C calc"!A0',
        ]);
        $peserta->assignRole('peserta');

        $app = Application::create([
            'user_id' => $peserta->id,
            'internship_position_id' => $position->id,
            'cv_path' => '-',
            'surat_pengantar_path' => '-',
            'status' => 'diterima',
        ]);

        AttendanceAttempt::create([
            'user_id' => $peserta->id,
            'application_id' => $app->id,
            'instance_id' => $instansi->id,
            'attendance_type' => 'clock_in',
            'attempt_uuid' => (string) Str::uuid(),
            'server_received_at' => now(),
            'ip_address' => '127.0.0.1',
            'user_agent' => '+HYPERLINK("http://evil.example","Click")',
            'risk_score' => 100,
            'fraud_status' => 'critical',
            'risk_indicators' => [
                'INVALID_NONCE',
                'outcome' => 'rejected',
                'decision' => 'reject',
            ],
        ]);

        $indexResp = $this->actingAs($adminInstansi)->get(route('dinas.monitoring.fraud'));
        $indexResp->assertOk();
        $this->assertSame(1, $indexResp->viewData('stats')['rejected_attempts']);

        $exportResp = $this->actingAs($adminInstansi)->get(route('dinas.monitoring.fraud.export'));
        $exportResp->assertOk();
        $csv = $exportResp->streamedContent();

        $this->assertStringContainsString("'=CMD|", $csv);
        $this->assertStringContainsString("'+HYPERLINK(", $csv);
    }

    public function test_ungraded_intern_cannot_download_certificate_even_when_number_exists(): void
    {
        $instansi = Instansi::factory()->create();
        $position = InternshipPosition::factory()->create(['instansi_id' => $instansi->id]);
        $peserta = User::factory()->create([
            'role' => 'peserta',
            'nik' => '6371012345670099',
            'asal_instansi' => 'Universitas Lambung Mangkurat',
        ]);
        $peserta->assignRole('peserta');

        $app = Application::create([
            'user_id' => $peserta->id,
            'internship_position_id' => $position->id,
            'cv_path' => '-',
            'surat_pengantar_path' => '-',
            'status' => 'selesai',
            'nomor_sertifikat' => 'AUTO-001/2026',
            'saran_peserta' => 'Sangat baik.',
            'nilai_rata_rata' => null,
        ]);

        $response = $this->actingAs($peserta)->get(route('peserta.sertifikat', $app->id));

        $response->assertRedirect(route('peserta.dashboard'));
        $response->assertSessionHas('error');
    }

    public function test_peserta_cannot_apply_to_closed_position_or_duplicate_automatic_position(): void
    {
        Storage::fake('private');

        $instansi = Instansi::factory()->create();
        $closedPos = InternshipPosition::factory()->create([
            'instansi_id' => $instansi->id,
            'status' => 'tutup',
            'kuota' => 3,
            'required_major' => null,
            'required_major_category_id' => null,
        ]);
        $openPos = InternshipPosition::factory()->create([
            'instansi_id' => $instansi->id,
            'status' => 'buka',
            'kuota' => 3,
            'required_major' => null,
            'required_major_category_id' => null,
        ]);

        $peserta = User::factory()->create(['role' => 'peserta']);
        $peserta->assignRole('peserta');

        $pdf = UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf');

        $closedResp = $this->actingAs($peserta)->post(route('peserta.daftar', $closedPos->id), [
            'surat' => $pdf,
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai' => now()->addDays(30)->toDateString(),
        ]);

        $closedResp->assertRedirect(route('peserta.dashboard'));
        $closedResp->assertSessionHas('error');
        $this->assertSame(0, Application::where('user_id', $peserta->id)->count());

        // Apply once to the only open position, then automatic placement must not duplicate it.
        Application::create([
            'user_id' => $peserta->id,
            'internship_position_id' => $openPos->id,
            'cv_path' => '-',
            'surat_pengantar_path' => '-',
            'status' => 'pending',
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai' => now()->addDays(30)->toDateString(),
        ]);

        $autoResp = $this->actingAs($peserta)->post(route('peserta.apply_automatic.store'), [
            'surat' => UploadedFile::fake()->create('surat2.pdf', 100, 'application/pdf'),
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai' => now()->addDays(30)->toDateString(),
        ]);

        $autoResp->assertRedirect();
        $autoResp->assertSessionHas('error');
        $this->assertSame(1, Application::where('user_id', $peserta->id)->where('internship_position_id', $openPos->id)->count());
    }

    public function test_public_tracking_keyword_redirects_to_throttled_search_and_kiosk_is_throttled(): void
    {
        $response = $this->get(route('tracking.index', ['keyword' => 'REG-202612-ABCDE']));
        $response->assertRedirect(route('tracking.search', ['keyword' => 'REG-202612-ABCDE']));

        $kioskRoute = Route::getRoutes()->getByName('kiosk.presensi.public');
        $this->assertNotNull($kioskRoute);
        $this->assertContains('throttle:30,1', $kioskRoute->gatherMiddleware());
    }

    public function test_pembimbing_lapangan_cannot_view_unassigned_intern_or_grade_expelled_intern(): void
    {
        $instansi = Instansi::factory()->create();
        $position = InternshipPosition::factory()->create(['instansi_id' => $instansi->id]);

        $mentorA = User::factory()->create(['role' => 'pembimbing_lapangan', 'instansi_id' => $instansi->id]);
        $mentorA->assignRole('pembimbing_lapangan');

        $mentorB = User::factory()->create(['role' => 'pembimbing_lapangan', 'instansi_id' => $instansi->id]);
        $mentorB->assignRole('pembimbing_lapangan');

        $peserta = User::factory()->create(['role' => 'peserta']);
        $peserta->assignRole('peserta');

        $appAssignedToA = Application::create([
            'user_id' => $peserta->id,
            'internship_position_id' => $position->id,
            'pembimbing_lapangan_id' => $mentorA->id,
            'cv_path' => '-',
            'surat_pengantar_path' => '-',
            'status' => 'diterima',
        ]);

        // Mentor B di instansi sama TIDAK boleh melihat logbook peserta bimbingan Mentor A.
        $this->actingAs($mentorB)
            ->get(route('pembimbing_lapangan.logbook', $appAssignedToA->id))
            ->assertForbidden();

        // Mentor A TIDAK boleh memberi nilai pada peserta yang sudah dikeluarkan.
        $appAssignedToA->update(['status' => 'dikeluarkan']);
        $this->actingAs($mentorA)
            ->post(route('pembimbing_lapangan.simpan_nilai', $appAssignedToA->id), [
                'nilai_kerajinan' => 85,
                'nilai_disiplin' => 85,
                'nilai_adaptasi' => 85,
                'nilai_kreatifitas' => 85,
                'nilai_skill_pengetahuan' => 85,
            ])
            ->assertForbidden();
    }

    public function test_batch_validate_empty_log_ids_and_invalid_print_absensi_month_do_not_crash(): void
    {
        $instansi = Instansi::factory()->create();
        $position = InternshipPosition::factory()->create(['instansi_id' => $instansi->id]);

        $mentor = User::factory()->create(['role' => 'pembimbing_lapangan', 'instansi_id' => $instansi->id]);
        $mentor->assignRole('pembimbing_lapangan');

        $adminInstansi = User::factory()->create(['role' => 'admin_instansi', 'instansi_id' => $instansi->id]);
        $adminInstansi->assignRole('admin_instansi');

        $peserta = User::factory()->create(['role' => 'peserta']);
        $peserta->assignRole('peserta');

        $app = Application::create([
            'user_id' => $peserta->id,
            'internship_position_id' => $position->id,
            'pembimbing_lapangan_id' => $mentor->id,
            'cv_path' => '-',
            'surat_pengantar_path' => '-',
            'status' => 'diterima',
        ]);

        // Nonexistent log_ids must not throw 500 on $logs->last()->id.
        $this->actingAs($mentor)
            ->post(route('pembimbing_lapangan.logbook.batch_validasi'), [
                'log_ids' => [999999],
                'status' => 'disetujui',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        // Invalid month string must not throw Carbon exception.
        $this->actingAs($adminInstansi)
            ->get(route('dinas.peserta.absensi.pdf', ['id' => $app->id, 'bulan' => 'not-a-month']))
            ->assertOk();
    }

    public function test_settings_validation_rejects_invalid_times_coords_and_admin_cannot_demote_self(): void
    {
        $instansi = Instansi::factory()->create();
        $adminInstansi = User::factory()->create(['role' => 'admin_instansi', 'instansi_id' => $instansi->id]);
        $adminInstansi->assignRole('admin_instansi');

        $this->actingAs($adminInstansi)
            ->put(route('dinas.settings.update'), [
                'jam_mulai_masuk' => '99:99',
                'latitude' => 120.5,
                'longitude' => 250.0,
            ])
            ->assertSessionHasErrors(['jam_mulai_masuk', 'latitude', 'longitude']);

        $adminKota = User::factory()->create(['role' => 'admin_kota']);
        $adminKota->assignRole('admin_kota');

        $this->actingAs($adminKota)
            ->put(route('admin.users.update', $adminKota->id), [
                'name' => $adminKota->name,
                'email' => $adminKota->email,
                'role' => 'peserta',
                'asal_instansi' => 'Test Univ',
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame('admin_kota', $adminKota->fresh()->role);
    }

    public function test_certificate_save_invalidates_landing_page_stats_cache(): void
    {
        $instansi = Instansi::factory()->create();
        $position = InternshipPosition::factory()->create(['instansi_id' => $instansi->id]);
        $peserta = User::factory()->create(['role' => 'peserta']);
        $peserta->assignRole('peserta');

        $app = Application::create([
            'user_id' => $peserta->id,
            'internship_position_id' => $position->id,
            'cv_path' => '-',
            'surat_pengantar_path' => '-',
            'status' => 'selesai',
        ]);

        Cache::put('landing_page_stats_v4', ['totalSertifikat' => 0], 600);

        $cert = Certificate::create([
            'application_id' => $app->id,
            'nomor_sertifikat' => 'CERT-CACHE-001',
            'token_verifikasi' => 'token-cache-001',
            'status' => 'active',
            'published_at' => now(),
        ]);

        $this->assertNull(Cache::get('landing_page_stats_v4'));

        Cache::put('landing_page_stats_v4', ['totalSertifikat' => 1], 600);
        $cert->update(['status' => 'revoked']);
        $this->assertNull(Cache::get('landing_page_stats_v4'));
    }
}
