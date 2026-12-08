<!-- Hero & Search Section -->
<section class="bg-sasirangan-premium text-white pt-28 pb-12 sm:pt-32 sm:pb-16 md:pt-36 md:pb-20 relative overflow-hidden transition-colors duration-300">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <p class="text-xs font-extrabold uppercase tracking-widest text-teal-200 dark:text-teal-300 mb-3">Pelacakan Mandiri Publik</p>
        <h1 class="text-2xl sm:text-4xl md:text-5xl font-black text-white tracking-tight leading-tight mb-3 font-display">
            Lacak Status Permohonan Magang
        </h1>
        <p class="text-xs sm:text-sm md:text-base text-teal-100/90 max-w-2xl mx-auto font-medium leading-relaxed mb-8">
            Ketahui status seleksi dan verifikasi berkas magang Anda secara langsung. Masukkan Nomor Registrasi (contoh: REG-202608-XXXXX) atau Token Verifikasi Anda.
        </p>

        <!-- Search Form -->
        <form id="tracking-search-form"
              action="{{ route('tracking.search') }}"
              method="GET"
              @submit.prevent="executeSearch()"
              class="max-w-2xl mx-auto">
            <div class="bg-white dark:bg-gray-800 p-2 sm:p-2.5 rounded-2xl sm:rounded-3xl shadow-2xl border border-white/20 flex flex-col sm:flex-row gap-2">
                <div class="relative flex-1 flex items-center">
                    <i class="fas fa-search absolute left-4 text-slate-600 dark:text-gray-300 text-sm"></i>
                    <input type="text"
                           name="keyword"
                           x-model="keyword"
                           @input="keyword = keyword.toUpperCase()"
                           required
                           placeholder="Contoh: REG-202608-XXXXX atau Token Verifikasi"
                           class="w-full pl-11 pr-10 py-3 bg-transparent border-0 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-gray-500 focus:ring-0 text-xs sm:text-sm font-semibold uppercase">
                    <button type="button"
                            x-show="keyword.length > 0"
                            @click="resetSearch()"
                            class="absolute right-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1"
                            title="Hapus">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                </div>
                <button type="submit"
                        :disabled="loading"
                        class="px-6 py-3.5 bg-teal-700 hover:bg-teal-800 disabled:opacity-75 disabled:cursor-not-allowed text-white rounded-xl sm:rounded-2xl font-black text-xs uppercase tracking-wider shadow-md transition active:scale-95 flex items-center justify-center gap-2 shrink-0">
                    <template x-if="loading">
                        <span class="flex items-center gap-2">
                            <i class="fas fa-circle-notch fa-spin"></i>
                            <span>Mencari...</span>
                        </span>
                    </template>
                    <template x-if="!loading">
                        <span class="flex items-center gap-2">
                            <i class="fas fa-search"></i>
                            <span>Lacak Sekarang</span>
                        </span>
                    </template>
                </button>
            </div>

            <!-- Recent Searches Chips (LocalStorage) -->
            <template x-if="recentSearches && recentSearches.length > 0">
                <div class="mt-4 flex flex-wrap items-center justify-center gap-2 text-xs">
                    <span class="text-teal-100 font-bold flex items-center gap-1.5 text-xs">
                        <i class="fas fa-history text-[11px]"></i> Riwayat:
                    </span>
                    <template x-for="item in recentSearches" :key="item">
                        <div class="inline-flex items-center bg-white/15 dark:bg-slate-800/80 border border-white/25 rounded-xl overflow-hidden shadow-2xs backdrop-blur-sm">
                            <button type="button" @click="useRecentSearch(item)" class="min-h-[44px] px-3 py-2 text-white hover:bg-white/20 dark:hover:bg-slate-700/80 transition font-mono font-bold text-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-300" x-text="item"></button>
                            <button type="button" @click.stop="removeRecentSearch(item)" aria-label="Hapus riwayat" class="min-w-[44px] min-h-[44px] flex items-center justify-center text-teal-100 hover:text-white hover:bg-white/20 dark:hover:bg-slate-700/80 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-300" title="Hapus">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </div>
                    </template>
                    <button type="button" @click="clearRecentSearches()" class="min-h-[44px] px-3 text-teal-100 hover:text-white text-xs underline font-semibold cursor-pointer rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-300">
                        Hapus Riwayat
                    </button>
                </div>
            </template>

            <template x-if="errorMsg">
                <p class="text-xs text-rose-200 font-bold mt-2 text-left px-2 flex items-center gap-1.5" x-text="errorMsg"></p>
            </template>
            @error('keyword')
                <p class="text-xs text-rose-200 font-bold mt-2 text-left px-2 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </p>
            @enderror
        </form>
    </div>
</section>
