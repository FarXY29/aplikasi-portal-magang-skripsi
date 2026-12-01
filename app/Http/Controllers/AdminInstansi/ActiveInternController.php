<?php

namespace App\Http\Controllers\AdminInstansi;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Internship\AssignMentorRequest;
use App\Http\Requests\Internship\ValidateDailyLogRequest;
use App\Models\Application;
use App\Models\Attendance;
use App\Models\DailyLog;
use App\Models\User;
use App\Services\ApplicationLifecycleService;
use App\Services\ApplicationStateTransitionService;
use App\Services\AuditLogService;
use App\Services\PdfExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ActiveInternController extends Controller
{
    protected $pdfService;

    protected $auditLogService;

    public function __construct(PdfExportService $pdfService, AuditLogService $auditLogService)
    {
        $this->pdfService = $pdfService;
        $this->auditLogService = $auditLogService;
    }

    public function activeInterns(Request $request)
    {
        $instansiId = Auth::user()->instansi_id;
        $pembimbing_lapangan = User::where('instansi_id', $instansiId)
            ->portalRole('pembimbing_lapangan')
            ->get();

        $status = $request->input('status', 'semua');

        $query = Application::whereHas('position', function ($q) use ($instansiId) {
            $q->where('instansi_id', $instansiId);
        })
            ->with(['user', 'position', 'pembimbing_lapangan'])
            ->orderBy('status', 'asc');

        if ($status === 'aktif') {
            $query->where('status', 'diterima');
        } elseif ($status === 'selesai') {
            $query->where('status', 'selesai');
        } else {
            $query->whereIn('status', ['diterima', 'selesai']);
        }

        $interns = $query->paginate(15)->withQueryString();

        $activeCount = Application::whereHas('position', function ($q) use ($instansiId) {
            $q->where('instansi_id', $instansiId);
        })
            ->where('status', 'diterima')
            ->count();

        return view('admin_instansi.peserta.index', compact('interns', 'pembimbing_lapangan', 'activeCount'));
    }

    public function assignPembimbingLapangan(AssignMentorRequest $request, $id)
    {
        $app = Application::findOrFail($id);
        $this->authorize('manageActiveIntern', $app);

        $mentor = User::query()
            ->whereKey($request->validated('pembimbing_lapangan_id'))
            ->where('instansi_id', auth()->user()->instansi_id)
            ->portalRole('pembimbing_lapangan')
            ->firstOrFail();

        $app->update(['pembimbing_lapangan_id' => $mentor->id]);
        $this->auditLogService->record('application.mentor_assigned', $app, [
            'pembimbing_lapangan_id' => $mentor->id,
        ]);

        return back()->with('success', 'Pembimbing lapangan berhasil ditetapkan.');
    }

    public function finishIntern($id, ApplicationLifecycleService $lifecycleService)
    {
        $app = Application::with(['user', 'position.instansi'])->findOrFail($id);
        $this->authorize('manageActiveIntern', $app);

        try {
            $lifecycleService->markAsFinished($app);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Peserta berhasil diluluskan! Sertifikat kini tersedia.');
    }

    public function expelIntern($id, ApplicationStateTransitionService $transitionService)
    {
        $app = Application::findOrFail($id);
        $this->authorize('manageActiveIntern', $app);

        $statusValue = $app->status instanceof ApplicationStatus ? $app->status->value : $app->status;
        if ($statusValue !== ApplicationStatus::Diterima->value) {
            return back()->with('error', 'Hanya peserta dengan status aktif yang dapat dikeluarkan.');
        }

        try {
            $transitionService->expel($app, 'Dikeluarkan oleh Admin Instansi', auth()->id());
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Peserta berhasil dikeluarkan dari magang.');
    }

    public function showLogbooks($applicationId)
    {
        $app = Application::with(['user', 'position'])->findOrFail($applicationId);
        $this->authorize('view', $app);

        $logs = DailyLog::where('application_id', $applicationId)
            ->orderBy('tanggal', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin_instansi.peserta.detail', compact('app', 'logs'));
    }

    public function validateLogbook(ValidateDailyLogRequest $request, $id)
    {
        $log = DailyLog::with('application')->findOrFail($id);
        $this->authorize('validateRecords', $log->application);

        $log->update([
            'status_validasi' => $request->validated('status'),
            'komentar_pembimbing_lapangan' => $request->validated('komentar'),
        ]);
        $this->auditLogService->record('daily_log.validated', $log, [
            'status_validasi' => $request->validated('status'),
            'application_id' => $log->application_id,
        ]);

        return back()->with('success', 'Status logbook diperbarui.');
    }

    public function showAbsensi(Request $request, $id)
    {
        $app = Application::with(['user', 'position.instansi'])->findOrFail($id);
        $this->authorize('view', $app);

        $jamMasuk = $app->position?->instansi?->jam_mulai_masuk ?: '08:00:00';

        $query = Attendance::where('application_id', $id)
            ->with(['attempts' => fn ($q) => $q->latest('id'), 'attempts.fraudEvents'])
            ->orderBy('date', 'desc');

        if ($request->has('bulan') && $request->bulan != '') {
            $query->whereMonth('date', $request->bulan);
        }

        // Filter fraud: flagged (risk medium ke atas) / clean (null atau low).
        $fraudFilter = $request->input('status_fraud');
        if (in_array($fraudFilter, ['flagged', 'clean'], true)) {
            if ($fraudFilter === 'flagged') {
                $query->whereNotNull('fraud_status')->where('fraud_status', '!=', 'low');
            } else {
                $query->where(function ($q) {
                    $q->whereNull('fraud_status')->orWhere('fraud_status', 'low');
                });
            }
        }

        $absensi = $query->paginate(15)->withQueryString();

        // Statistik dihitung via agregasi SQL, tanpa load seluruh riwayat absensi
        $statsRow = Attendance::where('application_id', $id)
            ->selectRaw("
                SUM(status = 'hadir' AND clock_in IS NOT NULL AND clock_in <= ?) as tepat_waktu,
                SUM(status = 'hadir' AND clock_in IS NOT NULL AND clock_in > ?) as terlambat,
                SUM(status IN ('izin', 'sakit')) as izin,
                SUM(status = 'alpa') as alpha
            ", [$jamMasuk, $jamMasuk])
            ->first();

        $stats = [
            'tepat_waktu' => (int) ($statsRow->tepat_waktu ?? 0),
            'terlambat' => (int) ($statsRow->terlambat ?? 0),
            'izin' => (int) ($statsRow->izin ?? 0),
            'alpha' => (int) ($statsRow->alpha ?? 0),
        ];

        return view('admin_instansi.peserta.absensi', compact('app', 'absensi', 'stats'));
    }

    public function printAbsensi(Request $request, $id)
    {
        $app = Application::with(['user', 'position.instansi', 'pembimbing_lapangan'])->findOrFail($id);
        $this->authorize('view', $app);

        $bulanInt = filter_var($request->input('bulan'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 12],
        ]);
        $bulanInt = $bulanInt !== false ? (int) $bulanInt : null;

        $query = Attendance::where('application_id', $id)->orderBy('date', 'asc');

        if ($bulanInt !== null) {
            $query->whereMonth('date', $bulanInt);
        }

        $data = $query->get();

        $payload = [
            'data' => $data,
            'app' => $app,
            'bulan' => $bulanInt !== null
                ? Carbon::createFromDate(null, $bulanInt, 1)->translatedFormat('F')
                : 'Semua Periode',
        ];

        $filename = 'Laporan-Absensi-'.(Str::slug($app->user->name) ?: 'peserta').'.pdf';

        return $this->pdfService->stream('pdf.admin_instansi.rekap_absensi', $payload, $filename, 'a4', 'portrait');
    }
}
