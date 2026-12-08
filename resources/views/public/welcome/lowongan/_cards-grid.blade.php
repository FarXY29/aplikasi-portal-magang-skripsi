<!-- Vacancies Card Grid (Live Results) -->
<div x-show="!isLoading" id="vacancies-cards-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 w-full">
    @forelse($vacancyCards as $card)
        @include('public.welcome.lowongan._job-card', ['card' => $card])
    @empty
        <!-- Enhanced Empty State Lowongan -->
        <div class="col-span-full py-16 sm:py-20 text-center bg-white dark:bg-gray-800/80 rounded-[2.5rem] border border-dashed border-slate-200 dark:border-gray-700 p-8 shadow-xs">
            <div class="w-20 h-20 bg-teal-50 dark:bg-teal-950/50 text-teal-600 dark:text-teal-400 rounded-3xl flex items-center justify-center mx-auto mb-4 border border-teal-100 dark:border-teal-900/50 shadow-inner">
                <i class="fas fa-magnifying-glass text-3xl"></i>
            </div>
            <h3 class="text-lg sm:text-xl font-black text-slate-800 dark:text-gray-100">Lowongan Belum Ditemukan</h3>
            <p class="text-slate-500 dark:text-gray-400 mt-2 max-w-md mx-auto text-xs sm:text-sm font-medium leading-relaxed">
                @if(($isPeserta ?? false) && ($userHasMajor ?? false) && ($filterJurusanScope ?? '') === 'my_major')
                    Belum ada posisi magang aktif yang membuka kualifikasi khusus untuk jurusan <strong>{{ $userMajorLabel }}</strong>. Anda dapat melihat semua lowongan yang tersedia atau mencoba penempatan otomatis.
                @else
                    Tidak ada posisi magang aktif yang sesuai dengan kombinasi filter atau kata kunci saat ini. Anda dapat mereset filter atau mencoba opsi alokasi cerdas.
                @endif
            </p>

            <div class="flex flex-wrap items-center justify-center gap-3 mt-6">
                @if(($isPeserta ?? false) && ($userHasMajor ?? false) && ($filterJurusanScope ?? '') === 'my_major')
                    <button type="button" @click="setFilterJurusan('all')" class="inline-flex items-center gap-2 bg-teal-700 hover:bg-teal-800 text-white px-6 py-3 rounded-2xl text-xs font-bold transition shadow-md uppercase tracking-wider active:scale-95">
                        <i class="fas fa-globe text-xs"></i> Lihat Semua Lowongan
                    </button>
                @endif
                <button type="button" @click="resetAllFilters()" class="inline-flex items-center gap-2 bg-slate-900 dark:bg-teal-700 hover:bg-teal-600 dark:hover:bg-teal-500 text-white px-6 py-3 rounded-2xl text-xs font-bold transition shadow-md uppercase tracking-wider cursor-pointer">
                    <i class="fas fa-undo text-xs"></i> Reset Semua Filter
                </button>
                <a href="{{ route('peserta.apply_automatic.form') }}" class="inline-flex items-center gap-2 bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 px-6 py-3 rounded-2xl text-xs font-bold transition uppercase tracking-wider">
                    <i class="fas fa-wand-magic-sparkles text-xs"></i> Coba Penempatan Otomatis
                </a>
            </div>
        </div>
    @endforelse
</div>
