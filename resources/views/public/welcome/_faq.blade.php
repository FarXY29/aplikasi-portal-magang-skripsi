<!-- FAQ Section -->
<section id="faq" class="bg-slate-50 dark:bg-gray-900/40 border-b border-slate-200/70 dark:border-gray-800 py-14 sm:py-20 scroll-mt-20 w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <div class="reveal lg:col-span-4 space-y-4" style="--reveal-delay: 0ms" x-intersect.once="$el.classList.add('revealed')">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight font-display">Pertanyaan Populer (FAQ)</h2>
                <p class="text-slate-600 dark:text-slate-300 text-sm sm:text-base leading-relaxed">
                    Jawaban ringkas untuk pertanyaan yang paling sering diajukan seputar pendaftaran, pelacakan, dan sertifikat magang di Pemerintah Kota Banjarmasin.
                </p>
                <div class="pt-2 flex flex-wrap gap-2.5">
                    <a href="{{ route('tracking.index') }}" class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2.5 rounded-xl bg-white dark:bg-gray-800 border border-slate-200 dark:border-gray-700 text-xs font-bold text-slate-700 dark:text-slate-200 hover:border-teal-600 hover:text-teal-700 dark:hover:text-teal-400 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700">
                        <i class="fas fa-magnifying-glass-location text-teal-700 dark:text-teal-400" aria-hidden="true"></i>
                        <span>Lacak Permohonan</span>
                    </a>
                    <a href="{{ route('qr.scanner') }}" class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2.5 rounded-xl bg-white dark:bg-gray-800 border border-slate-200 dark:border-gray-700 text-xs font-bold text-slate-700 dark:text-slate-200 hover:border-teal-600 hover:text-teal-700 dark:hover:text-teal-400 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700">
                        <i class="fas fa-qrcode text-teal-700 dark:text-teal-400"></i>
                        <span>Verifikasi QR</span>
                    </a>
                </div>
            </div>

            <!-- FAQ Accordion wrapper -->
            <div x-data="{ activeFaq: null }" class="lg:col-span-8 space-y-3.5 w-full">
                @foreach($faqItems as $faq)
                    <div class="reveal bg-white dark:bg-gray-800 rounded-2xl border border-slate-200/80 dark:border-gray-700/50 overflow-hidden transition-all duration-300 shadow-sm w-full"
                         style="--reveal-delay: {{ $faq['delay'] }}ms"
                         x-intersect.once="$el.classList.add('revealed')">
                        <h3>
                            <button type="button"
                                    id="faq-trigger-{{ $faq['id'] }}"
                                    @click="activeFaq = (activeFaq === {{ $faq['id'] }} ? null : {{ $faq['id'] }})"
                                    :aria-expanded="activeFaq === {{ $faq['id'] }} ? 'true' : 'false'"
                                    aria-controls="faq-panel-{{ $faq['id'] }}"
                                    class="w-full min-h-[44px] text-left p-5 sm:p-6 font-bold text-slate-800 dark:text-slate-200 flex items-center justify-between hover:bg-slate-50/70 dark:hover:bg-gray-800 active:bg-slate-100 dark:active:bg-gray-800 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-teal-700 dark:focus-visible:ring-teal-400 text-sm sm:text-base cursor-pointer">
                                <span class="pr-6">{{ $faq['question'] }}</span>
                                <i class="fas fa-chevron-down shrink-0 transition-transform duration-300"
                                   :class="{ 'rotate-180 text-teal-700 dark:text-teal-400': activeFaq === {{ $faq['id'] }}, 'text-slate-600 dark:text-slate-300': activeFaq !== {{ $faq['id'] }} }"
                                   aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div id="faq-panel-{{ $faq['id'] }}"
                             role="region"
                             aria-labelledby="faq-trigger-{{ $faq['id'] }}"
                             x-show="activeFaq === {{ $faq['id'] }}"
                             x-cloak
                             x-collapse
                             class="px-5 sm:px-6 pb-6 border-t border-slate-100 dark:border-gray-700/50 pt-4 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                            {!! $faq['answer_html'] !!}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
