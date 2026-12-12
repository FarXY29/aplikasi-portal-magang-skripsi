<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Instansi;
use App\Models\InternshipPosition;
use App\Models\MajorCategory;
use App\Services\PublicWelcomePresenter;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Tests\TestCase;

class PublicWelcomePresenterTest extends TestCase
{
    private PublicWelcomePresenter $presenter;

    protected function setUp(): void
    {
        parent::setUp();
        $this->presenter = app(PublicWelcomePresenter::class);
    }

    public function test_normalize_filters_handles_defaults_and_non_scalar_query_values(): void
    {
        $request = Request::create('/', 'GET', [
            'search' => ['bad-array'],
            'jurusan' => '  Informatika  ',
            'sort' => '',
        ]);

        $filters = $this->presenter->normalizeFilters($request, true, 'my_major');

        $this->assertSame('', $filters['search']);
        $this->assertSame('Informatika', $filters['jurusan']);
        $this->assertSame('latest', $filters['sort']);
        $this->assertSame('my_major', $filters['filter_jurusan']);
        $this->assertSame('my_major', $filters['default_filter_jurusan']);
        $this->assertTrue($filters['has_active_filters']);
    }

    public function test_normalize_filters_marks_explicit_all_scope_as_active_for_user_with_major(): void
    {
        $request = Request::create('/', 'GET', [
            'filter_jurusan' => 'all',
        ]);

        $filtersWithMajor = $this->presenter->normalizeFilters($request, true, 'all');
        $filtersWithoutMajor = $this->presenter->normalizeFilters($request, false, 'all');

        $this->assertTrue($filtersWithMajor['has_active_filters']);
        $this->assertSame('my_major', $filtersWithMajor['default_filter_jurusan']);

        $this->assertFalse($filtersWithoutMajor['has_active_filters']);
        $this->assertSame('all', $filtersWithoutMajor['default_filter_jurusan']);
    }

    public function test_build_active_filter_chips_generates_expected_descriptors(): void
    {
        $instansi = new Instansi(['nama_dinas' => 'Dinas Komunikasi, Informatika dan Statistik']);
        $instansi->id = 7;

        $category = new MajorCategory(['name' => 'Teknologi Informasi', 'code' => 'TIK']);
        $category->id = 3;

        $request = Request::create('/', 'GET', [
            'search' => 'Developer',
            'posisi' => 'Backend',
            'instansi_id' => '7',
            'major_category_id' => '3',
            'jurusan' => 'Informatika',
            'sort' => 'deadline_asc',
            'filter_jurusan' => 'all',
        ]);

        $filters = $this->presenter->normalizeFilters($request, true, 'all');
        $chips = $this->presenter->buildActiveFilterChips(
            $request,
            $filters,
            new Collection([$instansi]),
            new Collection([$category]),
            true
        );

        $keys = array_column($chips, 'key');
        $this->assertSame(
            ['search', 'posisi', 'instansi_id', 'major_category_id', 'jurusan', 'sort', 'filter_jurusan'],
            $keys
        );
        $this->assertSame('Urut: Batas Waktu', $chips[5]['value']);
        $this->assertSame('Mode: Semua Lowongan', $chips[6]['value']);
    }

    public function test_present_vacancies_builds_card_models_and_sanitized_jobs_map(): void
    {
        $instansi = new Instansi([
            'nama_dinas' => 'Dinas Komunikasi dan Informatika',
            'alamat' => 'Jl. RE Martadinata No. 1',
        ]);
        $instansi->id = 10;

        $category = new MajorCategory([
            'name' => 'Teknologi Informasi',
            'code' => 'TIK',
        ]);
        $category->id = 2;

        $position = new InternshipPosition([
            'judul_posisi' => 'Junior Web Developer',
            'status' => 'buka',
            'kuota' => 2,
            'required_major' => 'SMK RPL / S1 Informatika',
            'deskripsi' => '<p>Membangun aplikasi <strong>internal</strong></p><script>alert(1)</script>',
            'batas_daftar' => now()->addDays(3)->format('Y-m-d'),
        ]);
        $position->persyaratan = '<ul><li>Laptop pribadi</li></ul><script>evil()</script>';
        $position->id = 42;
        $position->setRelation('instansi', $instansi);
        $position->setRelation('requiredMajorCategory', $category);

        $paginator = new LengthAwarePaginator([$position], 1, 9, 1);

        $result = $this->presenter->presentVacancies($paginator, null, false);

        $this->assertCount(1, $result['cards']);
        $this->assertArrayHasKey('42', $result['jobsMap']);

        $card = $result['cards'][0];
        $this->assertSame(42, $card['id']);
        $this->assertSame(1, $card['item_number']);
        $this->assertTrue($card['is_closing_soon']);
        $this->assertTrue($card['is_low_quota']);
        $this->assertTrue($card['is_sma_smk']);
        $this->assertSame('Teknologi Informasi', $card['category_name']);
        $this->assertTrue($card['show_required_major_tag']);

        $modalJob = $result['jobsMap']['42'];
        $this->assertSame('KO', $modalJob['initials']);
        $this->assertStringNotContainsString('<script>', $modalJob['deskripsi']);
        $this->assertStringNotContainsString('<script>', $modalJob['persyaratan']);
        $this->assertStringContainsString('Membangun aplikasi', $modalJob['deskripsi']);
    }

