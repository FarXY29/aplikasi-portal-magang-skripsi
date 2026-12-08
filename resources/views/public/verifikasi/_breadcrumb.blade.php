<!-- Breadcrumb & Quick Actions -->
<div class="mb-6 flex items-center justify-between gap-3">
    <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 dark:text-gray-300">
        <a href="{{ route('home') }}" class="hover:text-teal-600 dark:hover:text-teal-400 transition flex items-center gap-1.5">
            <i class="fas fa-home text-xs text-slate-400 dark:text-gray-500"></i>
            <span>Beranda</span>
        </a>
        <span class="text-slate-300 dark:text-gray-600">/</span>
        <a href="{{ route('qr.scanner') }}" class="hover:text-teal-600 dark:hover:text-teal-400 transition">Scan QR</a>
        <span class="text-slate-300 dark:text-gray-600">/</span>
        <span class="text-teal-600 dark:text-teal-400 font-extrabold">{{ $currentLabel }}</span>
    </nav>

    <a href="{{ route('qr.scanner') }}" class="inline-flex items-center gap-1.5 min-h-[44px] px-4 py-2 rounded-xl bg-white dark:bg-gray-800 border border-slate-200 dark:border-gray-700 text-slate-600 dark:text-gray-300 hover:text-teal-600 dark:hover:text-teal-400 hover:border-teal-400 text-xs font-bold shadow-2xs transition">
        <i class="fas fa-qrcode text-teal-600 dark:text-teal-400 text-xs"></i>
        <span>Pindai Ulang</span>
    </a>
</div>
