<x-app-layout>
    @push('head')
        <meta name="turbo-cache-control" content="no-cache">
    @endpush
    @push('styles')
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet">
        <style>
            .custom-scrollbar::-webkit-scrollbar { width: 5px; height: 5px; }
            .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
            .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
            .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #475569; }

            .period-btn.active {
                background-color: #14b8a6;
                color: #ffffff;
                box-shadow: 0 2px 8px rgba(20,184,166,0.3);
                border: 1px solid #0d9488;
            }
            .dark .period-btn.active {
                background-color: #1e293b;
                color: #ffffff;
                box-shadow: 0 2px 8px rgba(0,0,0,0.3);
                border: 1px solid #334155;
            }
        </style>
    @endpush

    <div class="space-y-5 md:space-y-6 font-[Inter] py-2 bg-gray-50 dark:bg-[#0f172a] text-slate-900 dark:text-slate-100 min-h-screen">

        {{-- ══════════════════════════════════════════════════════════ --}}
        {{-- HERO WELCOME BANNER WITH PERIOD FILTERS & AUTO-REFRESH --}}
        {{-- ══════════════════════════════════════════════════════════ --}}
        <div class="relative overflow-hidden rounded-3xl bg-white dark:bg-[#161f33] text-slate-900 dark:text-white shadow-xl border border-slate-200 dark:border-slate-800/40 p-6 md:p-7">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                
                {{-- Left: User Info --}}
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-teal-100 dark:bg-teal-500/20 border border-teal-200 dark:border-teal-500/30 text-teal-600 dark:text-teal-400 flex items-center justify-center text-xl shrink-0 shadow-inner">
                        <i class="fas fa-building-user"></i>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-black text-slate-900 dark:text-white tracking-tight">
                            Selamat Datang, Admin {{ $instansi->nama_dinas }}! 👋
                        </h1>
                        <p class="text-xs md:text-sm text-gray-500 dark:text-slate-400 font-semibold mt-1">
                            <span id="current-period-display">{{ now()->translatedFormat('l, d F Y') }} • {{ $periodText }}</span>
                        </p>
                    </div>
                </div>

                {{-- Right: Period Filter Bar + Refresh Button --}}
                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex items-center bg-gray-100 dark:bg-[#0f172a] p-1.5 rounded-2xl border border-slate-200 dark:border-slate-800/60 shadow-inner">
                        <button type="button" data-period="hari_ini" class="period-btn px-3.5 py-1.5 rounded-xl text-xs font-bold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition {{ $period === 'hari_ini' ? 'active' : '' }}">
                            Hari Ini
                        </button>
                        <button type="button" data-period="7_hari" class="period-btn px-3.5 py-1.5 rounded-xl text-xs font-bold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition {{ $period === '7_hari' ? 'active' : '' }}">
                            7 Hari
                        </button>
                        <button type="button" data-period="30_hari" class="period-btn px-3.5 py-1.5 rounded-xl text-xs font-bold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition {{ $period === '30_hari' ? 'active' : '' }}">
                            30 Hari
                        </button>
                        <button type="button" data-period="semester" class="period-btn px-3.5 py-1.5 rounded-xl text-xs font-bold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition {{ $period === 'semester' ? 'active' : '' }}">
                            Semester
                        </button>
                        <button type="button" data-period="tahun" class="period-btn px-3.5 py-1.5 rounded-xl text-xs font-bold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition {{ $period === 'tahun' ? 'active' : '' }}">
                            Tahun
                        </button>
                    </div>

                    {{-- Manual & Auto Refresh Button --}}
                    <button id="refresh-btn" type="button" class="inline-flex items-center gap-2 px-4 py-2 bg-teal-500 hover:bg-teal-400 active:scale-95 text-slate-950 font-black text-xs rounded-2xl shadow-lg shadow-teal-500/20 transition-all">
                        <i id="refresh-icon" class="fas fa-sync-alt text-xs"></i>
                        <span>Refresh (<span id="countdown-timer">60</span>s)</span>
                    </button>
                </div>

            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════ --}}
        {{-- STATS GRID (6 CARDS) --}}
        {{-- ══════════════════════════════════════════════════════════ --}}
        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3 md:gap-4">
            {{-- Card 1: Lowongan --}}
            <a href="{{ route('dinas.lowongan.index') }}" class="group block relative overflow-hidden rounded-2xl md:rounded-3xl border border-slate-200 dark:border-slate-800/40 bg-white dark:bg-[#161f33] p-4 md:p-5 shadow-lg transition-all duration-300 hover:-translate-y-1 hover:border-teal-500/40 hover:shadow-teal-500/10">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-[10px] md:text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 truncate" title="Lowongan">LOWONGAN</p>
                        <h3 id="stat-lowongan" class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ number_format($totalLowongan) }}</h3>
                        <p class="mt-1 text-[10px] md:text-xs font-semibold text-slate-500 dark:text-slate-400">Posisi magang</p>
                    </div>
                    <div class="flex h-10 w-10 md:h-12 md:w-12 shrink-0 items-center justify-center rounded-xl bg-teal-500 text-white shadow-md shadow-teal-500/30 transition-transform duration-300 group-hover:scale-110">
                        <i class="fas fa-briefcase text-base md:text-lg"></i>
                    </div>
                </div>
            </a>

            {{-- Card 2: Pembimbing --}}
            <a href="{{ route('dinas.pembimbing_lapangan.index') }}" class="group block relative overflow-hidden rounded-2xl md:rounded-3xl border border-slate-200 dark:border-slate-800/40 bg-white dark:bg-[#161f33] p-4 md:p-5 shadow-lg transition-all duration-300 hover:-translate-y-1 hover:border-blue-500/40 hover:shadow-blue-500/10">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-[10px] md:text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 truncate" title="Pembimbing">PEMBIMBING</p>
                        <h3 id="stat-pembimbing" class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ number_format($totalPembimbing) }}</h3>
                        <p class="mt-1 text-[10px] md:text-xs font-semibold text-slate-500 dark:text-slate-400">Pembimbing lapangan</p>
                    </div>
                    <div class="flex h-10 w-10 md:h-12 md:w-12 shrink-0 items-center justify-center rounded-xl bg-blue-500 text-white shadow-md shadow-blue-500/30 transition-transform duration-300 group-hover:scale-110">
                        <i class="fas fa-user-tie text-base md:text-lg"></i>
                    </div>
                </div>
            </a>

            {{-- Card 3: Pendaftar --}}
            <a href="{{ route('dinas.pelamar') }}" class="group block relative overflow-hidden rounded-2xl md:rounded-3xl border border-slate-200 dark:border-slate-800/40 bg-white dark:bg-[#161f33] p-4 md:p-5 shadow-lg transition-all duration-300 hover:-translate-y-1 hover:border-purple-500/40 hover:shadow-purple-500/10">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-[10px] md:text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 truncate" title="Pendaftar">PENDAFTAR</p>
                        <h3 id="stat-pendaftar" class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ number_format($totalApplications) }}</h3>
                        <p class="stat-period-subtitle mt-1 text-[10px] md:text-xs font-semibold text-slate-500 dark:text-slate-400">{{ $periodText }}</p>
                    </div>
                    <div class="flex h-10 w-10 md:h-12 md:w-12 shrink-0 items-center justify-center rounded-xl bg-purple-500 text-white shadow-md shadow-purple-500/30 transition-transform duration-300 group-hover:scale-110">
                        <i class="fas fa-file-signature text-base md:text-lg"></i>
                    </div>
                </div>
                <div class="mt-3 inline-flex items-center gap-1 rounded-full bg-purple-50 dark:bg-purple-500/15 px-2 py-0.5 text-[9px] md:text-[10px] font-black text-purple-600 dark:text-purple-400 border border-purple-200 dark:border-purple-500/30">
                    <i class="fas fa-inbox text-[9px]"></i> Total Masuk
                </div>
            </a>

            {{-- Card 4: Aktif --}}
            <a href="{{ route('dinas.peserta.index') }}" class="group block relative overflow-hidden rounded-2xl md:rounded-3xl border border-slate-200 dark:border-slate-800/40 bg-white dark:bg-[#161f33] p-4 md:p-5 shadow-lg transition-all duration-300 hover:-translate-y-1 hover:border-emerald-500/40 hover:shadow-emerald-500/10">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-[10px] md:text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">AKTIF</p>
                        <h3 id="stat-aktif" class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ number_format($activeInterns) }}</h3>
                        <p class="stat-period-subtitle mt-1 text-[10px] md:text-xs font-semibold text-slate-500 dark:text-slate-400">{{ $periodText }}</p>
                    </div>
                    <div class="flex h-10 w-10 md:h-12 md:w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-white shadow-md shadow-emerald-500/30 transition-transform duration-300 group-hover:scale-110">
                        <i class="fas fa-user-check text-base md:text-lg"></i>
                    </div>
                </div>
                <div class="mt-3 inline-flex items-center gap-1 rounded-full bg-emerald-50 dark:bg-emerald-500/15 px-2 py-0.5 text-[9px] md:text-[10px] font-black text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/30">
                    <i class="fas fa-user-clock text-[9px]"></i> Sedang Berjalan
                </div>
            </a>

            {{-- Card 5: Selesai --}}
            <a href="{{ route('dinas.peserta.index') }}" class="group block relative overflow-hidden rounded-2xl md:rounded-3xl border border-slate-200 dark:border-slate-800/40 bg-white dark:bg-[#161f33] p-4 md:p-5 shadow-lg transition-all duration-300 hover:-translate-y-1 hover:border-indigo-500/40 hover:shadow-indigo-500/10">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-[10px] md:text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">SELESAI</p>
                        <h3 id="stat-selesai" class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ number_format($completedInterns) }}</h3>
                        <p class="stat-period-subtitle mt-1 text-[10px] md:text-xs font-semibold text-slate-500 dark:text-slate-400">{{ $periodText }}</p>
                    </div>
                    <div class="flex h-10 w-10 md:h-12 md:w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-500 text-white shadow-md shadow-indigo-500/30 transition-transform duration-300 group-hover:scale-110">
                        <i class="fas fa-graduation-cap text-base md:text-lg"></i>
                    </div>
                </div>
                <div class="mt-3 inline-flex items-center gap-1 rounded-full bg-indigo-50 dark:bg-indigo-500/15 px-2 py-0.5 text-[9px] md:text-[10px] font-black text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-500/30">
                    <i class="fas fa-check-circle text-[9px]"></i> Alumni
                </div>
            </a>

            {{-- Card 6: Pending --}}
            <a href="{{ route('dinas.pelamar') }}" class="group block relative overflow-hidden rounded-2xl md:rounded-3xl border border-slate-200 dark:border-slate-800/40 bg-white dark:bg-[#161f33] p-4 md:p-5 shadow-lg transition-all duration-300 hover:-translate-y-1 hover:border-amber-500/40 hover:shadow-amber-500/10">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-[10px] md:text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">PENDING</p>
                        <h3 id="stat-pending" class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ number_format($pendingApplications) }}</h3>
                        <p class="stat-period-subtitle mt-1 text-[10px] md:text-xs font-semibold text-slate-500 dark:text-slate-400">{{ $periodText }}</p>
                    </div>
                    <div class="flex h-10 w-10 md:h-12 md:w-12 shrink-0 items-center justify-center rounded-xl bg-amber-500 text-white shadow-md shadow-amber-500/30 transition-transform duration-300 group-hover:scale-110">
                        <i class="fas fa-hourglass-half text-base md:text-lg"></i>
                    </div>
                </div>
                <div class="mt-3 inline-flex items-center gap-1 rounded-full bg-amber-50 dark:bg-amber-500/15 px-2 py-0.5 text-[9px] md:text-[10px] font-black text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-500/30">
                    <i class="fas fa-clock text-[9px]"></i> Perlu Review
                </div>
            </a>
        </div>

        {{-- Banner Fraud: Perlu Review (hanya bila ada attendance/attemit flagged di period) --}}
        @if(($flaggedAttendances ?? 0) > 0 || ($flaggedAttempts ?? 0) > 0)
        @php $fraudUrl = Route::has('dinas.monitoring.fraud') ? route('dinas.monitoring.fraud') : '#'; @endphp
        <a href="{{ $fraudUrl }}" class="group block mt-4 md:mt-5 relative overflow-hidden rounded-2xl md:rounded-3xl border border-amber-300/60 dark:border-amber-600/40 bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-950/40 dark:to-orange-950/30 p-4 md:p-5 shadow-lg transition-all duration-300 hover:-translate-y-0.5 hover:shadow-amber-500/20">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="flex h-11 w-11 md:h-12 md:w-12 shrink-0 items-center justify-center rounded-xl bg-amber-500 text-white shadow-md shadow-amber-500/30 transition-transform duration-300 group-hover:scale-110">
                        <i class="fas fa-shield-alt text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] md:text-xs font-black uppercase tracking-wider text-amber-700 dark:text-amber-400">PERLU REVIEW</p>
                        <h3 class="mt-0.5 text-lg md:text-xl font-extrabold tracking-tight text-amber-900 dark:text-amber-200">
                            <span id="stat-flagged-attendance">{{ number_format($flaggedAttendances) }}</span> absensi ditandai
                        </h3>
                        <p class="mt-0.5 text-[10px] md:text-xs font-semibold text-amber-700/80 dark:text-amber-400/80">
                            <span id="stat-flagged-attempts">{{ number_format($flaggedAttempts) }}</span> attempt mencurigakan pada {{ $periodText }} — Klik untuk selidiki
                        </p>
                    </div>
                </div>
                <i class="fas fa-arrow-right text-amber-600 dark:text-amber-400 transition-transform duration-300 group-hover:translate-x-1"></i>
            </div>
        </a>
        @endif

        {{-- Quick Kiosk Banner --}}
        <div class="rounded-2xl md:rounded-3xl bg-gradient-to-r from-teal-900/90 to-slate-900 border border-teal-500/30 p-4 md:p-5 shadow-xl text-white flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5 min-w-0">
                <div class="w-11 h-11 rounded-2xl bg-teal-500/20 border border-teal-400/30 text-teal-300 flex items-center justify-center text-xl shrink-0 shadow-inner">
                    <i class="fas fa-qrcode"></i>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <h4 class="text-sm md:text-base font-extrabold tracking-tight text-white">Layar Kiosk Presensi Kantor</h4>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase {{ $instansi->qr_absensi_enabled ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-slate-700 text-slate-300' }}">
                            {{ $instansi->qr_absensi_enabled ? 'Wajib QR Aktif' : 'Mode GPS Standar' }}
                        </span>
                    </div>
                    <p class="text-xs text-teal-200/70 font-medium mt-0.5">Buka tampilan Kiosk di monitor/TV lobi kantor untuk rotasi Dynamic QR 30-detik.</p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 w-full sm:w-auto">
                <a href="{{ route('dinas.kiosk.presensi') }}" target="_blank" class="w-full sm:w-auto px-4 py-2.5 bg-teal-500 hover:bg-teal-400 text-slate-950 rounded-xl font-bold text-xs shadow-lg shadow-teal-500/20 transition flex items-center justify-center gap-2 active:scale-95">
                    <i class="fas fa-desktop"></i> Buka Layar Kiosk
                </a>
                <a href="{{ route('dinas.settings') }}" class="px-3.5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-bold text-xs border border-slate-700 transition flex items-center justify-center gap-1.5" title="Pengaturan QR">
                    <i class="fas fa-cog"></i>
                </a>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════ --}}
        {{-- MAIN CHARTS ROW (TREN PENDAFTARAN + STATUS LAMARAN) --}}
        {{-- ══════════════════════════════════════════════════════════ --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">
            
            {{-- Tren Pendaftaran Magang (2/3 width) --}}
            <div class="xl:col-span-2 bg-white dark:bg-[#161f33] rounded-3xl border border-slate-200 dark:border-slate-800/40 p-6 flex flex-col justify-between shadow-xl">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-teal-100 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400 border border-teal-200 dark:border-teal-500/30 flex items-center justify-center shadow-xs">
                                <i class="fas fa-chart-line text-base"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-black text-slate-900 dark:text-white">Tren Pendaftaran Magang</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Jumlah pendaftar per hari ke {{ $instansi->nama_dinas }}</p>
                            </div>
                        </div>
                        <span id="chart-period-badge" class="px-3 py-1 rounded-full text-[10px] font-black uppercase bg-teal-100 dark:bg-teal-500/20 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-500/30 tracking-wider">
                            {{ strtoupper($periodText) }}
                        </span>
                    </div>

                    <div class="relative w-full mt-4 min-h-[200px] sm:min-h-[280px]" style="height: 280px;">
                        <canvas id="trendChart"
                            data-labels="{{ json_encode($trendLabels) }}"
                            data-values="{{ json_encode($trendData) }}">
                        </canvas>
                    </div>
                </div>
            </div>

            {{-- Status Lamaran Donut Chart (1/3 width) --}}
            <div class="bg-white dark:bg-[#161f33] rounded-3xl border border-slate-200 dark:border-slate-800/40 p-6 flex flex-col justify-between shadow-xl">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-2xl bg-orange-100 dark:bg-orange-500/20 text-orange-600 dark:text-orange-400 border border-orange-200 dark:border-orange-500/30 flex items-center justify-center shadow-xs">
                            <i class="fas fa-chart-pie text-base"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-slate-900 dark:text-white">Status Lamaran</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Distribusi status pelamar di instansi ini</p>
                        </div>
                    </div>

                    <div class="relative flex items-center justify-center min-h-[180px] sm:min-h-[210px]" style="height: 210px;">
                        <canvas id="statusChart"
                            data-labels="{{ json_encode($statusLabels) }}"
                            data-values="{{ json_encode($statusData) }}">
                        </canvas>
                        <div id="status-empty-placeholder" class="hidden absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center pb-6">
                            <i class="fas fa-inbox text-slate-400 dark:text-slate-600 text-xl mb-1"></i>
                            <span class="text-xs font-bold text-slate-400 dark:text-slate-500">Belum ada data</span>
                        </div>
                    </div>
                </div>

                {{-- Lolos & Tolak Summary Cards at Bottom --}}
                <div class="grid grid-cols-2 gap-3 mt-4 pt-4 border-t border-slate-200 dark:border-slate-800/60">
                    <div class="bg-emerald-50 dark:bg-emerald-950/30 p-3 rounded-2xl border border-emerald-200 dark:border-emerald-900/40 text-center">
                        <span class="block text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">LOLOS</span>
                        <span id="lolos-percentage" class="text-xl font-black text-emerald-600 dark:text-emerald-400 mt-0.5 block">
                            {{ $lolosPercentage }}%
                        </span>
                    </div>
                    <div class="bg-red-50 dark:bg-red-950/30 p-3 rounded-2xl border border-red-200 dark:border-red-900/40 text-center">
                        <span class="block text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">TOLAK</span>
                        <span id="tolak-percentage" class="text-xl font-black text-red-600 dark:text-red-400 mt-0.5 block">
                            {{ $tolakPercentage }}%
                        </span>
                    </div>
                </div>
            </div>

        </div>

        {{-- ══════════════════════════════════════════════════════════ --}}
        {{-- DEMOGRAFI ASAL PESERTA & POSISI MAGANG TERBARU --}}
        {{-- ══════════════════════════════════════════════════════════ --}}
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">
            {{-- Demografi Asal Peserta --}}
            <div class="bg-white dark:bg-[#161f33] rounded-3xl border border-slate-200 dark:border-slate-800/40 p-6 shadow-xl flex flex-col justify-between">
                <div class="mb-4 pb-4 border-b border-slate-200 dark:border-slate-800/60 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-black text-slate-900 dark:text-white">Demografi Asal Peserta</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Sekolah / Perguruan Tinggi pengirim terbanyak</p>
                    </div>
                    <div class="w-8 h-8 rounded-xl bg-indigo-100 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center border border-indigo-200 dark:border-indigo-500/30">
                        <i class="fas fa-university text-xs"></i>
                    </div>
                </div>
                
                <div class="space-y-4">
                    @if(count($topInstansi) > 0)
                        @foreach($topInstansi as $index => $inst)
                        <div class="flex items-center justify-between group">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-900 flex items-center justify-center text-slate-500 dark:text-slate-400 font-bold text-xs border border-slate-200 dark:border-slate-800 shrink-0">
                                    {{ $index + 1 }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-bold text-slate-700 dark:text-slate-200 truncate cursor-help hover:text-teal-600 dark:hover:text-teal-400 transition" 
                                       title="{{ $inst->asal_instansi }}">
                                        {{ $inst->asal_instansi }}
                                    </p>
                                    <div class="w-full bg-slate-200 dark:bg-slate-900 rounded-full h-1.5 mt-1.5 overflow-hidden border border-slate-200 dark:border-slate-800">
                                        <div class="bg-teal-400 h-1.5 rounded-full" style="width: {{ min(($inst->total_peserta / $topInstansi[0]->total_peserta) * 100, 100) }}%"></div>
                                    </div>
                                </div>
                            </div>
                            <span class="text-xs font-black text-teal-700 dark:text-teal-300 bg-teal-50 dark:bg-teal-500/10 px-2.5 py-1 rounded-xl border border-teal-200 dark:border-teal-500/30 shrink-0 ml-3">
                                {{ $inst->total_peserta }} Peserta
                            </span>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-8 text-slate-500 dark:text-slate-400">
                            <i class="fas fa-university text-2xl text-slate-400 dark:text-slate-600 mb-2 block"></i>
                            <p class="text-xs font-bold">Belum ada data pendaftar.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Posisi Magang Terbaru --}}
            <div class="bg-white dark:bg-[#161f33] rounded-3xl border border-slate-200 dark:border-slate-800/40 p-6 shadow-xl">
                <div class="flex items-center justify-between mb-4 pb-4 border-b border-slate-200 dark:border-slate-800/60">
                    <div>
                        <h3 class="text-base font-black text-slate-900 dark:text-white">Posisi Magang Lowongan</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Daftar posisi magang aktif di instansi ini</p>
                    </div>
                    <a href="{{ route('dinas.lowongan.index') }}" class="text-[10px] text-teal-600 dark:text-teal-400 bg-teal-50 dark:bg-teal-500/10 px-2.5 py-1 rounded-lg font-black transition border border-teal-200 dark:border-teal-500/30">Kelola</a>
                </div>

                <div class="divide-y divide-slate-200 dark:divide-slate-800/60">
                    @forelse($recentPositions as $pos)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-teal-100 dark:bg-teal-500/10 border border-teal-200 dark:border-teal-500/20 text-teal-600 dark:text-teal-400 flex items-center justify-center font-bold text-xs shrink-0">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-700 dark:text-slate-200 truncate">{{ $pos->judul_posisi }}</p>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate mt-0.5 font-medium">
                                    Kuota: {{ $pos->kuota }} orang
                                </p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase {{ $pos->status == 'buka' ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/30' : 'bg-red-50 dark:bg-red-500/10 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-500/30' }}">
                            {{ $pos->status == 'buka' ? 'Aktif' : 'Non-Aktif' }}
                        </span>
                    </div>
                    @empty
                    <div class="text-center py-8 text-slate-500 dark:text-slate-400">
                        <i class="fas fa-briefcase text-2xl text-slate-400 dark:text-slate-600 mb-2 block"></i>
                        <p class="text-xs font-bold">Belum ada posisi magang.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    {{-- Chart.js & Realtime Refresh Script --}}
    <script>
        (function() {
            let currentPeriod = @js($period);
            let countdown = 60;
            let timerInterval = null;
            let refreshInFlight = false;
            let dashboardBootScheduled = false;
            const isDark = () => document.documentElement.classList.contains('dark');

            function loadChartJs() {
                if (typeof Chart !== 'undefined') {
                    return Promise.resolve(Chart);
                }

                if (window.dinasDashboardChartPromise) {
                    return window.dinasDashboardChartPromise;
                }

                if (window.SimagangVendor && window.SimagangVendor.chart) {
                    window.dinasDashboardChartPromise = window.SimagangVendor.chart();
                    return window.dinasDashboardChartPromise;
                }

                return Promise.reject(new Error('Vendor loader Chart.js tidak tersedia.'));
            }

            // 1. TREN PENDAFTARAN (LINE CHART)
            function initOrUpdateTrendChart(trendLabels, trendValues) {
                const canvasTrend = document.getElementById('trendChart');
                if (!canvasTrend) return;

                const ctx = canvasTrend.getContext('2d');
                const gradient = ctx.createLinearGradient(0, 0, 0, 260);
                gradient.addColorStop(0, 'rgba(20, 184, 166, 0.4)');
                gradient.addColorStop(1, 'rgba(20, 184, 166, 0.0)');

                if (window.dinasTrendChart) {
                    window.dinasTrendChart.data.labels = trendLabels;
                    window.dinasTrendChart.data.datasets[0].data = trendValues;
                    window.dinasTrendChart.update('none');
                    return;
                }

                window.dinasTrendChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: trendLabels,
                        datasets: [{
                            label: 'Pendaftar',
                            data: trendValues,
                            borderColor: '#14b8a6',
                            borderWidth: 3,
                            backgroundColor: gradient,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#2dd4bf',
                            pointBorderColor: '#0f172a',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                borderColor: '#334155',
                                borderWidth: 1,
                                titleFont: { family: 'Inter', size: 12, weight: 'bold' },
                                bodyFont: { family: 'Inter', size: 12 },
                                padding: 12,
                                cornerRadius: 10,
                                callbacks: {
                                    label: (context) => ` ${context.parsed.y} Pendaftar`
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                suggestedMax: 5,
                                grid: { color: 'rgba(51, 65, 85, 0.3)', borderDash: [4, 4] },
                                ticks: {
                                    precision: 0,
                                    stepSize: 1,
                                    color: '#94a3b8',
                                    font: { family: 'Inter', size: 10 }
                                }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { color: '#94a3b8', font: { family: 'Inter', size: 10 } }
                            }
                        }
                    }
                });
            }

            // 2. STATUS LAMARAN (DONUT CHART)
            function initOrUpdateStatusChart(statusLabels, statusValues) {
                const canvasStatus = document.getElementById('statusChart');
                if (!canvasStatus) return;

                const placeholderEl = document.getElementById('status-empty-placeholder');
                const totalApplicants = (statusValues || []).reduce((sum, val) => sum + Number(val || 0), 0);
                const isEmpty = totalApplicants === 0;

                if (placeholderEl) {
                    if (isEmpty) {
                        placeholderEl.classList.remove('hidden');
                    } else {
                        placeholderEl.classList.add('hidden');
                    }
                }

                const chartData = isEmpty ? [1] : statusValues;
                const chartColors = isEmpty 
                    ? [isDark() ? '#334155' : '#e2e8f0'] 
                    : ['#f59e0b', '#10b981', '#6366f1', '#ef4444'];
                const borderColor = isDark() ? '#161f33' : '#ffffff';

                if (window.dinasStatusChart) {
                    window.dinasStatusChart.data.labels = isEmpty ? ['Belum ada data'] : statusLabels;
                    window.dinasStatusChart.data.datasets[0].data = chartData;
                    window.dinasStatusChart.data.datasets[0].backgroundColor = chartColors;
                    window.dinasStatusChart.data.datasets[0].borderColor = borderColor;
                    window.dinasStatusChart.options.plugins.legend.display = !isEmpty;
                    window.dinasStatusChart.options.plugins.tooltip.enabled = !isEmpty;
                    window.dinasStatusChart.update('none');
                    return;
                }

                window.dinasStatusChart = new Chart(canvasStatus.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: isEmpty ? ['Belum ada data'] : statusLabels,
                        datasets: [{
                            data: chartData,
                            backgroundColor: chartColors,
                            borderWidth: 3,
                            borderColor: borderColor,
                            hoverOffset: isEmpty ? 0 : 6,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: !isEmpty,
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    boxWidth: 8,
                                    font: { family: 'Inter', size: 11, weight: '600' },
                                    padding: 14,
                                    color: '#94a3b8'
                                }
                            },
                            tooltip: {
                                enabled: !isEmpty,
                                backgroundColor: '#0f172a',
                                borderColor: '#334155',
                                borderWidth: 1,
                                padding: 12,
                                cornerRadius: 10,
                                callbacks: {
                                    label: (ctx) => ` ${ctx.label}: ${ctx.parsed} Orang`
                                }
                            }
                        },
                        cutout: '70%',
                        animation: { animateRotate: true, duration: 800 }
                    }
                });
            }

            function initCharts() {
                if (typeof Chart === 'undefined') {
                    console.warn('Chart.js belum siap; inisialisasi ditunda.');
                    return;
                }

                const canvasTrend = document.getElementById('trendChart');
                if (canvasTrend) {
                    try {
                        const trendLabels = JSON.parse(canvasTrend.dataset.labels || '[]');
                        const trendValues = JSON.parse(canvasTrend.dataset.values || '[]');
                        initOrUpdateTrendChart(trendLabels, trendValues);
                    } catch (e) {
                        console.error('Gagal inisialisasi trendChart:', e);
                    }
                }

                const canvasStatus = document.getElementById('statusChart');
                if (canvasStatus) {
                    try {
                        const statusLabels = JSON.parse(canvasStatus.dataset.labels || '[]');
                        const statusValues = JSON.parse(canvasStatus.dataset.values || '[]');
                        initOrUpdateStatusChart(statusLabels, statusValues);
                    } catch (e) {
                        console.error('Gagal inisialisasi statusChart:', e);
                    }
                }
            }

            // AJAX DATA FETCHER
            function fetchDashboardData(period, isManual = false) {
                if (refreshInFlight) return;
                refreshInFlight = true;

                const refreshIcon = document.getElementById('refresh-icon');
                if (refreshIcon) refreshIcon.classList.add('fa-spin');

                fetch(`{{ route('dinas.dashboard') }}?period=${period}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    // Update Stat Numbers
                    const elLowongan = document.getElementById('stat-lowongan');
                    const elPembimbing = document.getElementById('stat-pembimbing');
                    const elPendaftar = document.getElementById('stat-pendaftar');
                    const elAktif = document.getElementById('stat-aktif');
                    const elSelesai = document.getElementById('stat-selesai');
                    const elPending = document.getElementById('stat-pending');

                    if (elLowongan) elLowongan.textContent = data.totalLowongan;
                    if (elPembimbing) elPembimbing.textContent = data.totalPembimbing;
                    if (elPendaftar) elPendaftar.textContent = data.totalApplications;
                    if (elAktif) elAktif.textContent = data.activeInterns;
                    if (elSelesai) elSelesai.textContent = data.completedInterns;
                    if (elPending) elPending.textContent = data.pendingApplications;

                    // Update Fraud Banner (bila ada)
                    const elFlaggedAtt = document.getElementById('stat-flagged-attendance');
                    const elFlaggedAtt2 = document.getElementById('stat-flagged-attempts');
                    if (elFlaggedAtt) elFlaggedAtt.textContent = data.flaggedAttendances;
                    if (elFlaggedAtt2) elFlaggedAtt2.textContent = data.flaggedAttempts;

                    // Update Subtitles & Badges (server adalah source of truth)
                    const periodMap = {
                        'hari_ini': 'Hari Ini',
                        '7_hari': '7 Hari Terakhir',
                        '30_hari': '30 Hari Terakhir',
                        'semester': 'Semester Ini',
                        'tahun': 'Tahun Ini'
                    };
                    const pText = (data && data.periodText) ? data.periodText : (periodMap[period] || periodMap['30_hari']);

                    document.querySelectorAll('.stat-period-subtitle').forEach(el => {
                        el.textContent = pText;
                    });
                    const periodDisplay = document.getElementById('current-period-display');
                    if (periodDisplay) {
                        periodDisplay.textContent = `{{ now()->translatedFormat('l, d F Y') }} • ${pText}`;
                    }
                    const chartBadge = document.getElementById('chart-period-badge');
                    if (chartBadge) chartBadge.textContent = pText.toUpperCase();

                    // Update Summary Percentages
                    const lolosEl = document.getElementById('lolos-percentage');
                    const tolakEl = document.getElementById('tolak-percentage');
                    if (lolosEl) lolosEl.textContent = `${data.lolosPercentage}%`;
                    if (tolakEl) tolakEl.textContent = `${data.tolakPercentage}%`;

                    // Update Charts
                    initOrUpdateTrendChart(data.trendLabels, data.trendData);
                    initOrUpdateStatusChart(data.statusLabels, data.statusData);

                    // Reset Timer
                    countdown = 60;
                    const timerEl = document.getElementById('countdown-timer');
                    if (timerEl) timerEl.textContent = countdown;
                })
                .catch(err => {
                    console.error('Error fetching dashboard data:', err);
                    countdown = 60;
                })
                .finally(() => {
                    refreshInFlight = false;
                    if (refreshIcon) refreshIcon.classList.remove('fa-spin');
                });
            }

            // FILTER BUTTON EVENT LISTENERS (idempotent: berpagar dataset attribute)
            function setupEventListeners() {
                document.querySelectorAll('.period-btn').forEach(btn => {
                    if (btn.dataset.dashboardListener === 'true') return;
                    btn.dataset.dashboardListener = 'true';

                    btn.addEventListener('click', function() {
                        document.querySelectorAll('.period-btn').forEach(b => b.classList.remove('active'));
                        this.classList.add('active');
                        currentPeriod = this.dataset.period;
                        fetchDashboardData(currentPeriod, true);
                    });
                });

                const refreshBtn = document.getElementById('refresh-btn');
                if (refreshBtn && refreshBtn.dataset.dashboardListener !== 'true') {
                    refreshBtn.dataset.dashboardListener = 'true';
                    refreshBtn.addEventListener('click', function() {
                        fetchDashboardData(currentPeriod, true);
                    });
                }
            }

            // TIMER COUNTDOWN (60s AUTO REFRESH)
            function startAutoRefreshTimer() {
                if (timerInterval) clearInterval(timerInterval);
                timerInterval = setInterval(() => {
                    if (countdown > 0) {
                        countdown--;
                        const timerEl = document.getElementById('countdown-timer');
                        if (timerEl) timerEl.textContent = countdown;
                    }

                    if (countdown <= 0) {
                        fetchDashboardData(currentPeriod);
                    }
                }, 1000);
            }

            function bootDashboard() {
                if (dashboardBootScheduled) return;
                if (typeof Chart === 'undefined' && (!window.SimagangVendor || !window.SimagangVendor.chart)) {
                    return;
                }

                dashboardBootScheduled = true;

                loadChartJs()
                    .then(() => {
                        initCharts();
                        setupEventListeners();
                        startAutoRefreshTimer();
                    })
                    .catch((error) => {
                        dashboardBootScheduled = false;
                        console.warn('Dashboard tetap dimuat tanpa grafik:', error);
                        setupEventListeners();
                        startAutoRefreshTimer();
                    });
            }

            if (document.readyState !== 'loading') {
                bootDashboard();
            }
            document.addEventListener('DOMContentLoaded', bootDashboard);
            document.addEventListener('turbo:load', bootDashboard);

            document.addEventListener('turbo:before-cache', () => {
                dashboardBootScheduled = false;
                if (timerInterval) clearInterval(timerInterval);
                if (window.dinasTrendChart) { try { window.dinasTrendChart.destroy(); } catch(e) {} window.dinasTrendChart = null; }
                if (window.dinasStatusChart) { try { window.dinasStatusChart.destroy(); } catch(e) {} window.dinasStatusChart = null; }
            });
        })();
    </script>
</x-app-layout>