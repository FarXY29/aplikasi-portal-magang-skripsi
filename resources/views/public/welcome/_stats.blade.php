<!-- Compact Portal Summary Strip -->
<section aria-label="Ringkasan Data Portal" class="relative z-20 -mt-10 sm:-mt-14 px-4 w-full">
    <div class="max-w-6xl mx-auto w-full">
        <div class="reveal bg-white dark:bg-gray-800 rounded-2xl shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-200/90 dark:border-gray-700 grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 lg:divide-x divide-slate-100 dark:divide-gray-700/80 overflow-hidden" style="--reveal-delay: 0ms" x-intersect.once="$el.classList.add('revealed')">
            <!-- Instansi Aktif -->
            <div class="p-4 sm:p-6 flex items-center gap-3.5 sm:gap-4 min-w-0">
                <div class="w-10 h-10 sm:w-11 sm:h-11 bg-teal-50 dark:bg-teal-950/50 rounded-xl flex items-center justify-center text-teal-700 dark:text-teal-400 shrink-0">
                    <i class="fas fa-building text-base sm:text-lg"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight truncate leading-none font-display mb-1" x-data="countUp({{ $totalInstansi }})" x-intersect.once="start()" x-text="display">{{ $totalInstansi }}</div>
                    <div class="text-slate-600 dark:text-slate-300 text-[11px] sm:text-xs font-bold uppercase tracking-wider truncate">Instansi Aktif</div>
                    <div class="text-[11px] text-slate-600 dark:text-slate-400 truncate mt-0.5">Dinas &amp; Kecamatan</div>
                </div>
            </div>

            <!-- Posisi Aktif -->
            <div class="p-4 sm:p-6 flex items-center gap-3.5 sm:gap-4 min-w-0">
                <div class="w-10 h-10 sm:w-11 sm:h-11 bg-emerald-50 dark:bg-emerald-950/50 rounded-xl flex items-center justify-center text-emerald-700 dark:text-emerald-400 shrink-0">
                    <i class="fas fa-briefcase text-base sm:text-lg"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight truncate leading-none font-display mb-1" x-data="countUp({{ $totalLowongan }})" x-intersect.once="start()" x-text="display">{{ $totalLowongan }}</div>
                    <div class="text-slate-600 dark:text-slate-300 text-[11px] sm:text-xs font-bold uppercase tracking-wider truncate">Posisi Aktif</div>
                    <div class="text-[11px] text-slate-600 dark:text-slate-400 truncate mt-0.5">Lowongan Terbuka</div>
                </div>
            </div>

            <!-- Alumni Magang -->
            <div class="p-4 sm:p-6 flex items-center gap-3.5 sm:gap-4 min-w-0">
                <div class="w-10 h-10 sm:w-11 sm:h-11 bg-amber-50 dark:bg-amber-950/50 rounded-xl flex items-center justify-center text-amber-700 dark:text-amber-400 shrink-0">
                    <i class="fas fa-user-graduate text-base sm:text-lg"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight truncate leading-none font-display mb-1" x-data="countUp({{ $totalAlumni }})" x-intersect.once="start()" x-text="display">{{ $totalAlumni }}</div>
                    <div class="text-slate-600 dark:text-slate-300 text-[11px] sm:text-xs font-bold uppercase tracking-wider truncate">Alumni Magang</div>
                    <div class="text-[11px] text-slate-600 dark:text-slate-400 truncate mt-0.5">Siswa &amp; Mahasiswa</div>
                </div>
            </div>

            <!-- Sertifikat Terbit -->
            <div class="p-4 sm:p-6 flex items-center gap-3.5 sm:gap-4 min-w-0">
                <div class="w-10 h-10 sm:w-11 sm:h-11 bg-indigo-50 dark:bg-indigo-950/50 rounded-xl flex items-center justify-center text-indigo-700 dark:text-indigo-400 shrink-0">
                    <i class="fas fa-qrcode text-base sm:text-lg"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight truncate leading-none font-display mb-1" x-data="countUp({{ $totalSertifikat ?? 0 }})" x-intersect.once="start()" x-text="display">{{ $totalSertifikat ?? 0 }}</div>
                    <div class="text-slate-600 dark:text-slate-300 text-[11px] sm:text-xs font-bold uppercase tracking-wider truncate">Sertifikat Terbit</div>
                    <div class="text-[11px] text-slate-600 dark:text-slate-400 truncate mt-0.5">Terverifikasi QR</div>
                </div>
            </div>
        </div>
    </div>
</section>
