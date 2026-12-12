<?php

declare(strict_types=1);

namespace Tests\Feature\Database;

use App\Jobs\CreateDatabaseBackup;
use App\Models\Application;
use App\Models\Attendance;
use App\Models\DatabaseBackup;
use App\Models\Instansi;
use App\Models\InternshipPosition;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BackupAndModelIntegrityTest extends TestCase
{
    use DatabaseTransactions;

    public function test_scheduled_database_backup_writes_gzip_with_size_and_sha256(): void
    {
        Storage::fake('private');
        config(['database.backup_retention_days' => 14]);

        $backup = DatabaseBackup::create([
            'requested_by' => null,
            'type' => 'scheduled',
            'filename' => 'scheduled_test.sql',
            'status' => 'queued',
        ]);

        CreateDatabaseBackup::dispatchSync($backup);

        $backup->refresh();

        $this->assertSame('completed', $backup->status);
        $this->assertStringEndsWith('.sql.gz', $backup->filename);
        $this->assertNotNull($backup->stored_path);
        $this->assertGreaterThan(0, $backup->file_size_bytes);
        $this->assertSame(64, strlen((string) $backup->checksum_sha256));
        $this->assertTrue($backup->expires_at->greaterThan(now()->addDays(13)));
        Storage::disk('private')->assertExists($backup->stored_path);
    }

    public function test_application_and_attendance_casts_and_high_entropy_registration_number(): void
    {
        $instansi = Instansi::create([
            'nama_dinas' => 'Dinas Cast Test',
            'kode_unit_kerja' => 'CAST-01',
            'alamat' => 'Jl. Cast',
        ]);

        $position = InternshipPosition::create([
            'instansi_id' => $instansi->id,
            'judul_posisi' => 'Tester',
            'kuota' => 2,
            'status' => 'buka',
        ]);

        $user = User::factory()->create(['role' => 'peserta']);

        $app = Application::create([
            'user_id' => $user->id,
            'internship_position_id' => $position->id,
            'status' => 'diterima',
            'tanggal_mulai' => '2026-12-01',
            'tanggal_selesai' => '2027-02-28',
            'is_automatic_placement' => 1,
        ])->fresh();

        $this->assertInstanceOf(Carbon::class, $app->tanggal_mulai);
        $this->assertInstanceOf(Carbon::class, $app->tanggal_selesai);
        $this->assertTrue($app->is_automatic_placement);
        $this->assertMatchesRegularExpression('/^REG-\d{6}-[A-Z0-9]{8}$/', $app->nomor_registrasi);

        $att = Attendance::create([
            'application_id' => $app->id,
            'date' => '2026-12-09',
            'status' => 'hadir',
            'validation_status' => 'approved',
            'risk_score' => '15',
        ])->fresh();

        $this->assertInstanceOf(Carbon::class, $att->date);
        $this->assertSame(15, $att->risk_score);
    }
}
