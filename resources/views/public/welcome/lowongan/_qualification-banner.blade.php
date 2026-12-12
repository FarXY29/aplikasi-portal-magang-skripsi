<div id="matching-qualification-banner">
@if(($isPeserta ?? false) && ($userHasMajor ?? false))
    <!-- Smart Qualification Filter Banner -->
    <div class="mb-6 p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-teal-500/10 via-emerald-500/5 to-transparent dark:from-teal-950/40 dark:via-emerald-950/20 dark:to-transparent border border-teal-200/80 dark:border-teal-800/60 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-2xs">
        <div class="flex items-start sm:items-center gap-3.5">
            <div class="w-10 h-10 rounded-2xl bg-teal-700 text-white flex items-center justify-center shrink-0 shadow-sm mt-0.5 sm:mt-0">
                <i class="fas fa-user-graduate text-base"></i>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-black text-slate-800 dark:text-slate-100 uppercase tracking-wider">Kualifikasi Jurusan Anda</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg bg-teal-100 dark:bg-teal-900/60 text-teal-800 dark:text-teal-200 text-xs font-extrabold border border-teal-200/80 dark:border-teal-700/60">
                        <i class="fas fa-check-circle text-[11px] text-teal-700 dark:text-teal-400"></i>
                        {{ $userMajorLabel }}
                    </span>
                </div>
                <p class="text-slate-600 dark:text-slate-300 text-xs mt-1 font-medium leading-relaxed">
                    @if(($filterJurusanScope ?? '') === 'my_major')
                        Menampilkan lowongan yang sesuai kualifikasi jurusan Anda (<strong>{{ $totalMatchingCount }}</strong> posisi ditemukan).
                    @else
                        Menampilkan seluruh lowongan yang tersedia lintas jurusan dan kualifikasi.
                    @endif
                </p>
            </div>
        </div>

        <!-- Segmented Switch / Toggle Pills -->
        <div class="flex items-center p-1 bg-white/90 dark:bg-gray-800/90 rounded-2xl border border-slate-200 dark:border-gray-700 shadow-2xs shrink-0 self-start md:self-center">
            <button type="button"
                    @click="setFilterJurusan('my_major')"
                    aria-pressed="{{ ($filterJurusanScope ?? '') === 'my_major' ? 'true' : 'false' }}"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 {{ ($filterJurusanScope ?? '') === 'my_major' ? 'bg-teal-700 text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-teal-600 dark:hover:text-teal-400' }}">
                <i class="fas fa-bullseye text-[11px]" aria-hidden="true"></i>
                <span>Sesuai Jurusan ({{ $totalMatchingCount }})</span>
            </button>
            <button type="button"
                    @click="setFilterJurusan('all')"
                    aria-pressed="{{ ($filterJurusanScope ?? '') === 'all' ? 'true' : 'false' }}"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 {{ ($filterJurusanScope ?? '') === 'all' ? 'bg-slate-800 dark:bg-slate-700 text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' }}">
                <i class="fas fa-globe text-[11px]" aria-hidden="true"></i>
                <span>Semua Lowongan</span>
            </button>
        </div>
    </div>
@elseif(($isPeserta ?? false) && !($userHasMajor ?? false))
    <!-- Incomplete Profile Notice Banner -->
    <div class="mb-6 p-4 sm:p-5 rounded-2xl bg-amber-50/90 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/60 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-2xs">
        <div class="flex items-start sm:items-center gap-3.5">
            <div class="w-10 h-10 rounded-2xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-sm mt-0.5 sm:mt-0">
                <i class="fas fa-triangle-exclamation text-base"></i>
            </div>
            <div>
                <h4 class="text-xs sm:text-sm font-black text-amber-900 dark:text-amber-200 uppercase tracking-wider">Lengkapi Program Studi Anda</h4>
                <p class="text-amber-800/80 dark:text-amber-300/80 text-xs mt-0.5 font-medium leading-relaxed">
                    Anda belum memilih Jurusan / Program Studi di profil. Lengkapi profil agar katalog lowongan magang otomatis disaring sesuai bidang Anda.
                </p>
            </div>
        </div>
        <a href="{{ route('profile.edit') }}" class="shrink-0 inline-flex items-center gap-2 bg-amber-600 hover:bg-amber-700 text-white px-4 py-2.5 rounded-xl text-xs font-bold transition shadow-xs">
            <span>Lengkapi Profil</span>
            <i class="fas fa-arrow-right text-[11px]"></i>
        </a>
    </div>
@endif
</div>
