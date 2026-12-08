<div class="reveal h-full flex flex-col w-full"
     style="--reveal-delay: {{ $card['reveal_delay'] }}ms"
     x-intersect.once="$el.classList.add('revealed')">
    <!-- Job Card Wrapper -->
    <div @click="openJobModal({{ $card['id'] }})"
         role="button"
         tabindex="0"
         @keydown.enter.self="openJobModal({{ $card['id'] }})"
         @keydown.space.self.prevent="openJobModal({{ $card['id'] }})"
         class="cursor-pointer group bg-white dark:bg-gray-800 rounded-[2rem] border border-slate-200/80 dark:border-gray-700 overflow-hidden hover:shadow-xl hover:border-teal-300 dark:hover:border-teal-500 hover:-translate-y-1 active:scale-[0.99] transition-all duration-300 flex flex-col h-full relative shadow-xs w-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700 focus-visible:ring-offset-2">

        <!-- Card Header Bar -->
        <div class="px-6 pt-6 pb-4 flex items-center justify-between gap-3 border-b border-slate-50 dark:border-gray-700/60 shrink-0">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center justify-center bg-teal-50 dark:bg-teal-950/60 text-teal-700 dark:text-teal-300 border border-teal-200/60 dark:border-teal-800/60 text-[10px] px-2.5 py-1 rounded-lg font-black tabular-nums">
                    #{{ $card['item_number'] }}
                </span>
                <span class="inline-flex items-center gap-1.5 bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/60 text-[10px] px-2.5 py-1 rounded-lg font-black uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400"></span>
                    {{ $card['status'] }}
                </span>

                @if($card['is_closing_soon'])
                    <span class="inline-flex items-center gap-1 bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800/60 text-[10px] px-2.5 py-1 rounded-lg font-black uppercase tracking-wider">
                        <i class="fas fa-clock text-[10px]"></i> Segera Ditutup
                    </span>
                @endif

                @if($card['is_low_quota'])
                    <span class="inline-flex items-center gap-1 bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-300 border border-rose-200/60 dark:border-rose-800/60 text-[10px] px-2.5 py-1 rounded-lg font-black uppercase tracking-wider">
                        <i class="fas fa-circle-exclamation text-[10px]"></i> Sisa {{ $card['kuota'] }} Kursi
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 bg-slate-100 dark:bg-gray-900 text-slate-600 dark:text-gray-300 border border-gray-200 dark:border-gray-700 text-[10px] px-2.5 py-1 rounded-lg font-bold">
                        <i class="fas fa-users text-[10px]"></i> Kuota: {{ $card['kuota'] }}
                    </span>
                @endif
            </div>
            <div class="text-slate-300 dark:text-gray-500 group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors shrink-0">
                <i class="fas fa-chevron-right text-xs"></i>
            </div>
        </div>

        <!-- Job Title & Icon Info -->
        <div class="p-6 pt-5 pb-4 flex items-start gap-4 shrink-0">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-600 text-white flex items-center justify-center shadow-md shadow-teal-500/20 shrink-0 font-bold text-lg">
                <i class="fas fa-briefcase"></i>
            </div>
            <div class="min-w-0 flex-grow">
                <h3 class="text-base sm:text-lg font-black text-slate-800 dark:text-gray-100 group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors duration-300 line-clamp-1 leading-snug" title="{{ $card['judul_posisi'] }}">
                    {{ $card['judul_posisi'] }}
                </h3>
                <p class="text-xs text-slate-600 dark:text-gray-300 flex items-center font-bold mt-1.5">
                    <i class="fas fa-building text-teal-700 dark:text-teal-400 mr-2 shrink-0"></i>
                    <span class="truncate">{{ $card['instansi_nama'] }}</span>
                </p>
            </div>
        </div>

        <!-- Major Requirement tags -->
        <div class="px-6 py-2 flex-grow flex flex-col justify-start">
            <div class="flex flex-wrap items-center gap-2 mb-4">
                @if($card['category_name'] !== '')
                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-[11px] font-bold bg-teal-50 dark:bg-teal-950/60 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-800/60 max-w-full">
                        <i class="fas fa-layer-group mr-2 text-teal-700 dark:text-teal-400 shrink-0"></i>
                        <span class="truncate">{{ $card['category_name'] }}</span>
                    </span>
                @endif
                @if($card['show_required_major_tag'])
                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-[11px] font-bold bg-slate-100 dark:bg-gray-900 text-slate-700 dark:text-gray-300 border border-slate-200 dark:border-gray-700 max-w-full">
                        <i class="fas fa-graduation-cap mr-2 text-teal-700 dark:text-teal-400 shrink-0"></i>
                        <span class="truncate" title="{{ $card['required_major'] }}">{{ $card['required_major'] }}</span>
                    </span>
                @endif
                @if($card['is_sma_smk'])
                    <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[10px] font-black bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800/60 shrink-0">
                        SMA/SMK
                    </span>
                @endif
            </div>

            <!-- Excerpt description -->
            <div class="prose prose-sm text-slate-600 dark:text-gray-300 text-xs sm:text-sm leading-relaxed line-clamp-2 mb-6 font-medium">
                {{ $card['excerpt'] }}
            </div>
        </div>

        <!-- Action buttons footer -->
        <div class="p-5 pt-3 bg-slate-50 dark:bg-gray-900 border-t border-slate-100 dark:border-gray-700/60 mt-auto shrink-0 flex items-center justify-between gap-3">
            @if($card['is_authenticated'])
                @if($card['is_peserta'])
                    @if($card['is_match'])
                        <a @click.stop href="{{ $card['apply_url'] }}" class="w-full bg-teal-700 hover:bg-teal-800 text-white py-3.5 px-4 rounded-2xl font-bold shadow-md active:scale-98 transition text-center text-xs uppercase tracking-wider flex items-center justify-center gap-2">
                            <span>Lamar Posisi Ini</span>
                            <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    @else
                        <div class="w-full" title="Kualifikasi yang dibutuhkan: {{ $card['req_label'] }}">
                            <button disabled class="w-full bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 py-3 px-3 rounded-2xl font-bold cursor-not-allowed text-xs flex items-center justify-center gap-1.5 uppercase tracking-wider">
                                <i class="fas fa-lock text-xs"></i>
                                <span>Syarat Tidak Sesuai</span>
                            </button>
                            <p class="text-[10px] text-center text-slate-600 dark:text-gray-300 mt-1 truncate px-1 font-medium">
                                Khusus: {{ $card['req_label_short'] }}
                            </p>
                        </div>
                    @endif
                @else
                    <button disabled class="w-full text-center text-xs font-bold text-gray-700 dark:text-gray-200 py-3.5 bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl uppercase tracking-wider">Pratinjau Portal</button>
                @endif
            @else
                <a @click.stop href="{{ $card['apply_url'] }}" class="w-full bg-slate-900 dark:bg-teal-700 hover:bg-teal-600 dark:hover:bg-teal-500 text-white py-3.5 px-4 rounded-2xl font-bold shadow-md active:scale-98 transition text-center text-xs uppercase tracking-wider flex items-center justify-center gap-2">
                    <span>Masuk &amp; Lamar</span>
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
            @endif
        </div>
    </div>
</div>
