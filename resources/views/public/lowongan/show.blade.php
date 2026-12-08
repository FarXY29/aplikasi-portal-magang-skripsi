<x-guest-layout :public-navigation="true">
    <div class="w-full max-w-4xl mx-auto py-6 pb-28 md:pb-8 px-4 sm:px-6"
         x-data="shareLink(@js($detail['share_meta']))">

        <!-- Breadcrumb / Back button & Share -->
        <div class="mb-6 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}#lowongan" class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-teal-700 dark:text-teal-400 hover:text-teal-700 dark:hover:text-teal-300 bg-teal-50 dark:bg-teal-950/60 min-h-[44px] px-4 py-2.5 rounded-xl border border-teal-200 dark:border-teal-800/60 transition shadow-2xs">
                <i class="fas fa-arrow-left text-xs"></i>
                <span>Kembali ke Daftar Lowongan</span>
            </a>

            <button @click="share()"
                    type="button"
                    class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 dark:text-slate-300 hover:text-teal-600 dark:hover:text-teal-400 bg-white dark:bg-gray-800 min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-200 dark:border-gray-700 transition shadow-2xs cursor-pointer"
                    title="Bagikan lowongan ini">
                <i :class="copied ? 'fas fa-check text-emerald-500' : 'fas fa-share-nodes text-teal-700 dark:text-teal-400'"></i>
                <span x-text="copied ? 'Tersalin!' : 'Bagikan'">Bagikan</span>
            </button>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-xl border border-slate-200/80 dark:border-gray-700 overflow-hidden">
            {{-- Header Card & Quick Info Grid --}}
            @include('public.lowongan._header', ['detail' => $detail])

            <!-- Content Details -->
            <div class="p-6 sm:p-8 space-y-6">
                @if($detail['is_peserta'])
                    <!-- Qualification Match Feedback Card -->
                    @if($detail['is_match'])
                        <div class="p-4 sm:p-5 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/60 flex items-center gap-3.5 shadow-2xs">
                            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                                <i class="fas fa-check text-base"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-black text-emerald-900 dark:text-emerald-200 uppercase tracking-wider">Kualifikasi Sesuai</h4>
                                <p class="text-xs text-emerald-800/90 dark:text-emerald-300/90 mt-0.5 font-medium leading-relaxed">
                                    Jurusan Anda memenuhi syarat untuk mendaftar posisi magang ini.
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="p-4 sm:p-5 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60 flex items-center gap-3.5 shadow-2xs">
                            <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-sm">
                                <i class="fas fa-lock text-base"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-black text-amber-900 dark:text-amber-200 uppercase tracking-wider">Kualifikasi Tidak Sesuai</h4>
                                <p class="text-xs text-amber-800/90 dark:text-amber-300/90 mt-0.5 font-medium leading-relaxed">
                                    Posisi ini membutuhkan kualifikasi khusus: <strong>{{ $detail['req_label'] }}</strong>.
                                </p>
                            </div>
                        </div>
                    @endif
                @endif

                <!-- Deskripsi Pekerjaan -->
                <div class="space-y-3">
                    <h3 class="text-xs sm:text-sm font-extrabold text-slate-800 dark:text-gray-100 uppercase tracking-wider flex items-center gap-2">
                        <i class="fas fa-file-lines text-teal-700 dark:text-teal-400"></i> Deskripsi Pekerjaan
                    </h3>
                    <div class="prose prose-sm dark:prose-invert max-w-none text-slate-600 dark:text-gray-300 bg-slate-50 dark:bg-gray-900/50 p-6 rounded-2xl border border-slate-100 dark:border-gray-700/70 text-xs sm:text-sm font-medium leading-relaxed">
                        {!! $detail['deskripsi_html'] !!}
                    </div>
                </div>

                <!-- Persyaratan Khusus -->
                @if($detail['persyaratan_html'] !== null)
                    <div class="space-y-3">
                        <h3 class="text-xs sm:text-sm font-extrabold text-slate-800 dark:text-gray-100 uppercase tracking-wider flex items-center gap-2">
                            <i class="fas fa-list-check text-teal-700 dark:text-teal-400"></i> Persyaratan Khusus
                        </h3>
                        <div class="prose prose-sm dark:prose-invert max-w-none text-slate-600 dark:text-gray-300 bg-slate-50 dark:bg-gray-900/50 p-6 rounded-2xl border border-slate-100 dark:border-gray-700/70 text-xs sm:text-sm font-medium leading-relaxed">
                            {!! $detail['persyaratan_html'] !!}
                        </div>
                    </div>
                @endif

                {{-- Informasi Penempatan & Kantor --}}
                @if($detail['instansi'] !== null)
                    @include('public.lowongan._office-info', ['instansi' => $detail['instansi']])
                @endif
            </div>

            <!-- Desktop Footer Actions -->
            <div class="px-6 sm:px-8 py-5 border-t border-slate-100 dark:border-gray-700 bg-gray-50/80 dark:bg-gray-900/80 hidden md:flex items-center justify-between gap-4">
                <a href="{{ route('home') }}#lowongan" class="px-5 py-3 bg-white hover:bg-gray-100 dark:bg-gray-800 dark:hover:bg-gray-700 text-slate-700 dark:text-gray-200 border border-slate-200 dark:border-gray-700 rounded-xl font-bold transition text-xs uppercase tracking-wider shadow-2xs">
                    <i class="fas fa-arrow-left mr-1.5"></i> Kembali
                </a>

                @include('public.lowongan._apply-action', ['detail' => $detail, 'variant' => 'desktop'])
            </div>
        </div>

        <!-- Mobile Sticky Bottom Action Bar -->
        <div class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white dark:bg-gray-900 border-t border-slate-200/80 dark:border-gray-800 p-4 pb-[calc(1rem+env(safe-area-inset-bottom,0px))] shadow-2xl flex items-center justify-between gap-3">
            <a href="{{ route('home') }}#lowongan" class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0 active:scale-95 transition" title="Kembali">
                <i class="fas fa-arrow-left text-sm"></i>
            </a>

            <div class="flex-grow">
                @include('public.lowongan._apply-action', ['detail' => $detail, 'variant' => 'mobile'])
            </div>
        </div>
    </div>
</x-guest-layout>
