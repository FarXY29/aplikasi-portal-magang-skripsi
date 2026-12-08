<!-- Header Card -->
<div class="p-6 sm:p-8 border-b border-slate-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/40">
    <div class="flex flex-col sm:flex-row items-start gap-5">
        <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-600 text-white flex items-center justify-center font-black text-2xl shadow-lg shadow-teal-500/20 shrink-0">
            {{ $detail['initials'] }}
        </div>
        <div class="min-w-0 flex-grow space-y-2">
            <div class="flex flex-wrap items-center gap-2">
                @if($detail['is_open'])
                    <span class="inline-flex items-center gap-1.5 bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/60 text-[10px] px-2.5 py-1 rounded-lg font-black uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400"></span>
                        Buka
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-300 border border-rose-200/60 dark:border-rose-800/60 text-[10px] px-2.5 py-1 rounded-lg font-black uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 dark:bg-rose-400"></span>
                        Tutup
                    </span>
                @endif

                @if($detail['category_name'] !== '')
                    <span class="inline-flex items-center gap-1 bg-teal-50 dark:bg-teal-950/60 text-teal-700 dark:text-teal-300 border border-teal-200/60 dark:border-teal-800/60 text-[10px] px-2.5 py-1 rounded-lg font-bold">
                        <i class="fas fa-layer-group text-[9px]"></i>
                        <span>{{ $detail['category_name'] }}</span>
                    </span>
                @endif

                @if($detail['is_low_quota'])
                    <span class="inline-flex items-center gap-1 bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-300 border border-rose-200/60 dark:border-rose-800/60 text-[10px] px-2.5 py-1 rounded-lg font-black uppercase tracking-wider">
                        <i class="fas fa-circle-exclamation text-[9px]"></i> Sisa {{ $detail['kuota'] }} Kursi
                    </span>
                @endif
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-800 dark:text-gray-100 leading-tight">
                {{ $detail['judul_posisi'] }}
            </h1>
            <p class="text-sm font-bold text-teal-700 dark:text-teal-400 flex items-center gap-2">
                <i class="fas fa-building text-xs"></i>
                <span>{{ $detail['instansi']['nama_dinas'] ?? 'Instansi Tidak Diketahui' }}</span>
            </p>
            @if(!empty($detail['instansi']['alamat']))
                <p class="text-xs text-slate-600 dark:text-gray-300 flex items-start gap-2 pt-1 leading-relaxed font-medium">
                    <i class="fas fa-map-marker-alt text-rose-500 shrink-0 mt-0.5"></i>
                    <span>{{ $detail['instansi']['alamat'] }}</span>
                </p>
            @endif
        </div>
    </div>
</div>

<!-- Quick Info Grid -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-6 sm:p-8 bg-white dark:bg-gray-800 border-b border-slate-100 dark:border-gray-700/60">
    <div class="bg-slate-50 dark:bg-gray-900/60 border border-slate-100 dark:border-gray-700/80 rounded-2xl p-4 flex flex-col justify-between shadow-2xs">
        <span class="text-[9px] font-extrabold text-slate-600 dark:text-gray-300 uppercase tracking-widest">Kapasitas Kursi</span>
        <span class="text-xs sm:text-sm font-bold text-slate-800 dark:text-gray-100 mt-1.5 flex items-center gap-1.5">
            <i class="fas fa-users text-teal-700 dark:text-teal-400 text-xs"></i>
            <span>{{ $detail['kuota'] }} Posisi</span>
        </span>
    </div>

    <div class="bg-slate-50 dark:bg-gray-900/60 border border-slate-100 dark:border-gray-700/80 rounded-2xl p-4 flex flex-col justify-between shadow-2xs">
        <span class="text-[9px] font-extrabold text-slate-600 dark:text-gray-300 uppercase tracking-widest">Kualifikasi</span>
        <span class="text-xs sm:text-sm font-bold text-slate-800 dark:text-gray-100 mt-1.5 truncate flex items-center gap-1.5" title="{{ $detail['req_label'] }}">
            <i class="fas fa-graduation-cap text-teal-700 dark:text-teal-400 text-xs"></i>
            <span class="truncate">{{ $detail['req_label'] }}</span>
        </span>
    </div>

    <div class="bg-slate-50 dark:bg-gray-900/60 border border-slate-100 dark:border-gray-700/80 rounded-2xl p-4 flex flex-col justify-between shadow-2xs">
        <span class="text-[9px] font-extrabold text-slate-600 dark:text-gray-300 uppercase tracking-widest">Batas Pendaftaran</span>
        <span class="text-xs sm:text-sm font-bold text-slate-800 dark:text-gray-100 mt-1.5 flex items-center gap-1.5 truncate" title="{{ $detail['batas_daftar_full'] }}">
            <i class="fas fa-calendar-alt text-teal-700 dark:text-teal-400 text-xs"></i>
            <span class="truncate">{{ $detail['batas_daftar_short'] }}</span>
        </span>
    </div>

    <div class="bg-slate-50 dark:bg-gray-900/60 border border-slate-100 dark:border-gray-700/80 rounded-2xl p-4 flex flex-col justify-between shadow-2xs">
        <span class="text-[9px] font-extrabold text-slate-600 dark:text-gray-300 uppercase tracking-widest">Status Lowongan</span>
        <span class="text-xs sm:text-sm font-bold {{ $detail['is_open'] ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }} mt-1.5 flex items-center gap-1.5">
            <span class="w-1.5 h-1.5 rounded-full {{ $detail['is_open'] ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
            {{ $detail['is_open'] ? 'Buka' : 'Tutup' }}
        </span>
    </div>
</div>
