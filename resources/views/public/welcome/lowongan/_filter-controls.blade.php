<!-- 1. MOBILE COMPACT FILTER BAR (Screen < sm / Mobile Phones) -->
<div class="sm:hidden mb-5 space-y-3">
    <!-- Live Search Input Box -->
    <div class="relative w-full">
        <input type="text"
               name="search"
               aria-label="Cari posisi atau instansi"
               x-model="filterState.search"
               @input.debounce.350ms="applyFilter()"
               placeholder="Cari posisi atau dinas..."
               class="w-full pl-11 pr-10 py-3.5 bg-white dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl text-sm font-bold text-slate-800 dark:text-gray-100 placeholder-slate-400 dark:placeholder-gray-500 shadow-2xs focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
            <i class="fas fa-circle-notch fa-spin text-sm text-teal-700 dark:text-teal-400" x-show="isLoading" x-cloak></i>
            <i class="fas fa-search text-sm text-teal-700 dark:text-teal-400" x-show="!isLoading"></i>
        </div>
        <button type="button" x-show="filterState.search && filterState.search.length > 0" x-cloak @click="filterState.search = ''; applyFilter()" aria-label="Hapus kata kunci pencarian" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">
            <i class="fas fa-times-circle text-sm"></i>
        </button>
    </div>

    <!-- Filter Trigger Button & Compact Sort -->
    <div class="flex items-center gap-2.5">
        <!-- Bottom Sheet Filter Opener -->
        <button type="button"
                @click="openMobileFilter()"
                class="flex-1 py-3 px-4 rounded-2xl border text-xs font-black uppercase tracking-wider flex items-center justify-center gap-2 shadow-2xs active:scale-95 transition"
                :class="activeFilterCount() > 0 ? 'bg-teal-700 text-white border-teal-600 shadow-md shadow-teal-600/25' : 'bg-white dark:bg-gray-800 text-slate-700 dark:text-gray-200 border-slate-200 dark:border-gray-700'">
            <i class="fas fa-sliders text-xs" :class="activeFilterCount() > 0 ? 'text-white' : 'text-teal-700 dark:text-teal-400'"></i>
            <span>Filter Lengkap</span>
            <template x-if="activeFilterCount() > 0">
                <span class="px-2 py-0.5 rounded-full bg-white text-teal-700 text-[10px] font-black shadow-2xs" x-text="activeFilterCount()"></span>
            </template>
        </button>

        <!-- Compact Sorting Dropdown -->
        <div class="relative group shrink-0">
            <select name="sort" aria-label="Urutkan lowongan" x-model="filterState.sort" @change="applyFilter()" class="pl-8 pr-7 py-3 bg-white dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl text-xs font-bold text-slate-700 dark:text-gray-200 appearance-none shadow-2xs cursor-pointer focus:ring-2 focus:ring-teal-500">
                @foreach($sortOptions as $option)
                    <option value="{{ $option['value'] }}">{{ $option['compact_label'] }}</option>
                @endforeach
            </select>
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                <i class="fas fa-arrow-down-short-wide text-[11px] text-teal-700 dark:text-teal-400"></i>
            </div>
            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                <i class="fas fa-chevron-down text-[9px]"></i>
            </div>
        </div>
    </div>
</div>

