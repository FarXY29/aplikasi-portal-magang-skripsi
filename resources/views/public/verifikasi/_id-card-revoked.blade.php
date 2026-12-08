<!-- STATE 2: KARTU TIDAK BERLAKU / DIBATALKAN / DIKELUARKAN -->
<div class="bg-gradient-to-b from-rose-600/20 via-rose-500/10 to-transparent dark:from-rose-950/40 p-8 text-center border-b border-rose-200 dark:border-rose-900/50">
    <div class="w-20 h-20 rounded-3xl bg-rose-600 text-white flex items-center justify-center mx-auto mb-4 shadow-lg shadow-rose-600/30">
        <i class="fas fa-user-slash text-3xl"></i>
    </div>
    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-rose-600 text-white text-[10px] font-black uppercase tracking-widest mb-2 shadow-xs">
        Tidak Berlaku
    </span>
    <h1 class="text-2xl sm:text-3xl font-black text-rose-700 dark:text-rose-400 font-display">
        ID Card Tidak Berlaku
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-gray-300 mt-2 max-w-sm mx-auto leading-relaxed font-semibold">
        Status kepesertaan magang ini telah <strong>{{ $v['status_upper'] }}</strong> sehingga kartu pengenal ini tidak dapat digunakan.
    </p>
</div>

<div class="p-6 sm:p-8 space-y-6">
    <!-- Participant Identity Preview -->
    <div class="p-5 rounded-2xl bg-slate-50 dark:bg-gray-900/80 border border-slate-200/80 dark:border-gray-700/80 flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-slate-200 dark:bg-gray-800 text-slate-400 flex items-center justify-center overflow-hidden shrink-0 border border-slate-300 dark:border-gray-700">
            @if($v['photo_url'])
                <img src="{{ $v['photo_url'] }}" class="w-full h-full object-cover grayscale opacity-75" alt="{{ $v['participant_name'] }}">
            @else
                <i class="fas fa-user text-xl"></i>
            @endif
        </div>
        <div class="space-y-0.5">
            <h3 class="text-base font-black text-slate-800 dark:text-gray-100 line-through">{{ $v['participant_name'] }}</h3>
            <p class="text-xs text-slate-600 dark:text-gray-300 font-medium">{{ $v['asal_instansi'] }}</p>
            <span class="inline-block text-[10px] font-mono text-rose-600 dark:text-rose-400 font-bold">Status: {{ $v['status_label'] }}</span>
        </div>
    </div>

    <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900/50 text-center text-xs text-rose-800 dark:text-rose-300">
        <i class="fas fa-triangle-exclamation mr-1"></i>
        Peringatan: Pemilik kartu ini sudah tidak memiliki hak akses kerja maupun kegiatan kedinasan di lingkungan Pemerintah Kota Banjarmasin.
    </div>
</div>
