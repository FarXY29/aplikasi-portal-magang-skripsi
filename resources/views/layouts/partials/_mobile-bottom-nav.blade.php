@php
    $bottomItems = $mobileBottomItems ?? [];
@endphp

<!-- MOBILE BOTTOM NAVIGATION BAR (< md) -->
<nav aria-label="Navigasi Bawah Mobile"
     class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 dark:bg-slate-950/95 backdrop-blur-xl border-t border-slate-200/80 dark:border-slate-800/90 shadow-[0_-4px_20px_rgba(15,23,42,0.05)] px-2 py-1.5 flex items-center justify-around pb-safe">

    @foreach($bottomItems as $item)
        @php
            $badgeCount = (int) ($item['badge'] ?? 0);
            $badgeText = $badgeCount > 99 ? '99+' : (string) $badgeCount;
        @endphp
        <a href="{{ $item['href'] }}"
           @if($item['active']) aria-current="page" @endif
           class="flex flex-col items-center justify-center min-w-[3.75rem] py-1 rounded-xl transition-colors {{ $item['active'] ? 'text-teal-700 dark:text-teal-300 font-semibold' : 'text-slate-500 dark:text-slate-400 font-medium hover:text-slate-800 dark:hover:text-slate-200' }}">
            <div class="relative flex items-center justify-center w-9 h-7 rounded-xl transition-colors {{ $item['active'] ? 'bg-teal-50 dark:bg-teal-500/15 text-teal-600 dark:text-teal-400' : '' }}">
                <i class="{{ $item['icon'] }} text-[15px]" aria-hidden="true"></i>
                @if($badgeCount > 0)
                    <span class="absolute -top-1 -right-1.5 min-w-[16px] h-4 px-1 rounded-full bg-teal-600 dark:bg-teal-500 text-white dark:text-slate-950 text-[9px] font-bold tabular-nums flex items-center justify-center leading-none ring-2 ring-white dark:ring-slate-950"
                          aria-label="{{ $badgeCount }} perlu ditinjau">
                        {{ $badgeText }}
                    </span>
                @endif
            </div>
            <span class="text-[10px] mt-0.5 tracking-tight leading-none truncate max-w-[4.25rem]">{{ $item['label'] }}</span>
        </a>
    @endforeach

    <!-- Tombol Menu: Membuka Unified Slide-Over Sidebar Drawer -->
    <button type="button"
            @click="sidebarOpen = true"
            :aria-expanded="sidebarOpen ? 'true' : 'false'"
            aria-controls="app-sidebar"
            class="flex flex-col items-center justify-center min-w-[3.75rem] py-1 rounded-xl transition-colors text-slate-500 dark:text-slate-400 font-medium hover:text-slate-800 dark:hover:text-slate-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-500/70">
        <div class="relative flex items-center justify-center w-9 h-7 rounded-xl">
            <i class="fas fa-bars text-[15px]" aria-hidden="true"></i>
        </div>
        <span class="text-[10px] mt-0.5 tracking-tight leading-none">Menu</span>
    </button>
</nav>
