<!-- Quick Filter Pills (Wraps cleanly on Desktop, Touch-Swipeable with Edge Fade on Mobile) -->
@if(count($quickFilterPills ?? []) > 1)
    <div class="mb-8 w-full" role="group" aria-label="Filter cepat lowongan magang">
        <div class="relative">
            <div class="flex items-center gap-2.5 overflow-x-auto sm:overflow-visible sm:flex-wrap pb-2 sm:pb-0 pr-8 sm:pr-0 no-scrollbar scroll-smooth snap-x snap-mandatory -mx-4 px-4 sm:mx-0 sm:px-0 w-[calc(100%+2rem)] sm:w-full">
                <span class="text-[11px] sm:text-xs font-black text-slate-600 dark:text-gray-300 uppercase tracking-wider shrink-0 mr-1 flex items-center">
                    <i class="fas fa-bolt text-amber-500 mr-2" aria-hidden="true"></i> Filter Cepat:
                </span>

                @foreach($quickFilterPills as $pill)
                    @php
                        $pillType = $pill['type'] ?? 'jurusan';
                        if ($pillType === 'reset') {
                            $activeExpr = '!filterState.jurusan && !filterState.instansi_id && !filterState.major_category_id && !filterState.search && !filterState.posisi';
                            $clickExpr = 'resetAllFilters()';
                        } elseif ($pillType === 'category') {
                            $activeExpr = "String(filterState.major_category_id) === '".e($pill['value'])."'";
                            $clickExpr = "toggleQuickCategory('".e($pill['value'])."')";
                        } else {
                            $matchToken = e((string) ($pill['match'] ?? strtolower($pill['value'])));
                            $activeExpr = "(filterState.jurusan || '').toLowerCase().includes('".$matchToken."')";
                            $clickExpr = "toggleQuickJurusan('".e($pill['value'])."')";
                        }
                    @endphp
                    <button type="button"
                            @click="{{ $clickExpr }}"
                            :aria-pressed="{{ $activeExpr }} ? 'true' : 'false'"
                            :class="{{ $activeExpr }} ? 'bg-gradient-to-r from-teal-700 to-emerald-700 text-white border-transparent shadow-xs' : 'bg-white dark:bg-gray-800 text-slate-600 dark:text-gray-300 border-slate-200 dark:border-gray-700 hover:border-teal-300 dark:hover:border-teal-500 hover:text-teal-600 dark:hover:text-teal-400 shadow-xs'"
                            class="snap-start shrink-0 min-h-[42px] inline-flex items-center gap-2 px-4 py-2 rounded-full border text-xs font-extrabold transition duration-200 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700 dark:focus-visible:ring-teal-400">
                        <span>{{ $pill['label'] }}</span>
                        @if(isset($pill['count']))
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-black tabular-nums leading-none transition-colors"
                                  :class="{{ $activeExpr }} ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-gray-700 text-slate-600 dark:text-gray-300'">
                                {{ $pill['count'] }}
                            </span>
                        @endif
                    </button>
                @endforeach
            </div>

            <!-- Subtle Right-Edge Fade Indicator on Mobile Swipe Track -->
            <div class="sm:hidden pointer-events-none absolute inset-y-0 -right-4 w-10 bg-gradient-to-l from-slate-50 via-slate-50/80 dark:from-gray-900 dark:via-gray-900/80 to-transparent" aria-hidden="true"></div>
        </div>
    </div>
@endif
