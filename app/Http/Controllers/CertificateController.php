<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationTimeline;
use App\Models\Certificate;
use App\Services\PublicVerificationPresenter;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CertificateController extends Controller
{
    public function __construct(
        private readonly PublicVerificationPresenter $verificationPresenter,
    ) {}
    /**
     * ==========================================
     * BAGIAN PUBLIK (Verifikasi & Pencarian)
     * ==========================================
     */

    /**
     * Halaman Publik Hasil Scan QR Code / Verifikasi Token
     */
    public function verify($token)
    {
        $token = trim($token);

        // Cari berdasarkan token_verifikasi di Applications atau di Certificates
        $app = Application::with(['user', 'position.instansi', 'pembimbing_lapangan', 'certificate'])
            ->where(function ($query) use ($token) {
                $query->where('token_verifikasi', $token)
                    ->orWhereHas('certificate', function ($q) use ($token) {
                        $q->where('token_verifikasi', $token);
                    });
            })
            ->whereIn('status', ['diterima', 'selesai'])
            ->first();

        return view('public.verifikasi.verify', [
            'app' => $app,
            'searchedToken' => $token,
            'isValid' => ! is_null($app),
            'verification' => $this->verificationPresenter->presentCertificateVerification($app, $token),
        ]);
    }

    /**
     * Halaman Publik Hasil Scan QR Code ID Card Peserta Magang
     */
    public function verifyIdCard($token)
    {
        $token = trim($token);

        $app = Application::with([
            'user.majorDetail.category',
            'position.instansi',
            'pembimbing_lapangan',
            'certificate',
        ])
            ->where('token_verifikasi', $token)
            ->first();

        $idCardStatus = 'invalid';
        if ($app) {
            $statusValue = $app->status_value;
            $today = Carbon::today();
            $endDate = $app->tanggal_selesai ? Carbon::parse($app->tanggal_selesai)->endOfDay() : null;

            if (in_array($statusValue, ['dibatalkan', 'dikeluarkan'])) {
                $idCardStatus = 'revoked';
            } elseif ($statusValue === 'selesai' || ($endDate && $today->gt($endDate))) {
                $idCardStatus = 'finished';
            } elseif ($statusValue === 'diterima') {
                $idCardStatus = 'active';
            } else {
                $idCardStatus = 'pending';
            }
        }

        return view('public.verifikasi.id_card', [
            'app' => $app,
            'searchedToken' => $token,
            'isValid' => ! is_null($app),
            'idCardStatus' => $idCardStatus,
            'verification' => $this->verificationPresenter->presentIdCardVerification($app, $token, $idCardStatus),
        ]);
    }

    public function showScanner(Request $request)
    {
        $hasManualError = $request->session()->has('error')
            || $request->session()->get('errors')?->has('nomor_sertifikat') === true;

        return view('public.verifikasi.scanner', [
            'scannerConfig' => $this->verificationPresenter->buildScannerConfig($hasManualError),
        ]);
    }

    /**
     * Logic Pencarian Manual (Untuk Admin/Publik)
     */
    public function search(Request $request)
    {
        $request->validate([
            'nomor_sertifikat' => 'required|string',
        ]);

        $keyword = trim($request->input('nomor_sertifikat'));

        // 1. Cek tabel Certificate terlebih dahulu (Nomor Sertifikat atau Token Sertifikat)
        $certificate = Certificate::where('nomor_sertifikat', $keyword)
            ->orWhere('token_verifikasi', $keyword)
            ->first();

        if ($certificate) {
            return redirect()->route('certificate.verify', $certificate->token_verifikasi);
        }

        // 2. Cek tabel Application
        $app = Application::where('nomor_sertifikat', $keyword)
            ->orWhere('token_verifikasi', $keyword)
            ->first();

        if ($app) {
            // Jika aplikasi sudah memiliki nomor sertifikat atau berstatus selesai, arahkan ke sertifikat
            if (! empty($app->nomor_sertifikat) || $app->status_value === 'selesai') {
                return redirect()->route('certificate.verify', $app->token_verifikasi ?? $keyword);
            }

            // Jika peserta aktif atau ID card token
            return redirect()->route('id_card.verify', $app->token_verifikasi ?? $keyword);
        }

        return back()->with('error', 'Data sertifikat atau ID Card tidak ditemukan. Pastikan Nomor Sertifikat atau Token yang dimasukkan sudah benar.')->withInput();
    }

    /**
     * ==========================================
     * BAGIAN ADMIN INSTANSI (Penerbitan)
     * ==========================================
     */

    /**
     * Tampilkan Halaman Form Input Sertifikat
     */
    public function create($applicationId)
    {
        // Ambil data aplikasi, pastikan statusnya valid
        $app = Application::with(['user', 'position.instansi', 'certificate'])
            ->findOrFail($applicationId);

        $this->authorize('manageActiveIntern', $app);

        if ($app->status_value !== 'selesai') {
            return redirect()->back()->with('error', 'Peserta belum dinyatakan selesai. Sertifikat tidak dapat diterbitkan.');
        }

        if ($app->certificate?->isRevoked()) {
            return redirect()->back()->with('error', 'Sertifikat peserta ini telah dicabut oleh Pemerintah Kota dan tidak dapat diterbitkan ulang.');
        }

        // Validasi ini wajib diulang pada endpoint POST, bukan hanya halaman form.
        if (is_null($app->nilai_rata_rata) || (float) $app->nilai_rata_rata <= 0) {
            return redirect()->back()->with('error', 'Peserta belum dinilai oleh pembimbing_lapangan. Sertifikat tidak dapat diterbitkan.');
        }

        // Generate Nomor Sertifikat Otomatis (Suggestion)
        // Format: 001/MAGANG/NAMA-DINAS/TAHUN
        $year = date('Y');
        $count = Application::whereNotNull('nomor_sertifikat')
            ->whereHas('position', fn ($q) => $q->where('instansi_id', $app->position->instansi_id))
            ->whereYear('created_at', $year)
            ->count() + 1;
        $kodeDinas = $app->position->instansi->singkatan ?? strtoupper(Str::slug($app->position->instansi->nama_dinas));
        $autoNumber = sprintf('%03d/MAGANG/%s/%s', $count, $kodeDinas, $year);

        return view('admin_instansi.sertifikat.create', compact('app', 'autoNumber'));
    }

    /**
     * Simpan Data & Generate PDF
     */
    public function store(Request $request, $applicationId)
    {
        $app = Application::with(['user', 'position.instansi', 'certificate'])->findOrFail($applicationId);

        $this->authorize('manageActiveIntern', $app);

        if ($app->status_value !== 'selesai') {
            return redirect()->back()->with('error', 'Peserta belum dinyatakan selesai. Sertifikat tidak dapat diterbitkan.');
        }

        if ($app->certificate?->isRevoked()) {
            return redirect()->back()->with('error', 'Sertifikat peserta ini telah dicabut oleh Pemerintah Kota dan tidak dapat diterbitkan ulang.');
        }

        // Jangan percayakan guard pada halaman GET; request POST dapat dibuat langsung.
        if (is_null($app->nilai_rata_rata) || (float) $app->nilai_rata_rata <= 0) {
            return redirect()->back()->with('error', 'Peserta belum dinilai oleh pembimbing_lapangan. Sertifikat tidak dapat diterbitkan.');
        }

        $nomorSertifikat = $request->input('nomor_sertifikat') ?? $request->input('certificate_number');
        $tanggalSertifikat = $request->input('tanggal_sertifikat') ?? $request->input('certificate_date');

        $request->merge([
            'nomor_sertifikat' => $nomorSertifikat,
            'tanggal_sertifikat' => $tanggalSertifikat,
        ]);

        $request->validate([
            'nomor_sertifikat' => [
                'required', 'string', 'max:100',
                'unique:applications,nomor_sertifikat,'.$applicationId,
                Rule::unique('certificates', 'nomor_sertifikat')->ignore($applicationId, 'application_id'),
            ],
            'tanggal_sertifikat' => 'required|date',
        ]);

        $tokenVerifikasi = $app->token_verifikasi ?? Str::random(32);

        $previousStatus = $app->status_value;

        // Penulisan legalitas sertifikat dan render PDF harus atomik: bila render
        // gagal, data sertifikat tidak boleh tertinggal setengah jadi.
        [$pdfBinary, $app] = DB::transaction(function () use ($app, $request, $tokenVerifikasi, $previousStatus) {
            $lockedApp = Application::with(['user', 'position.instansi', 'certificate'])
                ->whereKey($app->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedApp->certificate?->isRevoked()) {
                throw new \RuntimeException('Sertifikat peserta ini telah dicabut oleh Pemerintah Kota.');
            }

            // 1. Simpan Data Legalitas Sertifikat di Application
            $lockedApp->update([
                'nomor_sertifikat' => $request->nomor_sertifikat,
                'token_verifikasi' => $tokenVerifikasi,
            ]);

            // 2. Simpan atau sinkronkan ke Master Certificate
            Certificate::updateOrCreate(
                ['application_id' => $lockedApp->id],
                [
                    'nomor_sertifikat' => $request->nomor_sertifikat,
                    'token_verifikasi' => $tokenVerifikasi,
                    'signer_name' => $lockedApp->position?->instansi?->nama_pejabat ?? 'Kepala Instansi',
                    'status' => 'active',
                    'published_at' => Carbon::parse($request->tanggal_sertifikat),
                ]
            );

            $lockedApp->recordTimeline(
                ApplicationTimeline::EVENT_CERTIFICATE_ISSUED,
                $previousStatus,
                'selesai',
                ['nomor_sertifikat' => $request->nomor_sertifikat],
                auth()->id()
            );

            // 3. Siapkan Data untuk View PDF
            $data = [
                'app' => $lockedApp,
                'user' => $lockedApp->user,
                'instansi' => $lockedApp->position->instansi,
                'position' => $lockedApp->position,
                'tanggal' => Carbon::parse($request->tanggal_sertifikat)->translatedFormat('d F Y'),
                'qr_code' => route('certificate.verify', $tokenVerifikasi),
            ];

            // 4. Render binary PDF penuh di dalam transaksi agar kegagalan DomPDF
            // benar-benar membatalkan perubahan database.
            $pdf = Pdf::loadView('pdf.peserta.sertifikat', $data)->setPaper('a4', 'landscape');

            return [$pdf->output(), $lockedApp];
        });

        $filename = 'Sertifikat-'.(Str::slug($app->user->name) ?: 'peserta').'.pdf';

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
        ]);
    }
}
