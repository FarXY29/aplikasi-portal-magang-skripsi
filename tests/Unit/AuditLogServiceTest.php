<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\AuditLogService;
use App\Support\AuditEventCatalog;
use Tests\TestCase;

class AuditLogServiceTest extends TestCase
{
    public function test_sensitive_metadata_keys_are_redacted_recursively(): void
    {
        $service = new AuditLogService;

        $sanitized = $service->sanitizeMetadata([
            'email' => 'admin@example.test',
            'password' => 'super-secret-123',
            'password_changed' => true,
            'nested' => [
                'kiosk_token' => 'tok_abc',
                'api_key' => 'key_xyz',
                'safe_field' => 'ok',
            ],
        ]);

        $this->assertSame('admin@example.test', $sanitized['email']);
        $this->assertSame('[REDACTED]', $sanitized['password']);
        $this->assertTrue($sanitized['password_changed']);
        $this->assertSame('[REDACTED]', $sanitized['nested']['kiosk_token']);
        $this->assertSame('[REDACTED]', $sanitized['nested']['api_key']);
        $this->assertSame('ok', $sanitized['nested']['safe_field']);
    }

    public function test_diff_calculates_only_changed_fields_and_ignores_timestamps(): void
    {
        $service = new AuditLogService;

        $diff = $service->diff(
            [
                'name' => 'Budi',
                'role' => 'peserta',
                'radius_absen' => 50,
                'updated_at' => '2026-01-01 00:00:00',
            ],
            [
                'name' => 'Budi',
                'role' => 'admin_instansi',
                'radius_absen' => '100',
                'updated_at' => '2026-01-02 00:00:00',
            ]
        );

        $this->assertArrayNotHasKey('name', $diff);
        $this->assertArrayNotHasKey('updated_at', $diff);
        $this->assertSame(['old' => 'peserta', 'new' => 'admin_instansi'], $diff['role']);
        $this->assertSame(['old' => 50, 'new' => '100'], $diff['radius_absen']);
    }

    public function test_catalog_resolves_known_and_unknown_actions_and_parses_user_agent(): void
    {
        $known = AuditEventCatalog::resolve('attendance.fraud.blocked');
        $this->assertSame('attendance', $known['category']);
        $this->assertSame(AuditEventCatalog::SEVERITY_CRITICAL, $known['severity']);

        $fallback = AuditEventCatalog::resolve('custom.widget_deleted');
        $this->assertSame('system', $fallback['category']);
        $this->assertSame(AuditEventCatalog::SEVERITY_WARNING, $fallback['severity']);

        $ua = AuditEventCatalog::parseUserAgent(
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36'
        );
        $this->assertSame('Google Chrome', $ua['browser']);
        $this->assertSame('Windows 10/11', $ua['os']);
        $this->assertSame('Desktop', $ua['device']);
    }
}
