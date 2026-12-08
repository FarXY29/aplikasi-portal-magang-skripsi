<!-- STATE: DATA TIDAK DITEMUKAN -->
<div class="bg-gradient-to-b from-rose-500/15 via-transparent to-transparent dark:from-rose-950/30 p-8 text-center border-b border-rose-100 dark:border-rose-900/40">
    <div class="w-20 h-20 rounded-3xl bg-rose-500/10 border border-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center mx-auto mb-4 shadow-inner">
        <i class="fas {{ $icon }} text-4xl"></i>
    </div>
    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-rose-100 dark:bg-rose-950/80 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-[10px] font-black uppercase tracking-widest mb-2">
        Verifikasi Gagal
    </span>
    <h1 class="text-2xl sm:text-3xl font-black text-slate-800 dark:text-gray-100 font-display">
        {{ $title }}
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-gray-300 mt-2 max-w-sm mx-auto leading-relaxed">
        {{ $subtitle }}
    </p>
</div>

<div class="p-6 sm:p-8 space-y-6 text-center">
    @if(!empty($searchedToken))
        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-gray-900 border border-slate-200/70 dark:border-gray-800 text-left">
            <span class="block text-[10px] font-extrabold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1">{{ $tokenLabel }}</span>
            <span class="font-mono text-xs font-bold text-slate-700 dark:text-slate-300 break-all select-all">{{ $searchedToken }}</span>
        </div>
    @endif

    <div class="space-y-3">
        <p class="text-xs text-slate-600 dark:text-gray-300 leading-relaxed max-w-md mx-auto">
            {{ $helperText }}
        </p>

        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
            <a href="{{ route('qr.scanner') }}" class="bg-teal-700 hover:bg-teal-800 text-white font-extrabold px-6 py-3 rounded-2xl text-xs uppercase tracking-wider shadow-md hover:shadow-lg transition flex items-center gap-2">
                <i class="fas fa-camera text-xs"></i>
                <span>Coba Pindai Ulang</span>
            </a>
            <a href="{{ route('home') }}" class="bg-slate-100 hover:bg-slate-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-slate-700 dark:text-gray-200 font-bold px-6 py-3 rounded-2xl text-xs uppercase tracking-wider transition">
                Beranda
            </a>
        </div>
    </div>
</div>
