<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\InternshipPosition;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PublicWelcomePresenter
{
    /**
     * Build presentation data required for the lean AJAX grid fragment (`partial=grid`).
     *
     * @param  Collection<int, mixed>  $instansis
     * @param  Collection<int, mixed>  $majorCategories
     * @return array<string, mixed>
     */
    public function buildGridViewData(
        Request $request,
        LengthAwarePaginator $lowongans,
        Collection $instansis,
        Collection $majorCategories,
        ?User $user,
        bool $isPeserta,
        bool $userHasMajor,
        string $filterJurusanScope,
    ): array {
        $filters = $this->normalizeFilters($request, $userHasMajor, $filterJurusanScope);
        $vacancies = $this->presentVacancies($lowongans, $user, $isPeserta);

        return [
            'welcomeFilters' => $filters,
            'activeFilterChips' => $this->buildActiveFilterChips(
                $request,
                $filters,
                $instansis,
                $majorCategories,
                $userHasMajor
            ),
            'vacancyCards' => $vacancies['cards'],
            'jobsMap' => $vacancies['jobsMap'],
            'gridConfig' => $this->buildGridConfig($filters),
        ];
    }

    /**
     * Build full presentation data for the complete public welcome landing page.
     *
     * @param  Collection<int, mixed>  $instansis
     * @param  Collection<int, mixed>  $majorCategories
     * @return array<string, mixed>
     */
    public function buildPageViewData(
        Request $request,
        LengthAwarePaginator $lowongans,
        Collection $instansis,
        Collection $majorCategories,
        ?User $user,
        bool $isPeserta,
        bool $userHasMajor,
        string $filterJurusanScope,
        int $totalInstansi,
        int $totalLowongan,
        int $totalAlumni,
        int $totalSertifikat,
        int $openSmkCount = 0,
        int $openHigherEdCount = 0,
    ): array {
        return array_merge(
            $this->buildGridViewData(
                $request,
                $lowongans,
                $instansis,
                $majorCategories,
                $user,
                $isPeserta,
                $userHasMajor,
                $filterJurusanScope
            ),
            [
                'statsCards' => $this->buildStatsCards(
                    $totalInstansi,
                    $totalLowongan,
                    $totalAlumni,
                    $totalSertifikat
                ),
                'trendingTags' => $this->trendingTags(),
                'quickFilterPills' => $this->buildQuickFilterPills(
                    $majorCategories,
                    $totalLowongan,
                    $openSmkCount,
                    $openHigherEdCount
                ),
                'sortOptions' => $this->sortOptions(),
                'alurSteps' => $this->alurSteps(),
                'faqItems' => $this->faqItems(),
            ]
        );
    }

    /**
     * Normalize scalar query parameters into a canonical filter state array.
     *
     * @return array{
     *     search: string,
     *     posisi: string,
     *     instansi_id: string,
     *     major_category_id: string,
     *     jurusan: string,
     *     sort: string,
     *     filter_jurusan: string,
     *     raw_filter_jurusan: string,
     *     default_filter_jurusan: string,
     *     has_active_filters: bool
     * }
     */
    public function normalizeFilters(Request $request, bool $userHasMajor, string $filterJurusanScope): array
    {
        $search = trim($this->scalarQuery($request, 'search'));
        $posisi = trim($this->scalarQuery($request, 'posisi'));
        $instansiId = $this->scalarQuery($request, 'instansi_id');
        $majorCategoryId = $this->scalarQuery($request, 'major_category_id');
        $jurusan = trim($this->scalarQuery($request, 'jurusan'));
        $sort = $this->scalarQuery($request, 'sort');
        $sort = $sort !== '' ? $sort : 'latest';
        $rawFilterJurusan = $this->scalarQuery($request, 'filter_jurusan');
        $effectiveFilterJurusan = $rawFilterJurusan !== '' ? $rawFilterJurusan : $filterJurusanScope;
        $defaultFilterJurusan = $userHasMajor ? 'my_major' : 'all';

        $hasActiveFilters = $posisi !== ''
            || $instansiId !== ''
            || $jurusan !== ''
            || $majorCategoryId !== ''
            || $search !== ''
            || ($sort !== '' && $sort !== 'latest')
            || ($rawFilterJurusan === 'all' && $userHasMajor);

        return [
            'search' => $search,
            'posisi' => $posisi,
            'instansi_id' => $instansiId,
            'major_category_id' => $majorCategoryId,
            'jurusan' => $jurusan,
            'sort' => $sort,
            'filter_jurusan' => $effectiveFilterJurusan,
            'raw_filter_jurusan' => $rawFilterJurusan,
            'default_filter_jurusan' => $defaultFilterJurusan,
            'has_active_filters' => $hasActiveFilters,
        ];
    }

    /**
     * Build active filter chip descriptors for rendering and progressive-enhancement fallback URLs.
     *
     * @param  array<string, mixed>  $filters
     * @param  Collection<int, mixed>  $instansis
     * @param  Collection<int, mixed>  $majorCategories
     * @return array<int, array{
     *     key: string,
     *     href: string,
     *     icon: string|null,
     *     prefix: string|null,
     *     value: string,
     *     italic: bool,
     *     hover_class: string
     * }>
     */
    public function buildActiveFilterChips(
        Request $request,
        array $filters,
        Collection $instansis,
        Collection $majorCategories,
        bool $userHasMajor,
    ): array {
        $chips = [];

        if ($filters['search'] !== '') {
            $chips[] = [
                'key' => 'search',
                'href' => route('home', $request->except('search')).'#lowongan',
                'icon' => null,
                'prefix' => 'Kata Kunci:',
                'value' => '"'.$filters['search'].'"',
                'italic' => true,
                'hover_class' => 'hover:border-rose-400 hover:text-rose-600',
            ];
        }

        if ($filters['posisi'] !== '') {
            $chips[] = [
                'key' => 'posisi',
                'href' => route('home', $request->except('posisi')).'#lowongan',
                'icon' => 'fa-briefcase',
                'prefix' => null,
                'value' => 'Posisi: "'.$filters['posisi'].'"',
                'italic' => false,
                'hover_class' => 'hover:border-rose-400 hover:text-rose-600',
            ];
        }

        if ($filters['instansi_id'] !== '') {
            $activeInstansi = $instansis->firstWhere('id', $filters['instansi_id']);
            if ($activeInstansi) {
                $chips[] = [
                    'key' => 'instansi_id',
                    'href' => route('home', $request->except('instansi_id')).'#lowongan',
                    'icon' => 'fa-building',
                    'prefix' => null,
                    'value' => Str::limit((string) $activeInstansi->nama_dinas, 24),
                    'italic' => false,
                    'hover_class' => 'hover:border-rose-400 hover:text-rose-600',
                ];
            }
        }

        if ($filters['major_category_id'] !== '') {
            $activeCategory = $majorCategories->firstWhere('id', $filters['major_category_id']);
            if ($activeCategory) {
                $chips[] = [
                    'key' => 'major_category_id',
                    'href' => route('home', $request->except('major_category_id')).'#lowongan',
                    'icon' => 'fa-layer-group',
                    'prefix' => null,
                    'value' => (string) $activeCategory->name,
                    'italic' => false,
                    'hover_class' => 'hover:border-rose-400 hover:text-rose-600',
                ];
            }
        }

        if ($filters['jurusan'] !== '') {
            $chips[] = [
                'key' => 'jurusan',
                'href' => route('home', $request->except('jurusan')).'#lowongan',
                'icon' => 'fa-graduation-cap',
                'prefix' => null,
                'value' => 'Jurusan: "'.$filters['jurusan'].'"',
                'italic' => false,
                'hover_class' => 'hover:border-rose-400 hover:text-rose-600',
            ];
        }

        if ($filters['sort'] !== '' && $filters['sort'] !== 'latest') {
            $sortLabel = $filters['sort'] === 'deadline_asc' ? 'Batas Waktu' : 'Kuota';
            $chips[] = [
                'key' => 'sort',
                'href' => route('home', $request->except('sort')).'#lowongan',
                'icon' => 'fa-arrow-down-short-wide',
                'prefix' => null,
                'value' => 'Urut: '.$sortLabel,
                'italic' => false,
                'hover_class' => 'hover:border-rose-400 hover:text-rose-600',
            ];
        }

        if ($filters['raw_filter_jurusan'] === 'all' && $userHasMajor) {
            $chips[] = [
                'key' => 'filter_jurusan',
                'href' => route('home', $request->except('filter_jurusan')).'#lowongan',
                'icon' => 'fa-globe',
                'prefix' => null,
                'value' => 'Mode: Semua Lowongan',
                'italic' => false,
                'hover_class' => 'hover:border-teal-400 hover:text-teal-600',
            ];
        }

        return $chips;
    }

    /**
     * Transform paginated vacancies into view-ready card models and a single JSON modal lookup map.
     *
     * @return array{cards: array<int, array<string, mixed>>, jobsMap: array<string, array<string, mixed>>}
     */
    public function presentVacancies(LengthAwarePaginator $lowongans, ?User $user, bool $isPeserta): array
    {
        $cards = [];
        $jobsMap = [];
        $firstItem = $lowongans->firstItem() ?? 1;
        $isAuthenticated = $user !== null;

        /** @var InternshipPosition $loker */
        foreach ($lowongans->items() as $index => $loker) {
            if ($loker->kuota <= 0) {
                continue;
            }

            $isClosingSoon = $this->isClosingSoon($loker->batas_daftar);
            $instansiNama = $loker->instansi?->nama_dinas ?? 'Instansi Pemerintah';
            $initials = $this->extractInstansiInitials($loker->instansi?->nama_dinas ?? '');
            $isMatch = $isPeserta && $user !== null ? $loker->matchesUser($user) : false;
            $categoryName = $loker->requiredMajorCategory?->name ?? '';
            $requiredMajor = (string) ($loker->required_major ?? '');
            $reqLabel = $loker->requiredMajorCategory?->name ?? ($loker->required_major ?: 'Semua Jurusan');
            $applyUrl = route('peserta.daftar.form', $loker->id);
            $showUrl = route('lowongan.show', $loker->id);

            $modalPayload = [
                'id' => $loker->id,
                'judul_posisi' => $loker->judul_posisi,
                'status' => $loker->status,
                'kuota' => $loker->kuota,
                'isClosingSoon' => $isClosingSoon,
                'initials' => $initials,
                'instansi_nama' => $instansiNama,
                'instansi_alamat' => $loker->instansi?->alamat ?? '',
                'category_name' => $categoryName,
                'required_major' => $requiredMajor,
                'deskripsi' => HtmlSanitizer::clean($loker->deskripsi ?? ''),
                'persyaratan' => HtmlSanitizer::clean($loker->persyaratan ?? ''),
                'batas_daftar_label' => ! empty($loker->batas_daftar)
                    ? Carbon::parse($loker->batas_daftar)->translatedFormat('d F Y')
                    : 'Ditentukan Admin',
                'apply_url' => $applyUrl,
                'show_url' => $showUrl,
                'is_authenticated' => $isAuthenticated,
                'is_peserta' => $isPeserta,
                'is_match' => $isMatch,
                'req_label' => $reqLabel,
            ];

            $jobsMap[(string) $loker->id] = $modalPayload;

            $cards[] = [
                'id' => $loker->id,
                'item_number' => $firstItem + $index,
                'reveal_delay' => ($index % 3) * 120,
                'judul_posisi' => $loker->judul_posisi,
                'status' => $loker->status,
                'kuota' => $loker->kuota,
                'is_closing_soon' => $isClosingSoon,
                'is_low_quota' => $loker->kuota < 3,
                'instansi_nama' => $instansiNama,
                'category_name' => $categoryName,
                'required_major' => $requiredMajor,
                'show_required_major_tag' => $requiredMajor !== '' && ($categoryName === '' || $requiredMajor !== $categoryName),
                'is_sma_smk' => (bool) preg_match('/SMA|SMK/i', $requiredMajor),
                'excerpt' => html_entity_decode(strip_tags((string) $loker->deskripsi), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                'apply_url' => $applyUrl,
                'is_authenticated' => $isAuthenticated,
                'is_peserta' => $isPeserta,
                'is_match' => $isMatch,
                'req_label' => $reqLabel,
                'req_label_short' => Str::limit($reqLabel, 26),
            ];
        }

        return [
            'cards' => $cards,
            'jobsMap' => $jobsMap,
        ];
    }

    /**
     * Build client-side Alpine grid configuration payload.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function buildGridConfig(array $filters): array
    {
        return [
            'homeUrl' => route('home'),
            'defaultFilterJurusan' => $filters['default_filter_jurusan'],
            'initialFilters' => [
                'search' => $filters['search'],
                'instansi_id' => $filters['instansi_id'],
                'major_category_id' => $filters['major_category_id'],
                'jurusan' => $filters['jurusan'],
                'posisi' => $filters['posisi'],
                'sort' => $filters['sort'],
                'filter_jurusan' => $filters['filter_jurusan'],
            ],
        ];
    }

    /**
     * Build portal summary strip stat cards.
     *
     * @return array<int, array{value: int, label: string, sublabel: string, icon: string, icon_box_class: string}>
     */
    public function buildStatsCards(
        int $totalInstansi,
        int $totalLowongan,
        int $totalAlumni,
        int $totalSertifikat,
    ): array {
        return [
            [
                'value' => $totalInstansi,
                'label' => 'Instansi Aktif',
                'sublabel' => 'Dinas & Kecamatan',
                'icon' => 'fa-building',
                'icon_box_class' => 'bg-teal-50 dark:bg-teal-950/50 text-teal-700 dark:text-teal-400',
            ],
            [
                'value' => $totalLowongan,
                'label' => 'Posisi Aktif',
                'sublabel' => 'Lowongan Terbuka',
                'icon' => 'fa-briefcase',
                'icon_box_class' => 'bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-400',
            ],
            [
                'value' => $totalAlumni,
                'label' => 'Alumni Magang',
                'sublabel' => 'Siswa & Mahasiswa',
                'icon' => 'fa-user-graduate',
                'icon_box_class' => 'bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-400',
            ],
            [
                'value' => $totalSertifikat,
                'label' => 'Sertifikat Terbit',
                'sublabel' => 'Terverifikasi QR',
                'icon' => 'fa-qrcode',
                'icon_box_class' => 'bg-indigo-50 dark:bg-indigo-950/50 text-indigo-700 dark:text-indigo-400',
            ],
        ];
    }

    /**
     * Trending search tags shown in the hero ribbon.
     *
     * @return array<int, array{query: string, label: string}>
     */
    public function trendingTags(): array
    {
        return [
            ['query' => 'Informatika', 'label' => 'Informatika'],
            ['query' => 'Akuntansi', 'label' => 'Akuntansi'],
            ['query' => 'Administrasi', 'label' => 'Administrasi'],
            ['query' => 'Desain', 'label' => 'Desain'],
            ['query' => 'SMK', 'label' => 'Khusus SMK'],
        ];
    }

    /**
     * Build dynamic quick filter pills backed by real open-position counts:
     * "Semua Posisi" reset pill + active MajorCategories (sorted by open count desc)
     * + optional degree shortcuts ("Khusus SMK", "Mahasiswa (S1/D3)") when open positions exist.
     *
     * @param  Collection<int, mixed>  $majorCategories
     * @return array<int, array{type: string, value: string, match: string|null, label: string, count: int}>
     */
    public function buildQuickFilterPills(
        Collection $majorCategories,
        int $totalOpenCount,
        int $openSmkCount = 0,
        int $openHigherEdCount = 0,
    ): array {
        $pills = [
            [
                'type' => 'reset',
                'value' => '',
                'match' => null,
                'label' => 'Semua Posisi',
                'count' => max(0, $totalOpenCount),
            ],
        ];

        $activeCategories = $majorCategories
            ->filter(fn ($cat) => (int) ($cat->open_positions_count ?? 0) > 0)
            ->sortByDesc(fn ($cat) => (int) ($cat->open_positions_count ?? 0))
            ->values();

        foreach ($activeCategories as $cat) {
            $pills[] = [
                'type' => 'category',
                'value' => (string) $cat->id,
                'match' => null,
                'label' => (string) $cat->name,
                'count' => (int) ($cat->open_positions_count ?? 0),
            ];
        }

        if ($openSmkCount > 0) {
            $pills[] = [
                'type' => 'jurusan',
                'value' => 'SMK',
                'match' => 'smk',
                'label' => 'Khusus SMK',
                'count' => $openSmkCount,
            ];
        }

        if ($openHigherEdCount > 0) {
            $pills[] = [
                'type' => 'jurusan',
                'value' => 'S1',
                'match' => 's1',
                'label' => 'Mahasiswa (S1/D3)',
                'count' => $openHigherEdCount,
            ];
        }

        return $pills;
    }

    /**
     * Quick filter pills shown beneath the filter dock.
     *
     * @return array<int, array{value: string, match: string|null, label: string}>
     */
    public function quickFilterPills(): array
    {
        return [
            ['value' => '', 'match' => null, 'label' => 'Semua Posisi'],
            ['value' => 'Informatika', 'match' => 'informatika', 'label' => 'Informatika & Komputer'],
            ['value' => 'Akuntansi', 'match' => 'akuntansi', 'label' => 'Akuntansi & Keuangan'],
            ['value' => 'Administrasi', 'match' => 'administrasi', 'label' => 'Administrasi & Perkantoran'],
            ['value' => 'Desain', 'match' => 'desain', 'label' => 'Desain & Multimedia'],
            ['value' => 'Hukum', 'match' => 'hukum', 'label' => 'Hukum & Legal'],
            ['value' => 'Kesehatan', 'match' => 'kesehatan', 'label' => 'Medis & Kesehatan'],
            ['value' => 'SMK', 'match' => 'smk', 'label' => 'Khusus SMK'],
            ['value' => 'S1', 'match' => 's1', 'label' => 'Mahasiswa (S1/D3)'],
        ];
    }

    /**
     * Sort select options shared by mobile compact bar, desktop dock, and mobile filter sheet.
     *
     * @return array<int, array{value: string, label: string, compact_label: string}>
     */
    public function sortOptions(): array
    {
        return [
            ['value' => 'latest', 'label' => 'Terbaru', 'compact_label' => 'Terbaru'],
            ['value' => 'deadline_asc', 'label' => 'Batas Terdekat', 'compact_label' => 'Batas Waktu'],
            ['value' => 'quota_desc', 'label' => 'Kuota Terbanyak', 'compact_label' => 'Kuota'],
        ];
    }

    /**
     * Four-step internship registration flow timeline items.
     *
     * @return array<int, array{
     *     number: int,
     *     title: string,
     *     badge: string,
     *     description: string,
     *     delay: int,
     *     highlighted: bool
     * }>
     */
    public function alurSteps(): array
    {
        return [
            [
                'number' => 1,
                'title' => 'Registrasi & Biodata',
                'badge' => 'Akun & Profil Siap',
                'description' => 'Daftarkan akun menggunakan email aktif dan NIK. Lengkapi asal instansi pendidikan, jurusan, serta unggah berkas persyaratan dasar.',
                'delay' => 0,
                'highlighted' => false,
            ],
            [
                'number' => 2,
                'title' => 'Pilih Instansi',
                'badge' => 'Formasi & Slot Terpilih',
                'description' => 'Eksplorasi posisi di dinas, badan, atau kecamatan Pemkot Banjarmasin yang sesuai kualifikasi jurusan dan tentukan rentang jadwal magang.',
                'delay' => 80,
                'highlighted' => false,
            ],
            [
                'number' => 3,
                'title' => 'Validasi & Konfirmasi',
                'badge' => 'Surat Penerimaan Resmi',
                'description' => 'Admin instansi memvalidasi berkas dan sisa kuota. Anda dapat memantau status seleksi kapan saja melalui halaman pelacakan mandiri.',
                'delay' => 160,
                'highlighted' => false,
            ],
            [
                'number' => 4,
                'title' => 'Presensi & E-Sertifikat',
                'badge' => 'Sertifikat QR Sah',
                'description' => 'Jalani masa magang dengan presensi digital GPS dan logbook harian hingga penerbitan sertifikat elektronik resmi bertanda QR terverifikasi.',
                'delay' => 240,
                'highlighted' => true,
            ],
        ];
    }

    /**
     * Frequently Asked Questions list for the landing page accordion.
     *
     * @return array<int, array{id: int, question: string, answer_html: string, delay: int}>
     */
    public function faqItems(): array
    {
        return [
            [
                'id' => 1,
                'question' => 'Siapa saja yang boleh mendaftar magang di Pemkot Banjarmasin?',
                'answer_html' => 'Siswa aktif SMA/SMK sederajat dan mahasiswa aktif program diploma (D3/D4) maupun sarjana (S1) dari lembaga pendidikan mana pun dipersilakan mendaftar, dengan ketentuan jurusan sesuai kualifikasi lowongan dinas terkait.',
                'delay' => 0,
            ],
            [
                'id' => 2,
                'question' => 'Bagaimana jika kuota lowongan yang saya inginkan sudah penuh?',
                'answer_html' => 'Jangan khawatir! Sistem menyediakan opsi <strong>Daftar Tunggu (Waiting List)</strong> pada posisi tersebut jika ada peserta yang membatalkan diri, atau Anda dapat menggunakan fitur <strong>Penempatan Otomatis</strong> untuk dicarikan lowongan relevan lain yang masih memiliki kuota terbuka.',
                'delay' => 80,
            ],
            [
                'id' => 3,
                'question' => 'Bagaimana cara memantau progres status lamaran saya?',
                'answer_html' => 'Anda dapat memantau secara publik tanpa login melalui menu <strong>Lacak Permohonan</strong> dengan memasukkan Nomor Registrasi unik (format: <code>REG-YYYYMM-XXXXX</code>) yang diberikan setelah mendaftar, atau masuk ke dashboard peserta untuk melihat riwayat status lengkap.',
                'delay' => 160,
            ],
            [
                'id' => 4,
                'question' => 'Apakah saya akan mendapatkan sertifikat resmi setelah selesai magang?',
                'answer_html' => 'Ya. Peserta yang menyelesaikan program magang secara tertib, mengisi jurnal harian (logbook), dan dinilai baik oleh pembimbing lapangan akan memperoleh sertifikat elektronik resmi bertanda tangan digital dan ber-QR code unik yang diakui Pemerintah Kota Banjarmasin.',
                'delay' => 240,
            ],
            [
                'id' => 5,
                'question' => 'Bagaimana cara memverifikasi keaslian sertifikat magang?',
                'answer_html' => 'Siapa pun (termasuk kampus atau calon pemberi kerja) dapat memverifikasi keabsahan sertifikat melalui menu <strong>Pindai QR</strong> di portal ini dengan kamera smartphone, mengunggah berkas sertifikat, atau mencari langsung berdasarkan nomor registrasi sertifikat.',
                'delay' => 320,
            ],
        ];
    }

    /**
     * Build view-ready presentation data for a single public vacancy detail page.
     *
     * @return array<string, mixed>
     */
    public function presentPositionDetail(InternshipPosition $position, ?User $user): array
    {
        $isOpen = $position->status === 'buka' && $position->kuota > 0;
        $isAuthenticated = $user !== null;
        $isPeserta = $isAuthenticated && $user->hasPortalRole('peserta');
        $isMatch = $isPeserta ? $position->matchesUser($user) : false;
        $instansi = $position->instansi;
        $instansiNama = $instansi?->nama_dinas ?? 'Instansi Tidak Diketahui';
        $shareInstansiNama = $instansi?->nama_dinas ?? 'Pemerintah Kota Banjarmasin';
        $reqLabel = $position->requiredMajorCategory?->name ?? ($position->required_major ?: 'Semua Jurusan');
        $batasDaftarCarbon = ! empty($position->batas_daftar) ? Carbon::parse($position->batas_daftar) : null;

        if ($isAuthenticated) {
            if (! $isPeserta) {
                $actionState = 'preview';
            } elseif (! $isOpen) {
                $actionState = 'closed';
            } elseif ($isMatch) {
                $actionState = 'apply';
            } else {
                $actionState = 'mismatch';
            }
        } else {
            $actionState = $isOpen ? 'guest_apply' : 'closed';
        }

        return [
            'id' => $position->id,
            'judul_posisi' => $position->judul_posisi,
            'kuota' => $position->kuota,
            'is_open' => $isOpen,
            'is_low_quota' => $isOpen && $position->kuota < 3,
            'is_authenticated' => $isAuthenticated,
            'is_peserta' => $isPeserta,
            'is_match' => $isMatch,
            'action_state' => $actionState,
            'initials' => $this->extractInstansiInitials($instansi?->nama_dinas ?? ''),
            'category_name' => $position->requiredMajorCategory?->name ?? '',
            'req_label' => $reqLabel,
            'req_label_desktop' => Str::limit($reqLabel, 24),
            'req_label_mobile' => Str::limit($reqLabel, 20),
            'batas_daftar_full' => $batasDaftarCarbon ? $batasDaftarCarbon->translatedFormat('d F Y') : 'Ditentukan Admin',
            'batas_daftar_short' => $batasDaftarCarbon ? $batasDaftarCarbon->translatedFormat('d M Y') : 'Ditentukan Admin',
            'deskripsi_html' => $this->formatRichText($position->deskripsi, '<p>Tidak ada rincian deskripsi pekerjaan.</p>'),
            'persyaratan_html' => ! empty($position->persyaratan) ? $this->formatRichText($position->persyaratan) : null,
            'apply_url' => route('peserta.daftar.form', $position->id),
            'share_meta' => [
                'title' => $position->judul_posisi.' - '.$shareInstansiNama,
                'text' => 'Lowongan Magang: '.$position->judul_posisi.' di '.$shareInstansiNama,
            ],
            'instansi' => $instansi ? [
                'nama_dinas' => $instansiNama,
                'alamat' => $instansi->alamat ?? '',
                'nama_pejabat' => $instansi->nama_pejabat ?? '',
                'jabatan_pejabat' => $instansi->jabatan_pejabat ?? '',
                'nip_pejabat' => $instansi->nip_pejabat ?? '',
                'jam_kerja' => (! empty($instansi->jam_mulai_masuk) && ! empty($instansi->jam_mulai_pulang))
                    ? substr((string) $instansi->jam_mulai_masuk, 0, 5).' s/d '.substr((string) $instansi->jam_mulai_pulang, 0, 5).' WITA'
                    : null,
                'has_coordinates' => ! empty($instansi->latitude) && ! empty($instansi->longitude),
                'radius_absen' => $instansi->radius_absen ?? '100',
                'maps_url' => (! empty($instansi->latitude) && ! empty($instansi->longitude))
                    ? 'https://www.google.com/maps/search/?api=1&query='.$instansi->latitude.','.$instansi->longitude
                    : null,
            ] : null,
        ];
    }

    private function formatRichText(?string $content, string $emptyFallback = ''): string
    {
        if (empty($content)) {
            return $emptyFallback;
        }

        return str_contains($content, '<')
            ? HtmlSanitizer::clean($content)
            : nl2br(e($content));
    }

    private function scalarQuery(Request $request, string $key): string
    {
        $value = $request->query($key, $request->input($key));

        return is_scalar($value) ? (string) $value : '';
    }

    private function isClosingSoon(mixed $batasDaftar): bool
    {
        if (empty($batasDaftar)) {
            return false;
        }

        $deadline = Carbon::parse($batasDaftar);
        $diffDays = now()->diffInDays($deadline, false);

        return $diffDays >= 0 && $diffDays <= 7;
    }

    private function extractInstansiInitials(string $namaDinas): string
    {
        $cleanDinas = trim(str_ireplace(
            ['dinas', 'badan', 'kantor', 'bagian', 'sekretariat'],
            '',
            $namaDinas
        ));

        return strtoupper(substr($cleanDinas, 0, 2));
    }
}