    public function test_present_position_detail_builds_action_state_and_sanitizes_rich_text(): void
    {
        $instansi = new Instansi([
            'nama_dinas' => 'Dinas Kesehatan Kota Banjarmasin',
            'alamat' => 'Jl. Tirta Dharma No. 1',
            'jam_mulai_masuk' => '08:00:00',
            'jam_mulai_pulang' => '16:30:00',
            'latitude' => -3.3194,
            'longitude' => 114.5908,
            'radius_absen' => 150,
        ]);

        $position = new InternshipPosition([
            'judul_posisi' => 'Asisten Farmasi',
            'status' => 'buka',
            'kuota' => 2,
            'required_major' => 'Farmasi',
            'deskripsi' => '<p>Membantu pengelolaan obat</p><script>alert(1)</script>',
            'batas_daftar' => '2026-12-31',
        ]);
        $position->id = 99;
        $position->persyaratan = "Disiplin\nTeliti";
        $position->setRelation('instansi', $instansi);

        $detail = $this->presenter->presentPositionDetail($position, null);

        $this->assertSame('guest_apply', $detail['action_state']);
        $this->assertSame('KE', $detail['initials']);
        $this->assertTrue($detail['is_open']);
        $this->assertTrue($detail['is_low_quota']);
        $this->assertStringNotContainsString('<script>', $detail['deskripsi_html']);
        $this->assertStringContainsString('Membantu pengelolaan obat', $detail['deskripsi_html']);
        $this->assertStringContainsString('<br />', (string) $detail['persyaratan_html']);
        $this->assertSame('08:00 s/d 16:30 WITA', $detail['instansi']['jam_kerja']);
        $this->assertTrue($detail['instansi']['has_coordinates']);
    }

    public function test_build_quick_filter_pills_uses_live_counts_and_skips_empty_categories(): void
    {
        $catEmpty = new MajorCategory(['name' => 'Hukum', 'code' => 'HKM']);
        $catEmpty->id = 1;
        $catEmpty->open_positions_count = 0;

        $catSmall = new MajorCategory(['name' => 'Ekonomi & Bisnis', 'code' => 'EKBIS']);
        $catSmall->id = 2;
        $catSmall->open_positions_count = 3;

        $catLarge = new MajorCategory(['name' => 'Teknologi Informasi', 'code' => 'TIK']);
        $catLarge->id = 3;
        $catLarge->open_positions_count = 8;

        $pills = $this->presenter->buildQuickFilterPills(
            new Collection([$catEmpty, $catSmall, $catLarge]),
            11,
            2,
            0
        );

        $this->assertCount(4, $pills);
        $this->assertSame('reset', $pills[0]['type']);
        $this->assertSame('Semua Posisi', $pills[0]['label']);
        $this->assertSame(11, $pills[0]['count']);

        $this->assertSame('category', $pills[1]['type']);
        $this->assertSame('3', $pills[1]['value']);
        $this->assertSame(8, $pills[1]['count']);

        $this->assertSame('category', $pills[2]['type']);
        $this->assertSame('2', $pills[2]['value']);
        $this->assertSame(3, $pills[2]['count']);

        $this->assertSame('jurusan', $pills[3]['type']);
        $this->assertSame('SMK', $pills[3]['value']);
        $this->assertSame(2, $pills[3]['count']);
    }
}
