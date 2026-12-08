<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Application;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class PublicVerificationPresenter
{
    /**
     * Build JSON configuration payload for the public QR scanner page.
     *
     * @return array{initialTab: string, verifyIdCardBaseUrl: string, verifyCertificateBaseUrl: string}
     */
    public function buildScannerConfig(bool $hasManualError): array
    {
        return [
            'initialTab' => $hasManualError ? 'manual' : 'camera',
            'verifyIdCardBaseUrl' => url('/verify-id-card'),
            'verifyCertificateBaseUrl' => url('/verify-certificate'),
        ];
    }

    /**
     * Build presentation data for public certificate verification (`verify.blade.php`).
     *
     * @return array<string, mixed>
     */
    public function presentCertificateVerification(?Application $app, string $searchedToken): array
    {
        if ($app === null) {
            return [
                'state' => 'invalid',
                'searched_token' => $searchedToken,
            ];
        }

        $certificate = $app->certificate;
        $state = 'active';
        if ($certificate && $certificate->isRevoked()) {
            $state = 'revoked';
        } elseif ($app->status?->value === 'selesai') {
            $state = 'valid';
        }

        $avgNilai = (float) $app->avg_nilai;
        $hasScore = $avgNilai > 0;
        $qrCodeUrl = $certificate && ! empty($certificate->qr_code_path)
            ? Storage::disk('public')->url($certificate->qr_code_path)
            : null;
        $signatureSource = (string) ($certificate?->signature_mock ?? $app->token_verifikasi ?? '');

        return [
            'state' => $state,
            'searched_token' => $searchedToken,
            'participant_name' => $app->user?->name ?? 'Peserta',
            'asal_instansi' => $app->user?->asal_instansi ?? 'Institusi Pendidikan',
            'masked_nik' => ! empty($app->user?->nik) ? (string) $app->user->masked_nik : null,
            'nomor_sertifikat' => $app->nomor_sertifikat ?? $certificate?->nomor_sertifikat ?? '-',
            'nomor_registrasi' => $app->nomor_sertifikat ?? '-',
            'has_score' => $hasScore,
            'predikat' => $hasScore ? ($app->predikat ?: Application::predikatFor($avgNilai)) : null,
            'avg_nilai_formatted' => $hasScore ? number_format($avgNilai, 1) : null,
            'instansi_nama' => $app->position?->instansi?->nama_dinas ?? 'Instansi Pemerintah',
            'judul_posisi' => $app->position?->judul_posisi ?? '-',
            'periode_short' => $this->formatPeriod($app->tanggal_mulai, $app->tanggal_selesai, 'd M Y'),
            'revoked_reason' => $certificate?->revoked_reason
                ?? 'Pencabutan status legalitas dan pembatalan hak sertifikat oleh administrator.',
            'revoked_at_label' => $certificate?->revoked_at
                ? $certificate->revoked_at->translatedFormat('d F Y - H:i').' WITA'
                : null,
            'has_certificate' => $certificate !== null,
            'qr_code_url' => $qrCodeUrl,
            'signer_name' => $certificate?->signer_name ?? 'Pemerintah Kota Banjarmasin',
            'signature_hash_short' => substr($signatureSource, 0, 32),
        ];
    }

    /**
     * Build presentation data for public ID Card verification (`id_card.blade.php`).
     *
     * @return array<string, mixed>
     */
    public function presentIdCardVerification(?Application $app, string $searchedToken, string $idCardStatus): array
    {
        if ($app === null || $idCardStatus === 'invalid') {
            return [
                'state' => 'invalid',
                'searched_token' => $searchedToken,
            ];
        }

        $state = match ($idCardStatus) {
            'revoked' => 'revoked',
            'finished' => 'finished',
            default => 'active',
        };

        $photoUrl = null;
        if (! empty($app->user?->photo) && Storage::disk('public')->exists($app->user->photo)) {
            $photoUrl = Storage::disk('public')->url($app->user->photo);
        }

        $majorLabel = $app->user?->majorDetail?->name ?? $app->user?->major ?? null;
        $hasActiveCertificate = ! empty($app->nomor_sertifikat)
            || ($app->certificate !== null && $app->certificate->isActive());

        return [
            'state' => $state,
            'searched_token' => $searchedToken,
            'status_upper' => strtoupper((string) $app->status_value),
            'status_label' => ucfirst((string) $app->status_value),
            'photo_url' => $photoUrl,
            'participant_name' => $app->user?->name ?? 'Peserta',
            'asal_instansi' => $app->user?->asal_instansi ?? 'Institusi Pendidikan',
            'asal_instansi_short' => $app->user?->asal_instansi ?? '-',
            'masked_nik' => ! empty($app->user?->nik) ? (string) $app->user->masked_nik : null,
            'major_label' => ! empty($majorLabel) ? (string) $majorLabel : null,
            'instansi_nama' => $app->position?->instansi?->nama_dinas ?? 'Instansi Pemerintah',
            'instansi_alamat' => $app->position?->instansi?->alamat ?? null,
            'kode_unit_kerja' => $app->position?->instansi?->kode_unit_kerja ?? '-',
            'judul_posisi' => $app->position?->judul_posisi ?? '-',
            'periode_short' => $this->formatPeriod($app->tanggal_mulai, $app->tanggal_selesai, 'd M Y'),
            'tanggal_mulai_long' => ! empty($app->tanggal_mulai)
                ? Carbon::parse($app->tanggal_mulai)->translatedFormat('d F Y')
                : '-',
            'tanggal_selesai_long' => ! empty($app->tanggal_selesai)
                ? Carbon::parse($app->tanggal_selesai)->translatedFormat('d F Y')
                : '-',
            'pembimbing_nama' => $app->pembimbing_lapangan?->name ?? 'Ditetapkan Dinas',
            'pembimbing_nip' => $app->pembimbing_lapangan?->nip ?? null,
            'has_active_certificate' => $hasActiveCertificate,
            'certificate_number' => $app->nomor_sertifikat ?? $app->certificate?->nomor_sertifikat,
            'certificate_verify_url' => ! empty($app->token_verifikasi)
                ? route('certificate.verify', $app->token_verifikasi)
                : null,
        ];
    }

    private function formatPeriod(mixed $start, mixed $end, string $format): string
    {
        $startLabel = ! empty($start) ? Carbon::parse($start)->translatedFormat($format) : '-';
        $endLabel = ! empty($end) ? Carbon::parse($end)->translatedFormat($format) : '-';

        return $startLabel.' s/d '.$endLabel;
    }
}
