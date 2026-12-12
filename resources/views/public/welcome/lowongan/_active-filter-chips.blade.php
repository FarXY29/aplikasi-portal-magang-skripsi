<!-- Active Filter Chips Bar (Touch-Swipeable on Mobile) -->
<div id="active-filter-chips-container">
@if(!empty($activeFilterChips))
    <div class="mb-5 p-3.5 sm:p-4 rounded-2xl bg-slate-50 dark:bg-gray-800/60 border border-slate-200/70 dark:border-gray-700/60 flex items-center gap-2 text-xs overflow-x-auto no-scrollbar scroll-smooth flex-nowrap -mx-4 px-4 sm:mx-0 sm:px-4 sm:w-full">
        <span class="font-extrabold text-slate-600 dark:text-gray-300 uppercase tracking-wider text-[10px] flex items-center gap-1.5 shrink-0 mr-1">
            <i class="fas fa-filter text-teal-700 dark:text-teal-400"></i> Filter Aktif:
        </span>

        @foreach($activeFilterChips as $chip)
            <a href="{{ $chip['href'] }}"
               data-filter-key="{{ $chip['key'] }}"
               aria-label="Hapus filter {{ trim(($chip['prefix'] ? $chip['prefix'].' ' : '').$chip['value']) }}"
               @click.prevent="removeFilter('{{ $chip['key'] }}')"
               class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-700 text-slate-700 dark:text-slate-200 font-bold {{ $chip['hover_class'] }} transition shadow-2xs group cursor-pointer">
                @if($chip['icon'])
                    <i class="fas {{ $chip['icon'] }} text-teal-700 dark:text-teal-400 text-xs"></i>
                @endif
                <span>
                    @if($chip['prefix'])
                        {{ $chip['prefix'] }}
                    @endif
                    @if($chip['italic'])
                        <em>{{ $chip['value'] }}</em>
                    @else
                        {{ $chip['value'] }}
                    @endif
                </span>
                <i class="fas fa-times text-[10px] text-slate-400 group-hover:text-rose-500 transition"></i>
            </a>
        @endforeach

        <a href="{{ route('home') }}#lowongan" @click.prevent="resetAllFilters()" class="shrink-0 text-rose-600 dark:text-rose-400 hover:underline font-bold text-xs ml-auto pl-2 cursor-pointer">
            Reset
        </a>
    </div>
@endif
</div>
