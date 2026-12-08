<!-- Quick Filter Scrollable Pills (Touch-Swipeable Ribbon on Mobile) -->
<div class="reveal flex items-center gap-2.5 sm:gap-3.5 overflow-x-auto pb-3 mb-8 no-scrollbar scroll-smooth snap-x snap-mandatory -mx-4 px-4 sm:mx-0 sm:px-0 sm:w-full" style="--reveal-delay: 200ms" x-intersect.once="$el.classList.add('revealed')">
    <span class="text-[11px] sm:text-xs font-black text-slate-600 dark:text-gray-300 uppercase tracking-wider shrink-0 mr-1 flex items-center">
        <i class="fas fa-bolt text-amber-500 mr-2"></i> Filter Cepat:
    </span>
    @foreach($quickFilterPills as $pill)
        @php
            $activeExpr = $pill['match'] === null
                ? '!filterState.jurusan && !filterState.instansi_id && !filterState.major_category_id && !filterState.search && !filterState.posisi'
                : "(filterState.jurusan || '').toLowerCase().includes('".$pill['match']."')";
        @endphp
        <button type="button"
                @click="setQuickJurusan('{{ $pill['value'] }}')"
                :class="{{ $activeExpr }} ? 'bg-gradient-to-r from-teal-700 to-emerald-700 text-white shadow-xs' : 'bg-white dark:bg-gray-800 text-slate-600 dark:text-gray-300 border border-slate-200 dark:border-gray-700 hover:border-teal-300 dark:hover:border-teal-500 hover:text-teal-600 dark:hover:text-teal-400 shadow-xs'"
                class="snap-start shrink-0 min-h-[44px] inline-flex items-center px-4 py-2.5 rounded-full text-xs font-extrabold transition duration-200 active:scale-95">
            {{ $pill['label'] }}
        </button>
    @endforeach
</div>
