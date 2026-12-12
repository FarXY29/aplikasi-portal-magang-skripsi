<?php

declare(strict_types=1);

namespace Tests\Feature\AdminKota;

use App\Models\AuditLog;
use App\Models\Instansi;
use App\Models\InternshipPosition;
use App\Models\User;
use App\Support\AuditEventCatalog;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use LogicException;
use Tests\TestCase;

class AuditTrailTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
    }

    public function test_only_admin_kota_can_access_audit_trail_and_exports(): void
    {
        $peserta = User::factory()->create(['role' => 'peserta']);
        $peserta->syncPrimaryRole();

        $adminInstansi = User::factory()->create(['role' => 'admin_instansi']);
        $adminInstansi->syncPrimaryRole();

        foreach ([$peserta, $adminInstansi] as $user) {
            $this->actingAs($user)->get(route('admin.audit_trail'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.audit_trail.export_csv'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.audit_trail.export_pdf'))->assertForbidden();
        }
    }

    public function test_audit_trail_filters_by_preset_severity_category_search_role_date_and_pivots(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kota']);
        $admin->syncPrimaryRole();

        $actorA = User::factory()->create([
            'name' => 'Aktor Alfa Audit',
            'email' => 'alfa-audit@example.test',
            'role' => 'admin_instansi',
        ]);
        $actorA->syncPrimaryRole();

        $actorB = User::factory()->create([
            'name' => 'Aktor Beta Audit',
            'email' => 'beta-audit@example.test',
            'role' => 'peserta',
        ]);
        $actorB->syncPrimaryRole();

        AuditLog::create([
            'user_id' => $actorA->id,
            'action' => 'attendance.fraud.blocked',
            'auditable_type' => User::class,
            'auditable_id' => $actorB->id,
            'metadata' => ['risk_score' => 95],
            'ip_address' => '10.20.30.40',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0) Chrome/125.0',
        ]);

        AuditLog::create([
            'user_id' => $actorB->id,
            'action' => 'daily_log.created',
            'metadata' => ['target_name' => 'Catatan Rutin'],
            'ip_address' => '10.20.30.99',
            'user_agent' => 'Mozilla/5.0 (Linux; Android 14) Chrome/125.0 Mobile',
        ]);

        // Fraud preset + IP pivot should only surface the blocked fraud log
        $response = $this->actingAs($admin)->get(route('admin.audit_trail', [
            'preset' => 'fraud',
            'ip' => '10.20.30.40',
        ]));

        $response->assertOk()
            ->assertSee('Absensi Diblokir (Fraud)')
            ->assertSee('alfa-audit@example.test')
            ->assertDontSee('Catatan Rutin');

        // Role filter should filter by primary Spatie role
        $roleResponse = $this->actingAs($admin)->get(route('admin.audit_trail', [
            'role' => 'peserta',
            'category' => 'logbook',
        ]));

        $roleResponse->assertOk()
            ->assertSee('beta-audit@example.test')
            ->assertDontSee('alfa-audit@example.test');
    }

    public function test_csv_export_sanitizes_formula_injection_and_records_self_audit(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kota']);
        $admin->syncPrimaryRole();

        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'user.updated',
            'summary' => '=CMD|"/C calc"!A0',
            'metadata' => ['target_name' => '+SUM(A1:A2)'],
            'ip_address' => '192.168.10.5',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.audit_trail.export_csv', [
            'ip' => '192.168.10.5',
        ]));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('content-type'));

        $csvContent = $response->streamedContent();
        $this->assertStringContainsString("'=CMD|", $csvContent);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'audit_trail.exported',
            'category' => 'system',
        ]);
    }

    public function test_pdf_export_streams_pdf_and_records_self_audit(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kota']);
        $admin->syncPrimaryRole();

        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'system_settings.updated',
            'metadata' => ['updated_keys' => ['app_name']],
            'ip_address' => '127.0.0.1',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.audit_trail.export_pdf'));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'audit_trail.exported',
        ]);
    }

    public function test_auth_events_are_logged_without_leaking_passwords(): void
    {
        $user = User::factory()->create([
            'email' => 'auth-audit@example.test',
            'password' => Hash::make('SecretPass123!'),
            'role' => 'peserta',
        ]);
        $user->syncPrimaryRole();

        // Failed login
        $this->post(route('login'), [
            'email' => 'auth-audit@example.test',
            'password' => 'WrongPassword999!',
        ]);

        $failedLog = AuditLog::where('action', 'auth.login_failed')->latest('id')->first();
        $this->assertNotNull($failedLog);
        $this->assertSame('auth', $failedLog->category);
        $this->assertSame(AuditEventCatalog::SEVERITY_WARNING, $failedLog->severity);
        $this->assertStringNotContainsString('WrongPassword999!', json_encode($failedLog->metadata));

        // Successful login
        $this->post(route('login'), [
            'email' => 'auth-audit@example.test',
            'password' => 'SecretPass123!',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action' => 'auth.login',
            'category' => 'auth',
        ]);

        // Password change
        $this->actingAs($user)->put(route('password.update'), [
            'current_password' => 'SecretPass123!',
            'password' => 'NewSecretPass456!',
            'password_confirmation' => 'NewSecretPass456!',
        ]);

        $pwdLog = AuditLog::where('action', 'auth.password_changed')->where('user_id', $user->id)->latest('id')->first();
        $this->assertNotNull($pwdLog);
        $this->assertSame(AuditEventCatalog::SEVERITY_WARNING, $pwdLog->severity);
        $this->assertStringNotContainsString('NewSecretPass456!', json_encode($pwdLog->metadata));

        // Logout
        $this->actingAs($user)->post(route('logout'));

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action' => 'auth.logout',
            'category' => 'auth',
        ]);
    }

    public function test_admin_user_and_instansi_crud_record_structured_diffs_and_deleted_targets(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kota']);
        $admin->syncPrimaryRole();

        // Create Instansi
        $this->actingAs($admin)->post(route('admin.instansi.store'), [
            'nama_dinas' => 'Dinas Audit Test',
            'kode_unit_kerja' => 'AUDIT-OPD-01',
            'alamat' => 'Jl. Audit No. 1',
            'latitude' => -3.3186,
            'longitude' => 114.5944,
            'radius_absen' => 50,
            'email_admin' => 'admin-audit-opd@example.test',
            'password_admin' => 'PasswordAman123!',
        ])->assertRedirect(route('admin.instansi.index'));

        $instansi = Instansi::where('kode_unit_kerja', 'AUDIT-OPD-01')->firstOrFail();

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'instansi.created',
            'category' => 'instansi',
            'auditable_type' => Instansi::class,
            'auditable_id' => $instansi->id,
        ]);

        // Create & Update User with Role Change
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Target User Audit',
            'email' => 'target-user-audit@example.test',
            'password' => 'PasswordAman123!',
            'role' => 'peserta',
            'asal_instansi' => 'Universitas Audit',
        ])->assertRedirect(route('admin.users.index'));

        $targetUser = User::where('email', 'target-user-audit@example.test')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.users.update', $targetUser->id), [
            'name' => 'Target User Updated',
            'email' => 'target-user-audit@example.test',
            'role' => 'pembimbing_lapangan',
            'instansi_id' => $instansi->id,
        ])->assertRedirect(route('admin.users.index'));

        $roleLog = AuditLog::where('action', 'user.role_changed')
            ->where('auditable_id', $targetUser->id)
            ->latest('id')
            ->first();

        $this->assertNotNull($roleLog);
        $this->assertSame(AuditEventCatalog::SEVERITY_WARNING, $roleLog->severity);
        $this->assertSame('peserta', $roleLog->metadata['changes']['role']['old'] ?? null);
        $this->assertSame('pembimbing_lapangan', $roleLog->metadata['changes']['role']['new'] ?? null);

        // Delete User preserves auditable_type & auditable_id
        $deletedId = $targetUser->id;
        $this->actingAs($admin)->delete(route('admin.users.destroy', $deletedId));

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.deleted',
            'auditable_type' => User::class,
            'auditable_id' => $deletedId,
            'severity' => AuditEventCatalog::SEVERITY_WARNING,
        ]);
    }

    public function test_lowongan_and_instansi_settings_record_audit_logs_with_diffs(): void
    {
        $instansi = Instansi::create([
            'nama_dinas' => 'Dinas Lowongan Audit',
            'kode_unit_kerja' => 'LOKER-AUD-01',
            'alamat' => 'Jl. Loker',
            'radius_absen' => 75,
        ]);

        $adminInstansi = User::factory()->create([
            'role' => 'admin_instansi',
            'instansi_id' => $instansi->id,
        ]);
        $adminInstansi->syncPrimaryRole();

        // Update instansi settings
        $this->actingAs($adminInstansi)->put(route('dinas.settings.update'), [
            'radius_absen' => 150,
            'qr_absensi_enabled' => true,
        ]);

        $settingLog = AuditLog::where('action', 'instansi.settings_updated')
            ->where('auditable_id', $instansi->id)
            ->latest('id')
            ->first();

        $this->assertNotNull($settingLog);
        $this->assertSame(75, $settingLog->metadata['changes']['radius_absen']['old'] ?? null);
        $this->assertSame(150, $settingLog->metadata['changes']['radius_absen']['new'] ?? null);

        // Create & Delete Lowongan
        $this->actingAs($adminInstansi)->post(route('dinas.lowongan.store'), [
            'judul_posisi' => 'Analis Keamanan',
            'deskripsi' => 'Deskripsi posisi audit.',
            'kuota' => 3,
            'batas_daftar' => now()->addMonth()->toDateString(),
        ])->assertRedirect(route('dinas.lowongan.index'));

        $position = InternshipPosition::where('judul_posisi', 'Analis Keamanan')->firstOrFail();

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'lowongan.created',
            'category' => 'lowongan',
            'auditable_type' => InternshipPosition::class,
            'auditable_id' => $position->id,
        ]);

        $posId = $position->id;
        $this->actingAs($adminInstansi)->delete(route('dinas.lowongan.destroy', $posId));

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'lowongan.deleted',
            'auditable_type' => InternshipPosition::class,
            'auditable_id' => $posId,
        ]);
    }

    public function test_audit_log_records_are_immutable_and_append_only(): void
    {
        $log = AuditLog::create([
            'action' => 'system_settings.updated',
            'metadata' => ['updated_keys' => ['app_name']],
        ]);

        $this->expectException(LogicException::class);
        $log->update(['summary' => 'Tampered summary']);
    }

    public function test_audit_log_cannot_be_deleted_individually_and_prunable_preserves_critical(): void
    {
        $oldInfo = AuditLog::create([
            'action' => 'auth.login',
            'severity' => AuditEventCatalog::SEVERITY_INFO,
        ]);
        $oldCritical = AuditLog::create([
            'action' => 'certificate.revoked',
            'severity' => AuditEventCatalog::SEVERITY_CRITICAL,
        ]);

        // Backdate via query builder to simulate aged rows
        DB::table('audit_logs')
            ->whereIn('id', [$oldInfo->id, $oldCritical->id])
            ->update(['created_at' => now()->subDays(400)]);

        $prunableIds = (new AuditLog)->prunable()->pluck('id')->all();
        $this->assertContains($oldInfo->id, $prunableIds);
        $this->assertNotContains($oldCritical->id, $prunableIds);

        $this->expectException(LogicException::class);
        $oldInfo->delete();
    }
}
