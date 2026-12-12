<?php

declare(strict_types=1);

namespace Tests\Feature\Database;

use App\Models\Application;
use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\DailyLog;
use App\Models\Instansi;
use App\Models\InternshipPosition;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SoftDeletesAndProtectionTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
    }

    public function test_soft_deleting_core_models_preserves_historical_children(): void
    {
        $instansi = Instansi::create([
            'nama_dinas' => 'Dinas Uji SoftDelete',
            'kode_unit_kerja' => 'TEST-SD-01',
            'alamat' => 'Jl. Test SoftDelete',
        ]);

        $position = InternshipPosition::create([
            'instansi_id' => $instansi->id,
            'judul_posisi' => 'Analis Data',
            'kuota' => 2,
            'status' => 'buka',
        ]);

        $peserta = User::factory()->create(['role' => 'peserta']);
        $peserta->assignRole('peserta');

        $app = Application::create([
            'user_id' => $peserta->id,
            'internship_position_id' => $position->id,
            'status' => 'selesai',
            'tanggal_mulai' => now()->subMonth()->toDateString(),
            'tanggal_selesai' => now()->toDateString(),
        ]);

        $attendance = Attendance::create([
            'application_id' => $app->id,
            'date' => now()->toDateString(),
            'status' => 'hadir',
            'validation_status' => 'approved',
        ]);

        $log = DailyLog::create([
            'application_id' => $app->id,
            'tanggal' => now()->toDateString(),
            'kegiatan' => 'Dokumentasi sistem',
            'status_validasi' => 'disetujui',
        ]);

        $cert = Certificate::create([
            'application_id' => $app->id,
            'nomor_sertifikat' => 'CERT-SD-001',
            'token_verifikasi' => 'TOKEN-SD-001',
            'status' => 'active',
            'published_at' => now(),
        ]);

        // Soft-deleting parent models must NEVER hard-delete historical children
        $instansi->delete();
        $position->delete();
        $peserta->delete();
        $app->delete();

        $this->assertSoftDeleted('instansis', ['id' => $instansi->id]);
        $this->assertSoftDeleted('internship_positions', ['id' => $position->id]);
        $this->assertSoftDeleted('users', ['id' => $peserta->id]);
        $this->assertSoftDeleted('applications', ['id' => $app->id]);

        $this->assertDatabaseHas('attendances', ['id' => $attendance->id]);
        $this->assertDatabaseHas('daily_logs', ['id' => $log->id]);
        $this->assertDatabaseHas('certificates', ['id' => $cert->id]);
    }

    public function test_admin_kota_cannot_delete_instansi_with_active_internship_or_issued_certificate(): void
    {
        $adminKota = User::factory()->create(['role' => 'admin_kota']);
        $adminKota->assignRole('admin_kota');

        $instansi = Instansi::create([
            'nama_dinas' => 'Dinas Terproteksi',
            'kode_unit_kerja' => 'TEST-PROT-01',
            'alamat' => 'Jl. Proteksi',
        ]);

        $position = InternshipPosition::create([
            'instansi_id' => $instansi->id,
            'judul_posisi' => 'Staff IT',
            'kuota' => 2,
            'status' => 'buka',
        ]);

        $peserta = User::factory()->create(['role' => 'peserta']);
        $peserta->assignRole('peserta');

        Application::create([
            'user_id' => $peserta->id,
            'internship_position_id' => $position->id,
            'status' => 'diterima',
            'tanggal_mulai' => now()->subDays(5)->toDateString(),
            'tanggal_selesai' => now()->addDays(25)->toDateString(),
        ]);

        $this->actingAs($adminKota)
            ->delete(route('admin.instansi.destroy', $instansi->id))
            ->assertSessionHas('error');

        $this->assertNotSoftDeleted('instansis', ['id' => $instansi->id]);
    }

    public function test_admin_instansi_cannot_delete_position_with_issued_certificate(): void
    {
        $instansi = Instansi::create([
            'nama_dinas' => 'Dinas Sertifikat',
            'kode_unit_kerja' => 'TEST-CERT-01',
            'alamat' => 'Jl. Sertifikat',
        ]);

        $adminInstansi = User::factory()->create([
            'role' => 'admin_instansi',
            'instansi_id' => $instansi->id,
        ]);
        $adminInstansi->assignRole('admin_instansi');

        $position = InternshipPosition::create([
            'instansi_id' => $instansi->id,
            'judul_posisi' => 'Staff Arsip',
            'kuota' => 2,
            'status' => 'buka',
        ]);

        $peserta = User::factory()->create(['role' => 'peserta']);
        $peserta->assignRole('peserta');

        $app = Application::create([
            'user_id' => $peserta->id,
            'internship_position_id' => $position->id,
            'status' => 'selesai',
            'tanggal_mulai' => now()->subMonths(2)->toDateString(),
            'tanggal_selesai' => now()->toDateString(),
        ]);

        Certificate::create([
            'application_id' => $app->id,
            'nomor_sertifikat' => 'CERT-PROT-001',
            'token_verifikasi' => 'TOKEN-PROT-001',
            'status' => 'active',
            'published_at' => now(),
        ]);

        $this->actingAs($adminInstansi)
            ->delete(route('dinas.lowongan.destroy', $position->id))
            ->assertSessionHas('error');

        $this->assertNotSoftDeleted('internship_positions', ['id' => $position->id]);
    }
}
