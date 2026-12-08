<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Application;
use App\Models\Instansi;
use App\Models\InternshipPosition;
use App\Models\User;
use App\Services\PublicTrackingPresenter;
use Illuminate\Support\Collection;
use Tests\TestCase;

class PublicTrackingPresenterTest extends TestCase
{
    private PublicTrackingPresenter $presenter;

    protected function setUp(): void
    {
        parent::setUp();
        $this->presenter = app(PublicTrackingPresenter::class);
    }

    public function test_mask_name_preserves_short_words_and_masks_longer_words(): void
    {
        $this->assertSame('B*** S******', $this->presenter->maskName('Budi Santoso'));
        $this->assertSame('Al K****', $this->presenter->maskName('Al Karim'));
        $this->assertSame('A**** S******', $this->presenter->maskName('Ahmad Syahril'));
    }

    public function test_format_application_masks_name_and_maps_status_metadata(): void
    {
        $user = new User([
            'name' => 'Citra Lestari',
            'asal_instansi' => 'ULM',
            'major' => 'Sistem Informasi',
        ]);
        $instansi = new Instansi(['nama_dinas' => 'Dinas Perhubungan']);
        $position = new InternshipPosition(['judul_posisi' => 'Traffic Analyst']);
        $position->setRelation('instansi', $instansi);

        $app = new Application([
            'nomor_registrasi' => 'REG-202612-00001',
            'status' => 'ditolak',
            'rejected_reason' => 'Kuota penuh',
            'tanggal_mulai' => '2026-01-10',
            'tanggal_selesai' => '2026-03-10',
        ]);
        $app->id = 15;
        $app->setRelation('user', $user);
        $app->setRelation('position', $position);
        $app->setRelation('timelines', new Collection);

        $formatted = $this->presenter->formatApplication($app);

        $this->assertSame('REG-202612-00001', $formatted['nomor_registrasi']);
        $this->assertSame('C**** L******', $formatted['nama_pemohon']);
        $this->assertSame('Dinas Perhubungan', $formatted['instansi']);
        $this->assertSame('Traffic Analyst', $formatted['posisi']);
        $this->assertSame('Tidak Diterima', $formatted['status_label']);
        $this->assertSame(3, $formatted['status_step']);
        $this->assertSame('Alasan: "Kuota penuh"', $formatted['status_desc']);
    }

    public function test_build_page_config_and_info_cards(): void
    {
        $config = $this->presenter->buildPageConfig('REG-202612-00001', true, [['id' => 1]]);
        $cards = $this->presenter->infoCards();

        $this->assertSame('REG-202612-00001', $config['keyword']);
        $this->assertTrue($config['searched']);
        $this->assertCount(1, $config['results']);
        $this->assertStringEndsWith('/lacak-permohonan/cari', $config['searchUrl']);
        $this->assertCount(3, $cards);
    }
}
