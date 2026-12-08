<!-- STATE 4: PESERTA SEDANG AKTIF MAGANG -->
<div class="bg-gradient-to-b from-teal-500/20 via-sky-500/10 to-transparent dark:from-teal-950/40 p-8 text-center border-b border-teal-100 dark:border-teal-900/40">
    <div class="w-20 h-20 rounded-3xl bg-teal-700 text-white flex items-center justify-center mx-auto mb-4 shadow-xl shadow-teal-600/30">
        <i class="fas fa-user-clock text-3xl"></i>
    </div>
    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-teal-600 text-white text-[10px] font-black uppercase tracking-widest mb-2 shadow-xs">
        Peserta Aktif
    </span>
    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white font-display">
        Peserta Sedang Magang
    </h1>
    <p class="text-xs sm:text-sm text-teal-800 dark:text-teal-300 mt-1 font-semibold">
        Terdaftar Resmi dalam Periode Aktif Pemkot Banjarmasin
    </p>
</div>

<div class="p-6 sm:p-8 space-y-6">
    <div class="text-center pb-6 border-b border-slate-100 dark:border-gray-700/80 space-y-1.5">
        <span class="text-[10px] font-extrabold text-teal-600 dark:text-teal-400 uppercase tracking-widest block">Identitas Peserta:</span>
        <h2 class="text-xl sm:text-2xl font-black text-slate-800 dark:text-gray-100 font-display">
            {{ $v['participant_name'] }}
        </h2>
        <p class="text-xs sm:text-sm font-semibold text-slate-600 dark:text-gray-300">
            {{ $v['asal_instansi'] }}
        </p>
    </div>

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

    <div class="p-4 rounded-2xl bg-sky-50 dark:bg-sky-950/30 border border-sky-200 dark:border-sky-900/50 text-center text-xs text-sky-800 dark:text-sky-300">
        <i class="fas fa-circle-info mr-1"></i>
        Sertifikat elektronik akan diterbitkan secara otomatis setelah peserta menyelesaikan periode magang dan dinilai oleh pembimbing lapangan.
    </div>
</div>
