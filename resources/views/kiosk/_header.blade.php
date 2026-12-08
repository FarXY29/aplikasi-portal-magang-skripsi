<header class="w-full bg-slate-900/80 backdrop-blur-md border-b border-slate-800 px-6 py-4">
    <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-teal-500/10 border border-teal-500/30 flex items-center justify-center text-teal-400 text-2xl shadow-inner" aria-hidden="true">
                <i class="fas fa-building-columns"></i>
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-[10px] font-black uppercase tracking-widest px-2.5 py-0.5 rounded-full bg-teal-500/20 text-teal-300 border border-teal-500/30">
                        Layar Presensi Kantor
                    </span>
                    <span id="kiosk-status-badge" class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-400" role="status" aria-live="polite">
                        <span id="kiosk-status-dot" class="w-2 h-2 rounded-full bg-emerald-400 animate-ping" aria-hidden="true"></span>
                        <span id="kiosk-status-text">Live Active</span>
                    </span>
                </div>
                <h1 class="text-lg md:text-xl font-extrabold text-white tracking-tight mt-0.5">
                    {{ $instansi->nama_dinas }}
                </h1>
            </div>
        </div>

        <div class="flex items-center gap-3">
            @if($kiosk['can_access_dashboard'] && $kiosk['dashboard_url'])
                <a href="{{ $kiosk['dashboard_url'] }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-bold transition flex items-center gap-2 border border-slate-700">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i> Dashboard
                </a>
            @endif
            <button type="button" id="btn-fullscreen" aria-pressed="false" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-500 text-white text-xs font-bold transition flex items-center gap-2 shadow-lg shadow-teal-900/30">
                <i class="fas fa-expand" id="icon-fullscreen" aria-hidden="true"></i>
                <span id="text-fullscreen">Layar Penuh</span>
            </button>
        </div>
    </div>
</header>
