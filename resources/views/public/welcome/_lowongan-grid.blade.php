<!-- Lowongan Pekerjaan Section -->
<script type="application/json" id="welcome-grid-config">@json($gridConfig)</script>
<script type="application/json" id="lowongan-jobs-data">@json($jobsMap)</script>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-grow w-full"
     x-data="lowonganGridManager()"
     x-init="initGrid()"
     @lowongan-hero-search.window="applyHeroSearch($event.detail?.search ?? '')"
     @lowongan-trending-select.window="applyTrendingTag($event.detail?.jurusan ?? '')"
     id="lowongan-explorer-container">

    {{-- Global Announcement & Penempatan Otomatis Banners --}}
    @include('public.welcome.lowongan._announcement-banner')

    {{-- Section Header & Results Count --}}
    @include('public.welcome.lowongan._results-header')

    {{-- Smart Qualification / Incomplete Profile Banner --}}
    @include('public.welcome.lowongan._qualification-banner')

    {{-- Active Filter Chips --}}
    @include('public.welcome.lowongan._active-filter-chips')

    {{-- Mobile Compact Bar & Desktop Filter Dock --}}
    @include('public.welcome.lowongan._filter-controls')

    {{-- Mobile Bottom Sheet Filter Modal --}}
    @include('public.welcome.lowongan._mobile-filter-sheet')

    {{-- Quick Filter Pills Ribbon --}}
    @include('public.welcome.lowongan._quick-filter-pills')

    <!-- Error Banner (AJAX Filter / History Navigation Failure) -->
    <div x-show="errorMessage && !isLoading" x-cloak role="alert" class="mb-6 p-4 sm:p-5 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-start sm:items-center gap-3">
            <i class="fas fa-circle-exclamation text-rose-700 dark:text-rose-400 text-base shrink-0 mt-0.5 sm:mt-0"></i>
            <p class="text-xs sm:text-sm font-bold text-rose-800 dark:text-rose-200" x-text="errorMessage"></p>
        </div>
        <button type="button" @click="applyFilter()" class="min-h-[44px] px-4 py-2 rounded-xl bg-rose-700 hover:bg-rose-800 text-white text-xs font-bold uppercase tracking-wider transition shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 focus-visible:ring-offset-2">
            Coba Lagi
        </button>
    </div>

    <!-- Skeleton Loading State (Shown During Live Fetching) -->
    <div x-show="isLoading" x-cloak aria-hidden="true" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 w-full animate-pulse">
        @for($i = 0; $i < 6; $i++)
            <div class="bg-white dark:bg-gray-800 rounded-[2rem] border border-slate-200/80 dark:border-gray-700 p-6 flex flex-col h-[340px] justify-between shadow-xs">
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <div class="h-5 w-20 bg-slate-200 dark:bg-gray-700 rounded-lg"></div>
                        <div class="h-5 w-24 bg-slate-200 dark:bg-gray-700 rounded-lg"></div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-slate-200 dark:bg-gray-700 shrink-0"></div>
                        <div class="space-y-2 flex-grow">
                            <div class="h-5 w-3/4 bg-slate-200 dark:bg-gray-700 rounded"></div>
                            <div class="h-3 w-1/2 bg-slate-200 dark:bg-gray-700 rounded"></div>
                        </div>
                    </div>
                    <div class="h-10 w-full bg-slate-100 dark:bg-gray-700/50 rounded-xl"></div>
                </div>
                <div class="h-11 w-full bg-slate-200 dark:bg-gray-700 rounded-2xl"></div>
            </div>
        @endfor
    </div>

    {{-- Vacancies Card Grid & Empty State --}}
    @include('public.welcome.lowongan._cards-grid')

    {{-- Pagination Container --}}
    <div id="lowongan-pagination-container">
        @include('public.welcome.lowongan._pagination')
    </div>

    {{-- Centralized Single Dynamic Detail Modal --}}
    @include('public.welcome.lowongan._detail-modal')
</div>
