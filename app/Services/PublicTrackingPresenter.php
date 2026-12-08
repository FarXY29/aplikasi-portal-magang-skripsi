<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Application;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class PublicTrackingPresenter
{
    /**
     * Format a collection of applications into public masked tracking records.
     *
     * @param  Collection<int, Application>  $applications
     * @return Collection<int, array<string, mixed>>
     */
    public function formatCollection(Collection $applications): Collection
    {
        return $applications->map(fn (Application $app): array => $this->formatApplication($app));
    }

    /**
     * Format a single application for public tracking with privacy masking.
     *
     * @return array<string, mixed>
     */
    public function formatApplication(Application $app): array
    {
        $rawName = $app->user?->name ?? 'Pemohon';
        $maskedName = $this->maskName($rawName);
        $status = (string) $app->display_status;
        $meta = $this->statusMeta($status, $app->rejected_reason);

        return [
            'id' => $app->id,
            'nomor_registrasi' => $app->nomor_registrasi ?? ('REG-'.$app->id),
            'nama_pemohon' => $maskedName,
            'asal_instansi' => $app->user?->asal_instansi ?? '-',
            'jurusan' => $app->user?->major ?? '-',
            'instansi' => $app->position?->instansi?->nama_dinas ?? '-',
            'posisi' => $app->position?->judul_posisi ?? '-',
            'is_automatic_placement' => (bool) $app->is_automatic_placement,
            'status' => $status,
            'status_label' => $meta['label'],
            'status_badge_class' => $meta['badgeClass'],
            'status_icon' => $meta['icon'],
            'status_step' => $meta['step'],
            'status_desc' => $meta['desc'],
            'tgl_daftar' => $app->created_at ? $app->created_at->translatedFormat('d M Y H:i') : '-',
            'periode_mulai' => $app->tanggal_mulai ? Carbon::parse($app->tanggal_mulai)->translatedFormat('d F Y') : null,
            'periode_selesai' => $app->tanggal_selesai ? Carbon::parse($app->tanggal_selesai)->translatedFormat('d F Y') : null,
            'timelines' => $app->timelines ? $app->timelines->map(fn ($t): array => [
                'event' => $t->event,
                'label' => $t->getEventLabel(),
                'created_at' => $t->created_at ? $t->created_at->translatedFormat('d M Y H:i') : null,
                'new_status' => $t->new_status,
            ])->values()->all() : [],
        ];
    }

    /**
     * Build client-side JSON configuration for `publicTrackingApp()`.
     *
     * @param  array<int, array<string, mixed>>  $formattedApplications
     * @return array{searchUrl: string, keyword: string, searched: bool, results: array<int, array<string, mixed>>}
     */
    public function buildPageConfig(string $keyword = '', bool $searched = false, array $formattedApplications = []): array
    {
        return [
            'searchUrl' => route('tracking.search'),
            'keyword' => $keyword,
            'searched' => $searched,
            'results' => $formattedApplications,
        ];
    }

    /**
     * Initial 3-card informational guide displayed before a tracking search is performed.
     *
     * @return array<int, array{icon: string, icon_box_class: string, title: string, description_html: string}>
     */
    public function infoCards(): array
    {
        return [
            [
                'icon' => 'fa-barcode',
                'icon_box_class' => 'bg-teal-50 dark:bg-teal-950/60 text-teal-700 dark:text-teal-400',
                'title' => 'Nomor Registrasi Unik',
                'description_html' => 'Gunakan kode registrasi unik (format: <code>REG-YYYYMM-XXXXX</code>) yang tertera saat pendaftaran permohonan magang.',
            ],
            [
                'icon' => 'fa-shield-alt',
                'icon_box_class' => 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400',
                'title' => 'Privasi Terjaga',
                'description_html' => 'Data identitas pribadi Anda disamarkan secara otomatis di portal publik untuk menjamin keamanan dan privasi.',
            ],
            [
                'icon' => 'fa-bolt',
                'icon_box_class' => 'bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-400',
                'title' => 'Informasi Real-Time',
                'description_html' => 'Status verifikasi berkas dan penerimaan diperbarui secara langsung saat Admin Instansi memproses lamaran Anda.',
            ],
        ];
    }

    /**
     * Mask participant names for public portal privacy ("Budi Santoso" -> "B*** S******").
     */
    public function maskName(string $name): string
    {
        $words = explode(' ', trim($name));
        $maskedWords = array_map(static function (string $word): string {
            $len = mb_strlen($word);
            if ($len <= 2) {
                return $word;
            }

            return mb_substr($word, 0, 1).str_repeat('*', $len - 1);
        }, $words);

        return implode(' ', $maskedWords);
    }

    /**
     * Resolve UI presentation metadata for a tracking status value.
     *
     * @return array{label: string, badge: string, badgeClass: string, icon: string, step: int, desc: string}
     */
    private function statusMeta(string $status, ?string $rejectedReason): array
    {
        $statusLabels = [
            'pending' => [
                'label' => 'Dalam Peninjauan',
                'badge' => 'amber',
                'badgeClass' => 'bg-amber-50 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 border-amber-200/80 dark:border-amber-800/60',
                'icon' => 'fa-clock',
                'step' => 2,
                'desc' => 'Berkas pendaftaran Anda telah diterima di sistem dan sedang dalam tahap verifikasi & peninjauan kualifikasi oleh Admin Instansi terkait.',
            ],
            'menunggu' => [
                'label' => 'Daftar Tunggu (Waiting List)',
                'badge' => 'amber',
                'badgeClass' => 'bg-amber-50 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 border-amber-200/80 dark:border-amber-800/60',
                'icon' => 'fa-hourglass-half',
                'step' => 2,
                'desc' => 'Kuota instansi untuk periode yang dipilih sedang terisi penuh. Lamaran Anda masuk antrean prioritas otomatis dan akan dipromosikan begitu ada kuota yang terbuka.',
            ],
            'diterima' => [
                'label' => 'Diterima Magang',
                'badge' => 'emerald',
                'badgeClass' => 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border-emerald-200/80 dark:border-emerald-800/60',
                'icon' => 'fa-check-circle',
                'step' => 3,
                'desc' => 'Selamat! Permohonan magang Anda telah disetujui. Silakan masuk ke akun Anda untuk mengunduh Surat Balasan (LoA) dan ID Card resmi.',
            ],
            'belum mulai' => [
                'label' => 'Diterima (Belum Mulai)',
                'badge' => 'indigo',
                'badgeClass' => 'bg-indigo-50 dark:bg-indigo-950/60 text-indigo-800 dark:text-indigo-300 border-indigo-200/80 dark:border-indigo-800/60',
                'icon' => 'fa-calendar-check',
                'step' => 3,
                'desc' => 'Permohonan magang Anda telah disetujui. Magang akan dimulai sesuai jadwal yang telah ditentukan.',
            ],
            'ditolak' => [
                'label' => 'Tidak Diterima',
                'badge' => 'rose',
                'badgeClass' => 'bg-rose-50 dark:bg-rose-950/60 text-rose-800 dark:text-rose-300 border-rose-200/80 dark:border-rose-800/60',
                'icon' => 'fa-times-circle',
                'step' => 3,
                'desc' => $rejectedReason ? 'Alasan: "'.$rejectedReason.'"' : 'Mohon maaf, permohonan magang belum dapat diterima.',
            ],
            'selesai' => [
                'label' => 'Telah Selesai',
                'badge' => 'blue',
                'badgeClass' => 'bg-blue-50 dark:bg-blue-950/60 text-blue-800 dark:text-blue-300 border-blue-200/80 dark:border-blue-800/60',
                'icon' => 'fa-award',
                'step' => 4,
                'desc' => 'Masa magang telah berakhir. Nilai evaluasi dan sertifikat kelulusan resmi telah diterbitkan.',
            ],
            'dibatalkan' => [
                'label' => 'Dibatalkan',
                'badge' => 'slate',
                'badgeClass' => 'bg-slate-100 dark:bg-gray-800 text-slate-700 dark:text-gray-300 border-slate-200 dark:border-gray-700',
                'icon' => 'fa-ban',
                'step' => 1,
                'desc' => 'Permohonan magang ini telah dibatalkan oleh pemohon.',
            ],
            'dikeluarkan' => [
                'label' => 'Dikeluarkan',
                'badge' => 'rose',
                'badgeClass' => 'bg-rose-50 dark:bg-rose-950/60 text-rose-800 dark:text-rose-300 border-rose-200/80 dark:border-rose-800/60',
                'icon' => 'fa-user-slash',
                'step' => 3,
                'desc' => $rejectedReason ? 'Alasan: "'.$rejectedReason.'"' : 'Kepesertaan magang dihentikan oleh instansi.',
            ],
        ];

        return $statusLabels[$status] ?? [
            'label' => ucfirst($status),
            'badge' => 'slate',
            'badgeClass' => 'bg-slate-100 dark:bg-gray-800 text-slate-700 dark:text-gray-300 border-slate-200 dark:border-gray-700',
            'icon' => 'fa-info-circle',
            'step' => 1,
            'desc' => '-',
        ];
    }
}
