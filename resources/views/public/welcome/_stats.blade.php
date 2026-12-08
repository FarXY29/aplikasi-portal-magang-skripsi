<!-- Compact Portal Summary Strip -->
<section aria-label="Ringkasan Data Portal" class="relative z-20 -mt-10 sm:-mt-14 px-4 w-full">
    <div class="max-w-6xl mx-auto w-full">
        <div class="reveal bg-white dark:bg-gray-800 rounded-2xl shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-200/90 dark:border-gray-700 grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 lg:divide-x divide-slate-100 dark:divide-gray-700/80 overflow-hidden" style="--reveal-delay: 0ms" x-intersect.once="$el.classList.add('revealed')">
            @foreach($statsCards as $stat)
                <div class="p-4 sm:p-6 flex items-center gap-3.5 sm:gap-4 min-w-0">
                    <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl flex items-center justify-center shrink-0 {{ $stat['icon_box_class'] }}">
                        <i class="fas {{ $stat['icon'] }} text-base sm:text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight truncate leading-none font-display mb-1"
                             x-data="countUp({{ $stat['value'] }})"
                             x-intersect.once="start()"
                             x-text="display">{{ $stat['value'] }}</div>
                        <div class="text-slate-600 dark:text-slate-300 text-[11px] sm:text-xs font-bold uppercase tracking-wider truncate">{{ $stat['label'] }}</div>
                        <div class="text-[11px] text-slate-600 dark:text-slate-400 truncate mt-0.5">{{ $stat['sublabel'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
