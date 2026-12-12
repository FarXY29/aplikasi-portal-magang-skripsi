<?php

declare(strict_types=1);

namespace Tests\Feature\Database;

use App\Models\Application;
use App\Models\Certificate;
use App\Models\Instansi;
use App\Models\InternshipPosition;
use App\Models\University;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SchemaDriftAuditTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
    }

    public function test_audit_schema_drift_detects_and_reconciles_dual_source_drift(): void
    {
        $university = University::create([
            'name' => 'Universitas Drift Test',
            'city' => 'Banjarmasin',
            'is_active' => true,
        ]);

        // User with legacy role but missing Spatie role + university_id with empty asal_instansi
        $user = User::factory()->create([
            'role' => 'peserta',
            'university_id' => $university->id,
            'asal_instansi' => null,
        ]);

        $instansi = Instansi::create([
            'nama_dinas' => 'Dinas Drift Test',
            'kode_unit_kerja' => 'DRIFT-01',
            'alamat' => 'Jl. Drift',
        ]);

        $position = InternshipPosition::create([
            'instansi_id' => $instansi->id,
            'judul_posisi' => 'Staff Drift',
            'kuota' => 2,
            'status' => 'buka',
        ]);

        // Application with legacy certificate number but missing canonical Certificate row
        $appMissingCert = Application::create([
            'user_id' => $user->id,
            'internship_position_id' => $position->id,
            'status' => 'selesai',
            'tanggal_mulai' => now()->subMonth()->toDateString(),
            'tanggal_selesai' => now()->toDateString(),
            'nomor_sertifikat' => '001/DRIFT/2026',
            'token_verifikasi' => 'TOKEN-DRIFT-001',
        ]);

        // Read-only audit must NOT mutate anything
        $this->artisan('app:audit-schema-drift')
            ->assertExitCode(0);

        $this->assertFalse($user->fresh()->hasRole('peserta'));
        $this->assertNull($user->fresh()->asal_instansi);
        $this->assertDatabaseMissing('certificates', ['application_id' => $appMissingCert->id]);

        // --fix reconciles all detected drift
        $this->artisan('app:audit-schema-drift', ['--fix' => true])
            ->assertExitCode(0);

        $this->assertTrue($user->fresh()->hasRole('peserta'));
        $this->assertSame('Universitas Drift Test', $user->fresh()->asal_instansi);
        $this->assertDatabaseHas('certificates', [
            'application_id' => $appMissingCert->id,
            'nomor_sertifikat' => '001/DRIFT/2026',
            'token_verifikasi' => 'TOKEN-DRIFT-001',
        ]);

        // Subsequent audit should report zero drift for these records
        $cert = Certificate::where('application_id', $appMissingCert->id)->firstOrFail();
        $this->assertSame($appMissingCert->nomor_sertifikat, $cert->nomor_sertifikat);
    }
}
