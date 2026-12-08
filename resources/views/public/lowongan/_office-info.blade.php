<!-- Informasi Penempatan & Kantor -->
<div class="space-y-3">
    <h3 class="text-xs sm:text-sm font-extrabold text-slate-800 dark:text-gray-100 uppercase tracking-wider flex items-center gap-2">
        <i class="fas fa-building-circle-check text-teal-700 dark:text-teal-400"></i> Informasi Kantor &amp; Penempatan
    </h3>

    <div class="bg-slate-50 dark:bg-gray-900/50 border border-slate-200/80 dark:border-gray-700/70 rounded-2xl p-5 space-y-4 text-xs sm:text-sm">
        @if($instansi['nama_pejabat'] !== '')
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-teal-50 dark:bg-teal-950/60 text-teal-700 dark:text-teal-400 flex items-center justify-center shrink-0 mt-0.5 border border-teal-200 dark:border-teal-800/60">
                    <i class="fas fa-user-tie text-xs"></i>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-slate-600 dark:text-gray-300 uppercase tracking-wider">Pejabat Penanggung Jawab</span>
                    <span class="font-bold text-slate-800 dark:text-gray-200">{{ $instansi['nama_pejabat'] }}</span>
                    <span class="block text-[11px] text-slate-600 dark:text-gray-300 mt-0.5">{{ $instansi['jabatan_pejabat'] }} (NIP: {{ $instansi['nip_pejabat'] }})</span>
                </div>
            </div>
        @endif

        @if($instansi['jam_kerja'] !== null)
            <div class="flex items-start gap-3 border-t border-slate-100 dark:border-gray-800 pt-3">
                <div class="w-8 h-8 rounded-xl bg-teal-50 dark:bg-teal-950/60 text-teal-700 dark:text-teal-400 flex items-center justify-center shrink-0 mt-0.5 border border-teal-200 dark:border-teal-800/60">
                    <i class="fas fa-clock text-xs"></i>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-slate-600 dark:text-gray-300 uppercase tracking-wider">Jam Absensi Kerja Dinas</span>
                    <span class="font-bold text-slate-800 dark:text-gray-200 font-mono">{{ $instansi['jam_kerja'] }}</span>
                    <span class="block text-[10px] text-slate-600 dark:text-gray-300 mt-0.5 font-medium">Wajib absen masuk dan pulang tepat waktu sesuai radius jangkauan dinas.</span>
                </div>
            </div>
        @endif

        @if($instansi['has_coordinates'])
            <div class="flex items-start gap-3 border-t border-slate-100 dark:border-gray-800 pt-3">
                <div class="w-8 h-8 rounded-xl bg-teal-50 dark:bg-teal-950/60 text-teal-700 dark:text-teal-400 flex items-center justify-center shrink-0 mt-0.5 border border-teal-200 dark:border-teal-800/60">
                    <i class="fas fa-map-marked-alt text-xs"></i>
                </div>
                <div class="flex-grow">
                    <span class="block text-[10px] font-bold text-slate-600 dark:text-gray-300 uppercase tracking-wider">Titik Koordinat Absensi</span>
                    <span class="text-slate-800 dark:text-gray-200 block font-bold text-xs mt-0.5">Radius: {{ $instansi['radius_absen'] }} meter dari kantor</span>
                    <a href="{{ $instansi['maps_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-teal-700 dark:text-teal-400 font-bold hover:underline mt-2 text-xs">
                        <span>Buka Google Maps</span>
                        <i class="fas fa-external-link-alt text-[10px]"></i>
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
