<!-- Hero Section -->
<section x-data="heroParallax()" @scroll.window.passive="onScroll()" class="bg-sasirangan-premium text-slate-800 dark:text-white pt-28 pb-20 sm:pt-36 sm:pb-28 md:pt-40 md:pb-32 relative overflow-hidden w-full transition-colors duration-300">
    <!-- Ambient Background Ornaments -->
    <div :style="`transform: translate3d(0, ${y * 0.3}px, 0)`" class="absolute -top-12 -right-12 w-[350px] sm:w-[500px] h-[350px] sm:h-[500px] pointer-events-none will-change-transform">
        <div class="w-full h-full bg-teal-500 opacity-20 rounded-full blur-[90px] sm:blur-[120px] pointer-events-none"></div>
    </div>
    <div :style="`transform: translate3d(0, ${y * 0.18}px, 0)`" class="absolute -bottom-16 -left-16 w-[300px] sm:w-[450px] h-[300px] sm:h-[450px] pointer-events-none will-change-transform">
        <div class="w-full h-full bg-emerald-500 opacity-15 rounded-full blur-[90px] sm:blur-[120px] pointer-events-none"></div>
    </div>

    <div :style="`transform: translate3d(0, ${y * 0.12}px, 0); opacity: ${Math.max(0, 1 - y / 550)}`" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 w-full flex flex-col items-center will-change-transform">
        <!-- Main Heading -->
        <p class="hero-enter text-xs sm:text-sm font-extrabold uppercase tracking-widest text-teal-800 dark:text-teal-300 mb-3 sm:mb-4" style="--hero-delay: 50ms">
            Portal Resmi Magang Kota Banjarmasin
        </p>

        <h1 class="hero-enter text-3xl sm:text-5xl md:text-6xl font-black mb-4 sm:mb-6 leading-[1.2] sm:leading-[1.15] text-slate-900 dark:text-white drop-shadow-xs tracking-tight font-display" style="--hero-delay: 150ms">
            Bangun Karir &amp; Pengalaman Mulia <br class="hidden sm:inline"/> Bersama <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-700 via-emerald-700 to-teal-800 dark:from-teal-200 dark:via-emerald-100 dark:to-white">Pemerintah Kota Banjarmasin</span>
        </h1>

        <!-- Subtitle Description -->
        <p class="hero-enter text-sm sm:text-lg md:text-xl text-slate-600 dark:text-teal-100/90 mb-10 max-w-2xl font-medium leading-relaxed px-4 sm:px-0" style="--hero-delay: 250ms">
            Temukan lowongan magang terbaik di berbagai Instansi Pemerintah Kota Banjarmasin secara transparan, mudah, dan terintegrasi.
        </p>

        <!-- Dynamic Global Search Dock -->
        @php
            $heroSearchVal = is_scalar(request('search')) ? (string) request('search') : '';
        @endphp
        <div class="hero-enter w-full max-w-2xl px-2 sm:px-0" style="--hero-delay: 350ms" x-data="{ heroSearch: @js($heroSearchVal) }" @lowongan-search-sync.window="heroSearch = $event.detail ?? ''">
            <form action="{{ route('home') }}#lowongan" method="GET" class="relative w-full" id="search-form">
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center p-2.5 bg-white dark:bg-gray-800 rounded-[2rem] shadow-xl shadow-slate-200/50 dark:shadow-2xl border border-slate-200/80 dark:border-gray-700/60 gap-2 sm:gap-0 transform transition-transform duration-300 focus-within:ring-2 focus-within:ring-teal-700 dark:focus-within:ring-teal-400 w-full">
                    <div class="flex items-center flex-grow pl-4 sm:pl-5 text-slate-600 dark:text-gray-300">
                        <i class="fas fa-search text-lg text-teal-700 dark:text-teal-400 shrink-0"></i>
                        <input type="text" name="search" x-model="heroSearch" value="{{ $heroSearchVal }}"
                            aria-label="Cari posisi magang atau nama instansi"
                            class="w-full py-3.5 px-4 text-slate-800 dark:text-gray-100 bg-transparent text-sm sm:text-base font-semibold placeholder-slate-500 dark:placeholder-gray-400 focus:outline-none border-none ring-0 focus:ring-0"
                            placeholder="Cari posisi magang atau nama instansi...">
                        <button type="button" x-show="heroSearch.length > 0" @click="heroSearch = ''" aria-label="Hapus kata kunci pencarian" class="min-w-[44px] min-h-[44px] flex items-center justify-center mr-1 text-slate-600 dark:text-gray-300 hover:text-slate-900 dark:hover:text-white transition rounded-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700" title="Hapus teks">
                            <i class="fas fa-times-circle text-base"></i>
                        </button>
                    </div>
                    <button type="submit" class="w-full sm:w-auto min-h-[44px] bg-gradient-to-r from-teal-700 to-emerald-700 hover:from-teal-800 hover:to-emerald-800 text-white font-extrabold py-3.5 px-8 rounded-full transition-all duration-300 shadow-md shadow-teal-700/20 hover:shadow-lg active:scale-98 text-xs uppercase tracking-wider flex items-center justify-center gap-2 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700 focus-visible:ring-offset-2">
                        <span>Cari Posisi</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </button>
                </div>
            </form>

            <!-- Popular Trending Search Pills (Touch-Swipeable Ribbon on Mobile) -->
            <div class="mt-4 flex items-center justify-start sm:justify-center gap-2 text-xs overflow-x-auto no-scrollbar scroll-smooth snap-x snap-mandatory py-1 px-1 -mx-2 sm:mx-0">
                <span class="text-slate-600 dark:text-teal-200 font-black uppercase tracking-wider text-[11px] flex items-center gap-1.5 shrink-0 pl-2 sm:pl-0">
                    <i class="fas fa-fire text-amber-600 dark:text-amber-400 text-xs"></i> Tren:
                </span>
                <a href="{{ route('home') }}?jurusan=Informatika#lowongan" class="snap-start inline-flex items-center min-h-[44px] px-4 py-2 rounded-full bg-white dark:bg-teal-900/70 hover:bg-teal-50 dark:hover:bg-teal-800 border border-slate-200 dark:border-teal-500/40 text-slate-700 dark:text-teal-100 font-bold shadow-xs transition active:scale-95 text-xs shrink-0 hover:border-teal-600 dark:hover:border-teal-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700">
                    Informatika
                </a>
                <a href="{{ route('home') }}?jurusan=Akuntansi#lowongan" class="snap-start inline-flex items-center min-h-[44px] px-4 py-2 rounded-full bg-white dark:bg-teal-900/70 hover:bg-teal-50 dark:hover:bg-teal-800 border border-slate-200 dark:border-teal-500/40 text-slate-700 dark:text-teal-100 font-bold shadow-xs transition active:scale-95 text-xs shrink-0 hover:border-teal-600 dark:hover:border-teal-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700">
                    Akuntansi
                </a>
                <a href="{{ route('home') }}?jurusan=Administrasi#lowongan" class="snap-start inline-flex items-center min-h-[44px] px-4 py-2 rounded-full bg-white dark:bg-teal-900/70 hover:bg-teal-50 dark:hover:bg-teal-800 border border-slate-200 dark:border-teal-500/40 text-slate-700 dark:text-teal-100 font-bold shadow-xs transition active:scale-95 text-xs shrink-0 hover:border-teal-600 dark:hover:border-teal-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700">
                    Administrasi
                </a>
                <a href="{{ route('home') }}?jurusan=Desain#lowongan" class="snap-start inline-flex items-center min-h-[44px] px-4 py-2 rounded-full bg-white dark:bg-teal-900/70 hover:bg-teal-50 dark:hover:bg-teal-800 border border-slate-200 dark:border-teal-500/40 text-slate-700 dark:text-teal-100 font-bold shadow-xs transition active:scale-95 text-xs shrink-0 hover:border-teal-600 dark:hover:border-teal-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700">
                    Desain
                </a>
                <a href="{{ route('home') }}?jurusan=SMK#lowongan" class="snap-start inline-flex items-center min-h-[44px] px-4 py-2 rounded-full bg-white dark:bg-teal-900/70 hover:bg-teal-50 dark:hover:bg-teal-800 border border-slate-200 dark:border-teal-500/40 text-slate-700 dark:text-teal-100 font-bold shadow-xs transition active:scale-95 text-xs shrink-0 hover:border-teal-600 dark:hover:border-teal-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700">
                    Khusus SMK
                </a>
            </div>
        </div>
    </div>

    <!-- Bottom Divider -->
    <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none pointer-events-none">
        <svg class="relative block w-full h-[30px] sm:h-[60px] md:h-[80px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z" class="fill-slate-50 dark:fill-gray-900 transition-colors duration-300"></path>
        </svg>
    </div>
</section>