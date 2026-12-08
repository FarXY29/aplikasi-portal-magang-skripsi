<!-- STATE 3: MASA MAGANG TELAH SELESAI / BERAKHIR -->
<div class="bg-gradient-to-b from-sky-500/20 via-teal-500/10 to-transparent dark:from-sky-950/40 p-8 text-center border-b border-sky-100 dark:border-sky-900/40">
    <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-sky-500 to-teal-600 text-white flex items-center justify-center mx-auto mb-4 shadow-xl shadow-sky-500/30 border-2 border-sky-300/40">
        <i class="fas fa-user-graduate text-3xl"></i>
    </div>

    <span class="inline-flex items-center gap-1.5 px-4 py-1 rounded-full bg-sky-700 text-white text-[10px] font-black uppercase tracking-widest mb-2 shadow-xs">
        <i class="fas fa-check-circle text-xs"></i> Masa Magang Selesai
    </span>

    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white font-display">
        Periode Magang Berakhir
    </h1>
    <p class="text-xs sm:text-sm text-sky-800 dark:text-sky-300 mt-1 font-bold">
        Peserta Telah Menyelesaikan Program Magang
    </p>
</div>

<div class="p-6 sm:p-8 space-y-6">
    <!-- Participant Identity Block -->
    <div class="flex flex-col sm:flex-row items-center gap-5 p-5 rounded-2xl bg-slate-50 dark:bg-gray-900/60 border border-slate-200/70 dark:border-gray-700/70">
        <div class="w-20 h-20 rounded-2xl bg-white dark:bg-gray-800 shadow-md border-2 border-teal-500/30 overflow-hidden shrink-0 flex items-center justify-center">
            @if($v['photo_url'])
                <img src="{{ $v['photo_url'] }}" class="w-full h-full object-cover" alt="{{ $v['participant_name'] }}">
            @else
                <i class="fas fa-user text-3xl text-slate-400"></i>
            @endif
        </div>
        <div class="text-center sm:text-left space-y-1">
            <span class="text-[10px] font-extrabold text-teal-600 dark:text-teal-400 uppercase tracking-widest block">Alumni Peserta Magang</span>
            <h2 class="text-lg sm:text-xl font-black text-slate-800 dark:text-gray-100 font-display">{{ $v['participant_name'] }}</h2>
            <p class="text-xs font-semibold text-slate-600 dark:text-gray-300">{{ $v['asal_instansi_short'] }}</p>
            @if($v['masked_nik'])
                <span class="inline-block font-mono text-[10px] bg-white dark:bg-gray-800 text-slate-600 dark:text-slate-300 px-2 py-0.5 rounded border border-slate-200 dark:border-gray-700 font-bold">
                    NIK / NIM: {{ $v['masked_nik'] }}
                </span>
            @endif
        </div>
    </div>

    <!-- Details Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-gray-900/60 border border-slate-200/70 dark:border-gray-700/70 space-y-1">
            <span class="text-[10px] font-extrabold text-slate-600 dark:text-slate-300 uppercase tracking-wider block">Instansi Penempatan</span>
            <span class="font-bold text-slate-800 dark:text-gray-200 block">{{ $v['instansi_nama'] }}</span>
            <span class="text-[11px] text-slate-600 dark:text-gray-300 block">{{ $v['judul_posisi'] }}</span>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-gray-900/60 border border-slate-200/70 dark:border-gray-700/70 space-y-1">
            <span class="text-[10px] font-extrabold text-slate-600 dark:text-slate-300 uppercase tracking-wider block">Periode Magang</span>
            <span class="font-bold text-slate-800 dark:text-gray-200 block">{{ $v['periode_short'] }}</span>
        </div>
    </div>

    @if($v['has_active_certificate'] && $v['certificate_verify_url'])
        <!-- Certificate Redirect Banner -->
        <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <div class="space-y-0.5 text-center sm:text-left">
                <span class="font-black text-emerald-800 dark:text-emerald-300 block">Sertifikat Kelulusan Tersedia</span>
                <p class="text-[11px] text-emerald-700 dark:text-emerald-400">Nomor: {{ $v['certificate_number'] }}</p>
            </div>
            <a href="{{ $v['certificate_verify_url'] }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-extrabold text-xs uppercase tracking-wider shadow-sm transition">
                <i class="fas fa-award text-xs"></i>
                <span>Lihat Sertifikat</span>
            </a>
        </div>
    @endif

    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-gray-900 border border-slate-200/70 dark:border-gray-800 text-center text-xs text-slate-600 dark:text-gray-300">
        <i class="fas fa-info-circle mr-1 text-teal-600"></i> Kartu fisik ID Card ini berfungsi sebagai arsip tanda pengenal selama periode magang yang telah diselesaikan.
    </div>
</div>
