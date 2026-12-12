<!-- 3. MOBILE FILTER BOTTOM SHEET MODAL (Screen < sm) -->
<template x-teleport="body">
    <div x-show="mobileFilterOpen"
         x-cloak
         @keydown.escape.window="closeMobileFilter()"
         class="fixed inset-0 z-[9998] sm:hidden overflow-hidden"
         role="dialog"
         aria-modal="true"
         aria-labelledby="mobile-filter-title">

        <!-- Backdrop Overlay -->
        <div x-show="mobileFilterOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="closeMobileFilter()"
             class="fixed inset-0 bg-slate-950/75 transition-opacity"></div>

        <!-- Slide-Up Bottom Sheet Panel -->
        <div class="fixed inset-x-0 bottom-0 max-h-[88vh] bg-white dark:bg-gray-900 border-t border-slate-200/80 dark:border-gray-800 shadow-2xl rounded-t-[2.5rem] flex flex-col z-10 overflow-hidden"
             x-show="mobileFilterOpen"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             @click.stop>

            <!-- Grab Handle & Header -->
            <div class="px-6 pt-3 pb-4 border-b border-slate-100 dark:border-gray-800 text-center shrink-0">
                <div class="w-12 h-1.5 bg-slate-300 dark:bg-gray-700 rounded-full mx-auto mb-3"></div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-teal-50 dark:bg-teal-950/80 text-teal-700 dark:text-teal-400 flex items-center justify-center shadow-2xs">
                            <i class="fas fa-sliders text-xs"></i>
                        </div>
                        <h3 id="mobile-filter-title" class="text-base font-black text-slate-800 dark:text-white font-display">Filter Lowongan</h3>
                    </div>
                    <button @click="closeMobileFilter()" type="button" aria-label="Tutup panel filter" class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-gray-800 text-slate-600 dark:text-gray-300 flex items-center justify-center active:scale-95 transition">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                </div>
            </div>

            <!-- Bottom Sheet Body Form -->
            <div class="p-6 overflow-y-auto space-y-4 flex-grow overscroll-contain">
                @if(($isPeserta ?? false) && ($userHasMajor ?? false))
                    <!-- Filter Sesuai Jurusan Toggle Mobile -->
                    <div>
                        <label class="block text-xs font-extrabold text-slate-600 dark:text-gray-300 uppercase tracking-wider mb-2">
                            Cakupan Rekomendasi
                        </label>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button"
                                    @click="tempFilter.filter_jurusan = 'my_major'"
                                    class="py-2.5 px-3 rounded-xl border text-xs font-bold transition flex items-center justify-center gap-1.5"
                                    :class="tempFilter.filter_jurusan === 'my_major' ? 'bg-teal-700 text-white border-teal-600 shadow-xs' : 'bg-slate-50 dark:bg-gray-800 text-slate-700 dark:text-gray-300 border-slate-200 dark:border-gray-700'">
                                <i class="fas fa-bullseye text-[11px]"></i>
                                <span>Sesuai Jurusan</span>
                            </button>
                            <button type="button"
                                    @click="tempFilter.filter_jurusan = 'all'"
                                    class="py-2.5 px-3 rounded-xl border text-xs font-bold transition flex items-center justify-center gap-1.5"
                                    :class="tempFilter.filter_jurusan === 'all' ? 'bg-slate-800 text-white border-slate-800 dark:bg-slate-700 dark:border-slate-700 shadow-xs' : 'bg-slate-50 dark:bg-gray-800 text-slate-700 dark:text-gray-300 border-slate-200 dark:border-gray-700'">
                                <i class="fas fa-globe text-[11px]"></i>
                                <span>Semua Posisi</span>
                            </button>
                        </div>
                    </div>
                @endif

                <!-- Select Instansi -->
                <div>
                    <label for="mobile-filter-instansi" class="block text-xs font-extrabold text-slate-600 dark:text-gray-300 uppercase tracking-wider mb-2">
                        Instansi / Dinas
                    </label>
                    <select id="mobile-filter-instansi" x-model="tempFilter.instansi_id" class="w-full px-4 py-3.5 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl text-xs font-bold text-slate-800 dark:text-gray-100 focus:ring-2 focus:ring-teal-500 dark:[color-scheme:dark]">
                        <option value="">Semua Instansi</option>
                        @foreach($instansis as $instansi)
                            <option value="{{ $instansi->id }}">{{ $instansi->nama_dinas }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Select Rumpun Keilmuan -->
                <div>
                    <label for="mobile-filter-rumpun" class="block text-xs font-extrabold text-slate-600 dark:text-gray-300 uppercase tracking-wider mb-2">
                        Rumpun Keilmuan
                    </label>
                    <select id="mobile-filter-rumpun" x-model="tempFilter.major_category_id" class="w-full px-4 py-3.5 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl text-xs font-bold text-slate-800 dark:text-gray-100 focus:ring-2 focus:ring-teal-500 dark:[color-scheme:dark]">
                        <option value="">Semua Rumpun Keilmuan</option>
                        @foreach($majorCategories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->code }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Input Jurusan Mobile -->
                <div>
                    <label for="mobile-filter-jurusan" class="block text-xs font-extrabold text-slate-600 dark:text-gray-300 uppercase tracking-wider mb-2">
                        Jurusan / Program Studi
                    </label>
                    <input id="mobile-filter-jurusan" type="text" x-model="tempFilter.jurusan" placeholder="Contoh: Teknik Komputer..." class="w-full px-4 py-3.5 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl text-xs font-bold text-slate-800 dark:text-gray-100 placeholder-slate-400 focus:ring-2 focus:ring-teal-500">
                </div>

                <!-- Select Urutan Mobile -->
                <div>
                    <label for="mobile-filter-sort" class="block text-xs font-extrabold text-slate-600 dark:text-gray-300 uppercase tracking-wider mb-2">
                        Urutkan Hasil
                    </label>
                    <select id="mobile-filter-sort" x-model="tempFilter.sort" class="w-full px-4 py-3.5 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl text-xs font-bold text-slate-800 dark:text-gray-100 focus:ring-2 focus:ring-teal-500 dark:[color-scheme:dark]">
                        @foreach($sortOptions as $option)
                            <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Bottom Sheet Action Footer -->
            <div class="p-4 sm:p-5 border-t border-slate-100 dark:border-gray-800 bg-slate-50 dark:bg-gray-900 flex items-center gap-3 shrink-0">
                <button type="button" @click="resetMobileFilter()" class="w-1/3 py-3.5 px-4 bg-white dark:bg-gray-800 text-slate-600 dark:text-gray-300 font-bold text-xs rounded-2xl border border-slate-200 dark:border-gray-700 transition active:scale-95 text-center">
                    Reset
                </button>
                <button type="button" @click="applyMobileFilter()" class="w-2/3 py-3.5 px-4 bg-teal-700 hover:bg-teal-800 text-white font-black text-xs rounded-2xl shadow-lg shadow-teal-600/30 transition active:scale-95 text-center uppercase tracking-wider">
                    Terapkan Filter
                </button>
            </div>
        </div>
    </div>
</template>