<!-- 2. DESKTOP FILTER DOCK CARD (Screen >= sm / Tablets & Desktops) -->
<div class="reveal hidden sm:block bg-white dark:bg-gray-800 p-6 sm:p-8 rounded-[2.5rem] shadow-xs border border-slate-100 dark:border-gray-700 mb-8 w-full" style="--reveal-delay: 100ms" x-intersect.once="$el.classList.add('revealed')">
    <form action="{{ route('home') }}#lowongan" method="GET" id="filter-form" @submit.prevent="applyFilter()" class="w-full">
        @if($welcomeFilters['search'] !== '')
            <input type="hidden" name="search" value="{{ $welcomeFilters['search'] }}" x-model="filterState.search">
        @endif
        @if($welcomeFilters['raw_filter_jurusan'] !== '')
            <input type="hidden" name="filter_jurusan" value="{{ $welcomeFilters['raw_filter_jurusan'] }}" x-model="filterState.filter_jurusan">
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 lg:gap-5 items-end w-full">
            <!-- Select Instansi -->
            <div class="lg:col-span-4 w-full">
                <label for="desktop-instansi-select" class="block text-xs font-extrabold text-slate-600 dark:text-gray-300 uppercase mb-2 ml-1.5 tracking-wider flex items-center gap-2">
                    <i class="fas fa-building text-teal-700 dark:text-teal-400" aria-hidden="true"></i> Instansi / Dinas
                </label>
                <div class="relative w-full group">
                    <select id="desktop-instansi-select" name="instansi_id" x-model="filterState.instansi_id" @change="applyFilter()" class="w-full pl-4 pr-10 py-3.5 border border-slate-200 dark:border-gray-700 rounded-2xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm font-bold bg-slate-50/50 dark:bg-gray-900 focus:bg-white dark:focus:bg-gray-900 transition duration-300 appearance-none cursor-pointer text-slate-800 dark:text-gray-100 shadow-xs dark:[color-scheme:dark]">
                        <option value="" class="bg-white dark:bg-gray-900 text-slate-800 dark:text-gray-100">Semua Instansi</option>
                        @foreach($instansis as $instansi)
                            <option value="{{ $instansi->id }}" @selected($welcomeFilters['instansi_id'] === (string) $instansi->id) class="bg-white dark:bg-gray-900 text-slate-800 dark:text-gray-100">
                                {{ Str::limit($instansi->nama_dinas, 40) }}
                            </option>
                        @endforeach
                    </select>
                    <span class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-600 dark:text-gray-300 transition-colors group-hover:text-teal-600 dark:group-hover:text-teal-400">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </span>
                </div>
            </div>

            <!-- Select Rumpun Keilmuan -->
            <div class="lg:col-span-3 w-full">
                <label for="desktop-rumpun-select" class="block text-xs font-extrabold text-slate-600 dark:text-gray-300 uppercase mb-2 ml-1.5 tracking-wider flex items-center gap-2">
                    <i class="fas fa-layer-group text-teal-700 dark:text-teal-400" aria-hidden="true"></i> Rumpun Keilmuan
                </label>
                <div class="relative w-full group">
                    <select id="desktop-rumpun-select" name="major_category_id" x-model="filterState.major_category_id" @change="applyFilter()" class="w-full pl-4 pr-10 py-3.5 border border-slate-200 dark:border-gray-700 rounded-2xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm font-bold bg-slate-50/50 dark:bg-gray-900 focus:bg-white dark:focus:bg-gray-900 transition duration-300 appearance-none cursor-pointer text-slate-800 dark:text-gray-100 shadow-xs dark:[color-scheme:dark]">
                        <option value="" class="bg-white dark:bg-gray-900 text-slate-800 dark:text-gray-100">Semua Rumpun</option>
                        @foreach($majorCategories as $cat)
                            <option value="{{ $cat->id }}" @selected($welcomeFilters['major_category_id'] === (string) $cat->id) class="bg-white dark:bg-gray-900 text-slate-800 dark:text-gray-100">
                                {{ $cat->name }} ({{ $cat->code }})
                            </option>
                        @endforeach
                    </select>
                    <span class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-600 dark:text-gray-300 transition-colors group-hover:text-teal-600 dark:group-hover:text-teal-400">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </span>
                </div>
            </div>

            <!-- Input Jurusan / Keyword -->
            <div class="lg:col-span-3 w-full">
                <label for="jurusan-input" class="block text-xs font-extrabold text-slate-600 dark:text-gray-300 uppercase mb-2 ml-1.5 tracking-wider flex items-center gap-2">
                    <i class="fas fa-graduation-cap text-teal-700 dark:text-teal-400" aria-hidden="true"></i> Cari Jurusan / Posisi
                </label>
                <div class="relative w-full">
                    <input type="text" name="jurusan" id="jurusan-input" x-model="filterState.jurusan" @input.debounce.350ms="applyFilter()" value="{{ $welcomeFilters['jurusan'] }}" placeholder="Contoh: Informatika, Akuntansi..."
                        class="w-full pl-4 pr-10 py-3.5 border border-slate-200 dark:border-gray-700 rounded-2xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm font-bold bg-slate-50/50 dark:bg-gray-900 focus:bg-white dark:focus:bg-gray-900 transition duration-300 text-slate-800 dark:text-gray-100 placeholder-slate-400 dark:placeholder-gray-500 shadow-xs">
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fas fa-circle-notch fa-spin text-sm text-teal-700 dark:text-teal-400" x-show="isLoading" x-cloak aria-hidden="true"></i>
                        <button type="button" x-show="!isLoading && filterState.jurusan && filterState.jurusan.length > 0" x-cloak @click="filterState.jurusan = ''; applyFilter()" aria-label="Hapus filter jurusan" class="pointer-events-auto text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">
                            <i class="fas fa-times-circle text-xs" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Urutkan (Sorting) -->
            <div class="lg:col-span-2 w-full flex flex-col gap-2">
                <label for="desktop-sort-select" class="block text-xs font-extrabold text-slate-600 dark:text-gray-300 uppercase mb-2 ml-1.5 tracking-wider flex items-center gap-2">
                    <i class="fas fa-sort text-teal-700 dark:text-teal-400" aria-hidden="true"></i> Urutan
                </label>
                <div class="relative w-full group">
                    <select id="desktop-sort-select" name="sort" x-model="filterState.sort" @change="applyFilter()" class="w-full pl-3 pr-8 py-3.5 border border-slate-200 dark:border-gray-700 rounded-2xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-xs font-bold bg-slate-50/50 dark:bg-gray-900 focus:bg-white dark:focus:bg-gray-900 transition duration-300 appearance-none cursor-pointer text-slate-800 dark:text-gray-100 shadow-xs dark:[color-scheme:dark]">
                        @foreach($sortOptions as $option)
                            <option value="{{ $option['value'] }}" @selected($welcomeFilters['sort'] === $option['value'])>{{ $option['label'] }}</option>
                        @endforeach
                    </select>
                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-600 dark:text-gray-300 transition-colors group-hover:text-teal-600 dark:group-hover:text-teal-400">
                        <i class="fas fa-chevron-down text-[10px]"></i>
                    </span>
                </div>
            </div>
        </div>
    </form>
</div>
