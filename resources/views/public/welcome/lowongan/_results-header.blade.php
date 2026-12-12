@php
    $actionsOnly = (bool) ($actionsOnly ?? false);
    $hasActiveFilters = (bool) ($welcomeFilters['has_active_filters'] ?? false);
@endphp

@if($actionsOnly)
    <div id="lowongan-results-actions" class="flex items-center gap-3">
        <div id="lowongan-results-count" role="status" aria-live="polite" aria-atomic="true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-teal-50/80 dark:bg-teal-950/40 border border-teal-200/70 dark:border-teal-800/50 text-teal-700 dark:text-teal-300 text-xs font-bold shadow-2xs">
            <span class="w-2 h-2 rounded-full bg-teal-500" :class="{ 'animate-ping': isLoading }"></span>
            <span>Ditemukan <strong>{{ $lowongans->total() }}</strong> Posisi</span>
        </div>

        @if($hasActiveFilters)
            <a href="{{ route('home') }}#lowongan" @click.prevent="resetAllFilters()" class="group flex items-center bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800/60 px-4 py-2.5 rounded-2xl text-xs font-bold hover:bg-rose-100 dark:hover:bg-rose-900/60 transition duration-300 shadow-2xs cursor-pointer">
                <i class="fas fa-undo-alt mr-1.5 group-hover:-rotate-180 transition-transform duration-500 text-xs"></i> Reset
            </a>
        @endif
    </div>
@else
    <!-- Vacancies Section Header & Results Count -->
    <div class="reveal flex flex-col md:flex-row justify-between items-start md:items-end mb-6 gap-4 w-full" style="--reveal-delay: 0ms" x-intersect.once="$el.classList.add('revealed')">
        <div>
            <h2 id="lowongan" class="text-2xl sm:text-4xl font-extrabold text-slate-800 dark:text-gray-100 tracking-tight scroll-mt-[95px]">Lowongan Magang Tersedia</h2>
            <p class="text-slate-500 dark:text-slate-400 mt-2 text-sm sm:text-base font-medium">Dapatkan kesempatan berharga untuk mengabdi dan belajar langsung di instansi pemerintahan.</p>
        </div>

        <div id="lowongan-results-actions" class="flex items-center gap-3">
            <div id="lowongan-results-count" role="status" aria-live="polite" aria-atomic="true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-teal-50/80 dark:bg-teal-950/40 border border-teal-200/70 dark:border-teal-800/50 text-teal-700 dark:text-teal-300 text-xs font-bold shadow-2xs">
                <span class="w-2 h-2 rounded-full bg-teal-500" :class="{ 'animate-ping': isLoading }"></span>
                <span>Ditemukan <strong>{{ $lowongans->total() }}</strong> Posisi</span>
            </div>

            @if($hasActiveFilters)
                <a href="{{ route('home') }}#lowongan" @click.prevent="resetAllFilters()" class="group flex items-center bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800/60 px-4 py-2.5 rounded-2xl text-xs font-bold hover:bg-rose-100 dark:hover:bg-rose-900/60 transition duration-300 shadow-2xs cursor-pointer">
                    <i class="fas fa-undo-alt mr-1.5 group-hover:-rotate-180 transition-transform duration-500 text-xs"></i> Reset
                </a>
            @endif
        </div>
    </div>
@endif
