<div class="flex-1 w-full max-w-md flex flex-col items-center">
    <div id="qr-card" class="w-full bg-slate-900 rounded-3xl p-6 sm:p-8 border border-teal-500/30 qr-card-glow text-center relative overflow-hidden">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-teal-950/80 border border-teal-500/40 text-teal-300 text-xs font-extrabold tracking-wide mb-5">
            <i class="fas fa-arrows-rotate animate-spin text-[10px]" aria-hidden="true"></i>
            <span>Dynamic QR Presensi Kantor</span>
        </div>

        <div id="qr-offline-banner" class="hidden mb-4 px-3.5 py-2.5 rounded-xl bg-amber-500/15 border border-amber-500/40 text-amber-200 text-xs font-semibold flex items-center justify-center gap-2" role="alert" aria-live="assertive">
            <i class="fas fa-wifi text-amber-400 shrink-0" aria-hidden="true"></i>
            <span id="qr-offline-message">Koneksi terputus. Menghubungkan ulang secara otomatis...</span>
        </div>

        <div class="relative bg-white p-4 sm:p-5 rounded-2xl shadow-inner mx-auto w-fit max-w-full flex items-center justify-center min-h-[300px] sm:min-h-[340px] overflow-hidden">
            <div id="qr-svg-container" class="transition-opacity duration-300 flex items-center justify-center" aria-label="Kode QR presensi dinamis">
                {!! $qrSvg !!}
            </div>
        </div>

        <div class="mt-6 space-y-2">
            <div class="flex items-center justify-between text-xs font-bold text-slate-300 px-1">
                <span class="flex items-center gap-1.5">
                    <i class="fas fa-stopwatch text-teal-400" aria-hidden="true"></i> Rotasi Kode Baru
                </span>
                <span class="font-mono text-teal-300 text-sm" aria-live="off">
                    <span id="countdown-sec">{{ $kiosk['remaining_seconds'] }}</span>s
                </span>
            </div>

            <div class="w-full bg-slate-800 rounded-full h-2.5 overflow-hidden p-0.5 border border-slate-700" role="progressbar" aria-label="Waktu tersisa rotasi QR" aria-valuemin="0" aria-valuemax="{{ $kiosk['interval'] }}" aria-valuenow="{{ $kiosk['remaining_seconds'] }}">
                <div id="progress-bar" class="bg-gradient-to-r from-teal-500 to-emerald-400 h-full rounded-full transition-all duration-1000 ease-linear" style="width: {{ $kiosk['progress_percent'] }}%;"></div>
            </div>
        </div>

        <p class="text-[11px] text-slate-400 font-medium mt-4">
            Kode berputar otomatis setiap {{ $kiosk['interval'] }} detik untuk menjamin validitas kehadiran fisik.
        </p>
    </div>
</div>
