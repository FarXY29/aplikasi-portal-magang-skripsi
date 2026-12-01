<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peserta\StoreApplicationRequest;
use App\Models\Application;
use App\Models\ApplicationTimeline;
use App\Models\InternshipPosition;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    /**
     * FORM APPLY
     */
    public function showApplyForm($id)
    {
        $position = InternshipPosition::with('instansi')->findOrFail($id);
        $user = Auth::user();

        // Cek Application Limiter (Maksimal 2 lamaran aktif)
        $activeApplicationsCount = Application::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'menunggu', 'diterima'])
            ->count();

        if ($activeApplicationsCount >= 2) {
            return redirect()->route('peserta.dashboard')->with('error', 'Peringatan: Anda telah mencapai batas maksimal 2 lamaran aktif bersamaan (pending/menunggu/diterima). Batalkan lamaran sebelumnya jika ingin mengajukan ke posisi baru.');
        }

        // 1. Validasi Kualifikasi Jurusan & Rumpun Keilmuan
        if (! $position->matchesUser($user)) {
            $expected = $position->requiredMajorCategory?->name ?? $position->required_major;

            return redirect()->route('home')->with('error', "Posisi ini khusus kualifikasi: {$expected}.");
        }

        // 2. Cek Status & Kuota Master (Kapasitas Ruangan)
        if ($position->status !== 'buka' || $position->kuota <= 0) {
            return redirect()->route('home')->with('error', 'Lowongan ini sedang ditutup.');
        }

        return view('peserta.apply', compact('position'));
    }

    /**
     * PROSES LAMARAN (INTI LOGIKA HOTEL BOOKING & ATOMIC QUOTA LOCKING)
     * Menggunakan DB::transaction dan lockForUpdate untuk mencegah race condition kuota magang.
     */
    public function storeApplication(StoreApplicationRequest $request, $id)
    {
        $user = Auth::user();
        $position = InternshipPosition::with('requiredMajorCategory')->findOrFail($id);

        // 1. Validasi Kualifikasi Jurusan & Rumpun Keilmuan
        if (! $position->matchesUser($user)) {
            $expected = $position->requiredMajorCategory?->name ?? $position->required_major;

            return redirect()->route('home')->with('error', "Kualifikasi jurusan Anda tidak memenuhi kriteria lowongan ini (Khusus: {$expected}).");
        }

        $reqStart = $request->tanggal_mulai;
        $reqEnd = $request->tanggal_selesai;
        $requestedWaitingList = $request->boolean('is_waiting_list');

        // Upload berkas di luar transaksi agar lock database tidak tertahan oleh proses I/O storage
        $suratPath = $request->file('surat')->store('documents/surat', 'private');

        try {
            $status = DB::transaction(function () use ($id, $user, $reqStart, $reqEnd, $suratPath, $request, $requestedWaitingList) {
                // Lock user record to prevent concurrent duplicate/overflow submissions
                User::where('id', $user->id)->lockForUpdate()->first();

                // Cek Application Limiter (Maksimal 2 lamaran aktif) inside locked transaction
                $activeApplicationsCount = Application::where('user_id', $user->id)
                    ->whereIn('status', ['pending', 'menunggu', 'diterima'])
                    ->count();

                if ($activeApplicationsCount >= 2) {
                    throw new \RuntimeException('Peringatan: Anda telah mencapai batas maksimal 2 lamaran aktif bersamaan (pending/menunggu/diterima). Batalkan lamaran sebelumnya jika ingin mengajukan ke posisi baru.');
                }

                $existingApp = Application::where('user_id', $user->id)
                    ->where('internship_position_id', $id)
                    ->whereIn('status', ['pending', 'menunggu', 'diterima'])
                    ->exists();

                if ($existingApp) {
                    throw new \RuntimeException('Anda sudah melamar ke posisi ini dan statusnya masih aktif/pending.');
                }

                // Pessimistic Locking pada baris InternshipPosition untuk menjamin akurasi kuota instansi
                $position = InternshipPosition::where('id', $id)->lockForUpdate()->firstOrFail();

                if ($position->status !== 'buka' || $position->kuota <= 0) {
                    throw new \RuntimeException('Lowongan ini sedang ditutup dan tidak menerima pendaftaran baru.');
                }

                $kapasitasMaksimal = $position->kuota;

                $conflictingAppsCount = Application::where('internship_position_id', $id)
                    ->whereIn('status', ['diterima', 'pending'])
                    ->where(function ($q) use ($reqStart, $reqEnd) {
                        $q->where('tanggal_mulai', '<=', $reqEnd)
                            ->where('tanggal_selesai', '>=', $reqStart);
                    })
                    ->count();

                // Cek juga kuota global instansi jika diatur (max_total_quota > 0)
                $instansi = $position->instansi()->lockForUpdate()->first();
                $instansiFull = false;
                if ($instansi && $instansi->max_total_quota > 0) {
                    $instansiActiveCount = Application::whereHas('position', fn ($q) => $q->where('instansi_id', $instansi->id))
                        ->whereIn('status', ['diterima', 'pending'])
                        ->where(function ($q) use ($reqStart, $reqEnd) {
                            $q->where('tanggal_mulai', '<=', $reqEnd)
                                ->where('tanggal_selesai', '>=', $reqStart);
                        })
                        ->count();
                    if ($instansiActiveCount >= $instansi->max_total_quota) {
                        $instansiFull = true;
                    }
                }

                $status = 'pending';
                if ($requestedWaitingList || $conflictingAppsCount >= $kapasitasMaksimal || $instansiFull) {
                    $status = 'menunggu';
                }

                $app = Application::create([
                    'user_id' => $user->id,
                    'internship_position_id' => $id,
                    'letter_number' => $request->letter_number ?? null,
                    'cv_path' => '-',
                    'surat_pengantar_path' => $suratPath,
                    'status' => $status,
                    'tanggal_mulai' => $reqStart,
                    'tanggal_selesai' => $reqEnd,
                ]);

                $event = $status === 'menunggu'
                    ? ApplicationTimeline::EVENT_WAITING_LIST
                    : ApplicationTimeline::EVENT_SUBMITTED;
                $app->recordTimeline($event, null, $status, ['letter_number' => $request->letter_number ?? null], $user->id);

                return $status;
            });
        } catch (\RuntimeException $e) {
            if (Storage::disk('private')->exists($suratPath)) {
                Storage::disk('private')->delete($suratPath);
            }

            return redirect()->route('peserta.dashboard')->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            if (Storage::disk('private')->exists($suratPath)) {
                Storage::disk('private')->delete($suratPath);
            }

            throw $e;
        }

        $successMessage = $status === 'menunggu'
            ? 'Anda berhasil masuk Daftar Tunggu! Anda akan otomatis diterima dan jadwal disesuaikan saat ada peserta yang selesai.'
            : 'Lamaran berhasil dikirim! Slot tanggal aman.';

        return redirect()->route('peserta.dashboard')->with('success', $successMessage);
    }

    /**
     * AJAX CHECK AVAILABILITY
     */
    public function checkAvailability(Request $request, $id)
    {
        $request->validate([
            'start' => 'required|date',
            'end' => 'required|date|after_or_equal:start',
        ]);

        $reqStart = $request->start;
        $reqEnd = $request->end;

        $position = InternshipPosition::findOrFail($id);
        $kapasitasMaksimal = $position->kuota;

        $conflictingAppsQuery = Application::where('internship_position_id', $id)
            ->whereIn('status', ['diterima', 'pending'])
            ->where(function ($q) use ($reqStart, $reqEnd) {
                $q->where('tanggal_mulai', '<=', $reqEnd)
                    ->where('tanggal_selesai', '>=', $reqStart);
            });

        $bentrokCount = $conflictingAppsQuery->count();
        $isAvailable = $bentrokCount < $kapasitasMaksimal;

        if ($isAvailable) {
            return response()->json([
                'status' => 'available',
                'message' => "Kuota Tersedia! (Terisi: {$bentrokCount} dari {$kapasitasMaksimal} kursi)",
                'class' => 'text-green-600 bg-green-50 border-green-200 dark:bg-green-950/20 dark:border-green-900/50 dark:text-green-400',
            ]);
        } else {
            $lastParticipant = $conflictingAppsQuery->orderBy('tanggal_selesai', 'desc')->first();

            $suggestionMessage = '';
            $suggestionDate = '';
            $suggestionDateText = '';

            if ($lastParticipant) {
                $finishDate = Carbon::parse($lastParticipant->tanggal_selesai);
                $nextAvailableDate = $finishDate->copy()->addDay();

                $suggestionDate = $nextAvailableDate->format('Y-m-d');
                $suggestionDateText = $nextAvailableDate->translatedFormat('d F Y');

                $suggestionMessage = " Kuota Penuh untuk rentang tanggal ini. Sudah ada {$bentrokCount} peserta terjadwal sampai ".$finishDate->translatedFormat('d F Y').'.';
            } else {
                $suggestionMessage = ' Kuota Penuh untuk rentang tanggal ini.';
            }

            return response()->json([
                'status' => 'full',
                'message' => $suggestionMessage,
                'class' => 'text-red-600 bg-red-50 border-red-200 dark:bg-red-950/20 dark:border-red-900/50 dark:text-red-400',
                'suggestion_date' => $suggestionDate,
                'suggestion_text' => $suggestionDateText,
            ]);
        }
    }

    public function showAutomaticApplyForm()
    {
        $user = Auth::user();

        $activeApplicationsCount = Application::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'menunggu', 'diterima'])
            ->count();

        if ($activeApplicationsCount >= 2) {
            return redirect()->route('peserta.dashboard')->with('error', 'Peringatan: Anda telah mencapai batas maksimal 2 lamaran aktif bersamaan (pending/menunggu/diterima). Batalkan lamaran sebelumnya terlebih dahulu.');
        }

        return view('peserta.apply_automatic');
    }

    public function storeAutomaticApplication(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'surat' => 'required|mimes:pdf|max:2048',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ]);

        $reqStart = $request->tanggal_mulai;
        $reqEnd = $request->tanggal_selesai;

        $activeApplicationsCount = Application::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'menunggu', 'diterima'])
            ->count();

        if ($activeApplicationsCount >= 2) {
            return redirect()->route('peserta.dashboard')->with('error', 'Peringatan: Anda telah mencapai batas maksimal 2 lamaran aktif bersamaan (pending/menunggu/diterima). Batalkan lamaran sebelumnya terlebih dahulu.');
        }

        $alreadyAppliedIds = Application::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'menunggu', 'diterima'])
            ->pluck('internship_position_id');

        $openPositions = InternshipPosition::with(['instansi', 'requiredMajorCategory'])
            ->where('status', 'buka')
            ->where('kuota', '>', 0)
            ->when($alreadyAppliedIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $alreadyAppliedIds))
            ->get();

        $eligiblePositions = $openPositions->filter(fn ($position) => $position->matchesUser($user));

        if ($eligiblePositions->isEmpty()) {
            return redirect()->back()->with('error', 'Maaf, saat ini tidak ada lowongan yang dibuka yang sesuai dengan jurusan Anda ('.($user->majorDetail?->name ?? $user->major ?? '-').').');
        }

        // 2 query grouped menggantikan hitungan per-posisi di dalam loop
        $eligibleIds = $eligiblePositions->pluck('id');

        $bentrokCounts = Application::whereIn('internship_position_id', $eligibleIds)
            ->whereIn('status', ['diterima', 'pending'])
            ->where(function ($q) use ($reqStart, $reqEnd) {
                $q->where('tanggal_mulai', '<=', $reqEnd)
                    ->where('tanggal_selesai', '>=', $reqStart);
            })
            ->select('internship_position_id', DB::raw('count(*) as total'))
            ->groupBy('internship_position_id')
            ->pluck('total', 'internship_position_id');

        $availablePositions = [];
        foreach ($eligiblePositions as $position) {
            $kapasitasMaksimal = $position->kuota;

            if (($bentrokCounts[$position->id] ?? 0) < $kapasitasMaksimal) {
                $availablePositions[] = $position;
            }
        }

        if (empty($availablePositions)) {
            return redirect()->back()->with('error', 'Maaf, semua kuota instansi yang sesuai dengan jurusan Anda sudah penuh untuk periode tersebut.');
        }

        $instansiIds = collect($availablePositions)->pluck('instansi_id')->unique()->values();

        $instansiInternsCounts = Application::whereIn('applications.status', ['diterima', 'pending'])
            ->join('internship_positions', 'applications.internship_position_id', '=', 'internship_positions.id')
            ->whereIn('internship_positions.instansi_id', $instansiIds)
            ->select('internship_positions.instansi_id', DB::raw('count(*) as total'))
            ->groupBy('internship_positions.instansi_id')
            ->pluck('total', 'instansi_id');

        $availablePositions = array_map(function ($position) use ($instansiInternsCounts) {
            return [
                'position' => $position,
                'instansi_interns_count' => $instansiInternsCounts[$position->instansi_id] ?? 0,
            ];
        }, $availablePositions);

        usort($availablePositions, function ($a, $b) {
            return $a['instansi_interns_count'] <=> $b['instansi_interns_count'];
        });

        $selectedPosition = $availablePositions[0]['position'];

        $suratPath = $request->file('surat')->store('documents/surat', 'private');

        try {
            $status = DB::transaction(function () use ($selectedPosition, $user, $reqStart, $reqEnd, $suratPath, $request) {
                User::where('id', $user->id)->lockForUpdate()->first();

                $activeApplicationsCount = Application::where('user_id', $user->id)
                    ->whereIn('status', ['pending', 'menunggu', 'diterima'])
                    ->count();

                if ($activeApplicationsCount >= 2) {
                    throw new \RuntimeException('Peringatan: Anda telah mencapai batas maksimal 2 lamaran aktif bersamaan (pending/menunggu/diterima). Batalkan lamaran sebelumnya terlebih dahulu.');
                }

                $existingApp = Application::where('user_id', $user->id)
                    ->where('internship_position_id', $selectedPosition->id)
                    ->whereIn('status', ['pending', 'menunggu', 'diterima'])
                    ->exists();

                if ($existingApp) {
                    throw new \RuntimeException('Anda sudah memiliki lamaran aktif pada posisi yang terpilih.');
                }

                $position = InternshipPosition::where('id', $selectedPosition->id)->lockForUpdate()->firstOrFail();

                if ($position->status !== 'buka' || $position->kuota <= 0) {
                    throw new \RuntimeException('Posisi terpilih baru saja ditutup. Silakan ajukan penempatan otomatis kembali.');
                }

                $kapasitasMaksimal = $position->kuota;

                $conflictingAppsCount = Application::where('internship_position_id', $position->id)
                    ->whereIn('status', ['diterima', 'pending'])
                    ->where(function ($q) use ($reqStart, $reqEnd) {
                        $q->where('tanggal_mulai', '<=', $reqEnd)
                            ->where('tanggal_selesai', '>=', $reqStart);
                    })
                    ->count();

                $instansi = $position->instansi()->lockForUpdate()->first();
                $instansiFull = false;
                if ($instansi && $instansi->max_total_quota > 0) {
                    $instansiActiveCount = Application::whereHas('position', fn ($q) => $q->where('instansi_id', $instansi->id))
                        ->whereIn('status', ['diterima', 'pending'])
                        ->where(function ($q) use ($reqStart, $reqEnd) {
                            $q->where('tanggal_mulai', '<=', $reqEnd)
                                ->where('tanggal_selesai', '>=', $reqStart);
                        })
                        ->count();
                    if ($instansiActiveCount >= $instansi->max_total_quota) {
                        $instansiFull = true;
                    }
                }

                $status = 'pending';
                if ($conflictingAppsCount >= $kapasitasMaksimal || $instansiFull) {
                    $status = 'menunggu';
                }

                $app = Application::create([
                    'user_id' => $user->id,
                    'internship_position_id' => $position->id,
                    'letter_number' => $request->letter_number ?? null,
                    'cv_path' => '-',
                    'surat_pengantar_path' => $suratPath,
                    'status' => $status,
                    'tanggal_mulai' => $reqStart,
                    'tanggal_selesai' => $reqEnd,
                    'is_automatic_placement' => true,
                ]);

                $event = $status === 'menunggu'
                    ? ApplicationTimeline::EVENT_WAITING_LIST
                    : ApplicationTimeline::EVENT_SUBMITTED;
                $app->recordTimeline($event, null, $status, ['letter_number' => $request->letter_number ?? null, 'is_automatic' => true], $user->id);

                return $status;
            });
        } catch (\RuntimeException $e) {
            if (Storage::disk('private')->exists($suratPath)) {
                Storage::disk('private')->delete($suratPath);
            }

            return redirect()->route('peserta.dashboard')->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            if (Storage::disk('private')->exists($suratPath)) {
                Storage::disk('private')->delete($suratPath);
            }

            throw $e;
        }

        $msg = $status === 'menunggu'
            ? 'Pendaftaran berhasil! Anda masuk daftar tunggu di '.$selectedPosition->instansi->nama_dinas.' karena kuota terisi.'
            : 'Pendaftaran berhasil! Anda telah otomatis ditempatkan di '.$selectedPosition->instansi->nama_dinas.'.';

        return redirect()->route('peserta.dashboard')->with('success', $msg);
    }

    public function submitSaran(Request $request, $id)
    {
        $app = Application::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'saran_peserta' => 'required|string',
        ]);

        $app->update([
            'saran_peserta' => $request->saran_peserta,
        ]);

        return back()->with('success', 'Terima kasih, saran dan evaluasi Anda telah disimpan secara anonim untuk admin instansi.');
    }
}
