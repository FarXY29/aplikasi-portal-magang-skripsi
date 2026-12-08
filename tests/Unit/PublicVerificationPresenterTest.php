<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Application;
use App\Models\Certificate;
use App\Models\Instansi;
use App\Models\InternshipPosition;
use App\Models\User;
use App\Services\PublicVerificationPresenter;
use Tests\TestCase;

class PublicVerificationPresenterTest extends TestCase
{
    private PublicVerificationPresenter $presenter;

    protected function setUp(): void
    {
        parent::setUp();
        $this->presenter = app(PublicVerificationPresenter::class);
    }

    public function test_build_scanner_config_switches_initial_tab_on_manual_error(): void
    {
        $cameraConfig = $this->presenter->buildScannerConfig(false);
        $manualConfig = $this->presenter->buildScannerConfig(true);

        $this->assertSame('camera', $cameraConfig['initialTab']);
        $this->assertSame('manual', $manualConfig['initialTab']);
        $this->assertStringEndsWith('/verify-id-card', $cameraConfig['verifyIdCardBaseUrl']);
        $this->assertStringEndsWith('/verify-certificate', $cameraConfig['verifyCertificateBaseUrl']);
    }

    public function test_present_certificate_verification_resolves_all_states(): void
    {
        $invalid = $this->presenter->presentCertificateVerification(null, 'MISSING-TOKEN');
        $this->assertSame('invalid', $invalid['state']);
        $this->assertSame('MISSING-TOKEN', $invalid['searched_token']);

        $user = new User([
            'name' => 'Aulia Rahman',
            'asal_instansi' => 'ULM',
            'nik' => '6371012304950001',
        ]);
        $instansi = new Instansi(['nama_dinas' => 'Diskominfotik']);
        $position = new InternshipPosition(['judul_posisi' => 'Analis Data']);
        $position->setRelation('instansi', $instansi);

        // Valid finished certificate
        $validApp = new Application([
            'status' => 'selesai',
            'nomor_sertifikat' => '001/MAGANG/2026',
            'token_verifikasi' => 'TOKEN-VALID-123456789012345678901234',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-03-01',
            'nilai_rata_rata' => 92.5,
        ]);
        $validApp->setRelation('user', $user);
        $validApp->setRelation('position', $position);
        $validApp->setRelation('certificate', new Certificate([
            'status' => 'active',
            'signer_name' => 'Kepala Dinas',
            'signature_mock' => str_repeat('a', 40),
        ]));

        $valid = $this->presenter->presentCertificateVerification($validApp, 'TOKEN-VALID');
        $this->assertSame('valid', $valid['state']);
        $this->assertTrue($valid['has_score']);
        $this->assertSame('92.5', $valid['avg_nilai_formatted']);
        $this->assertSame('Kepala Dinas', $valid['signer_name']);
        $this->assertSame(32, strlen($valid['signature_hash_short']));

        // Revoked certificate
        $revokedApp = clone $validApp;
        $revokedApp->setRelation('certificate', new Certificate([
            'status' => 'revoked',
            'revoked_reason' => 'Pelanggaran tata tertib',
        ]));

        $revoked = $this->presenter->presentCertificateVerification($revokedApp, 'TOKEN-REVOKED');
        $this->assertSame('revoked', $revoked['state']);
        $this->assertSame('Pelanggaran tata tertib', $revoked['revoked_reason']);

        // Active intern (not yet finished)
        $activeApp = new Application([
            'status' => 'diterima',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-06-01',
        ]);
        $activeApp->setRelation('user', $user);
        $activeApp->setRelation('position', $position);

        $active = $this->presenter->presentCertificateVerification($activeApp, 'TOKEN-ACTIVE');
        $this->assertSame('active', $active['state']);
    }

    public function test_present_id_card_verification_is_null_safe_when_relations_are_missing(): void
    {
        $invalid = $this->presenter->presentIdCardVerification(null, 'BAD-ID', 'invalid');
        $this->assertSame('invalid', $invalid['state']);

        $app = new Application([
            'status' => 'diterima',
            'tanggal_mulai' => '2026-02-01',
            'tanggal_selesai' => '2026-05-01',
            'token_verifikasi' => 'IDC-NULL-SAFE',
        ]);
        $app->setRelation('user', new User(['name' => 'Peserta Uji']));
        $app->setRelation('position', null);
        $app->setRelation('pembimbing_lapangan', null);

        $active = $this->presenter->presentIdCardVerification($app, 'IDC-NULL-SAFE', 'active');

        $this->assertSame('active', $active['state']);
        $this->assertSame('Peserta Uji', $active['participant_name']);
        $this->assertSame('Instansi Pemerintah', $active['instansi_nama']);
        $this->assertNull($active['instansi_alamat']);
        $this->assertSame('-', $active['kode_unit_kerja']);
        $this->assertSame('Ditetapkan Dinas', $active['pembimbing_nama']);
        $this->assertNull($active['pembimbing_nip']);
    }
}
