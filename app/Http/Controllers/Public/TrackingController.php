<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Services\PublicTrackingPresenter;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function __construct(
        private readonly PublicTrackingPresenter $trackingPresenter,
    ) {}

    /**
     * Tampilkan halaman portal pelacakan publik
     */
    public function index(Request $request)
    {
        if ($request->filled('keyword')) {
            return redirect()->route('tracking.search', ['keyword' => $request->input('keyword')]);
        }

        return view('public.tracking', [
            'trackingConfig' => $this->trackingPresenter->buildPageConfig(),
            'infoCards' => $this->trackingPresenter->infoCards(),
        ]);
    }

    /**
     * Cari dan lacak status permohonan magang
     */
    public function search(Request $request)
    {
        $keyword = trim((string) $request->input('keyword', ''));

        if (empty($keyword) || mb_strlen($keyword) < 4) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan masukkan Nomor Registrasi atau Token Verifikasi lengkap Anda.',
                    'count' => 0,
                    'data' => [],
                ], 422);
            }

            return redirect()->route('tracking.index')->withErrors([
                'keyword' => 'Silakan masukkan Nomor Registrasi atau Token Verifikasi lengkap Anda.',
            ]);
        }

        $applications = Application::with(['user', 'position.instansi', 'timelines'])
            ->where(function ($query) use ($keyword) {
                $query->where('nomor_registrasi', $keyword)
                    ->orWhere('token_verifikasi', $keyword);
            })
            ->latest('created_at')
            ->get();

        $formattedData = $this->trackingPresenter->formatCollection($applications);

        if ($request->wantsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'success' => true,
                'keyword' => $keyword,
                'count' => $applications->count(),
                'data' => $formattedData,
            ]);
        }

        return view('public.tracking', [
            'keyword' => $keyword,
            'applications' => $applications,
            'formattedApplications' => $formattedData,
            'searched' => true,
            'trackingConfig' => $this->trackingPresenter->buildPageConfig($keyword, true, $formattedData->values()->all()),
            'infoCards' => $this->trackingPresenter->infoCards(),
        ]);
    }
}
