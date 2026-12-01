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
                        <i class="fas fa-radar text-teal-700 dark:text-teal-400"></i>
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
                <!-- FAQ Item 1 -->
                <div class="reveal bg-white dark:bg-gray-800 rounded-2xl border border-slate-200/80 dark:border-gray-700/50 overflow-hidden transition-all duration-300 shadow-sm w-full" style="--reveal-delay: 0ms" x-intersect.once="$el.classList.add('revealed')">
                    <button type="button" @click="activeFaq = (activeFaq === 1 ? null : 1)" :aria-expanded="activeFaq === 1 ? 'true' : 'false'" aria-controls="faq-panel-1" class="w-full min-h-[44px] text-left p-5 sm:p-6 font-bold text-slate-800 dark:text-slate-200 flex items-center justify-between hover:bg-slate-50/70 dark:hover:bg-gray-800 active:bg-slate-100 dark:active:bg-gray-800 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-teal-700 dark:focus-visible:ring-teal-400 text-sm sm:text-base cursor-pointer">
                        <span class="pr-6">Siapa saja yang boleh mendaftar magang di Pemkot Banjarmasin?</span>
                        <i class="fas fa-chevron-down shrink-0 transition-transform duration-300" :class="{ 'rotate-180 text-teal-700 dark:text-teal-400': activeFaq === 1, 'text-slate-600 dark:text-slate-300': activeFaq !== 1 }"></i>
                    </button>
                    <div id="faq-panel-1" x-show="activeFaq === 1" x-cloak x-collapse class="px-5 sm:px-6 pb-6 border-t border-slate-100 dark:border-gray-700/50 pt-4 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Siswa aktif SMA/SMK sederajat dan mahasiswa aktif program diploma (D3/D4) maupun sarjana (S1) dari lembaga pendidikan mana pun dipersilakan mendaftar, dengan ketentuan jurusan sesuai kualifikasi lowongan dinas terkait.
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="reveal bg-white dark:bg-gray-800 rounded-2xl border border-slate-200/80 dark:border-gray-700/50 overflow-hidden transition-all duration-300 shadow-sm w-full" style="--reveal-delay: 80ms" x-intersect.once="$el.classList.add('revealed')">
                    <button type="button" @click="activeFaq = (activeFaq === 2 ? null : 2)" :aria-expanded="activeFaq === 2 ? 'true' : 'false'" aria-controls="faq-panel-2" class="w-full min-h-[44px] text-left p-5 sm:p-6 font-bold text-slate-800 dark:text-slate-200 flex items-center justify-between hover:bg-slate-50/70 dark:hover:bg-gray-800 active:bg-slate-100 dark:active:bg-gray-800 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-teal-700 dark:focus-visible:ring-teal-400 text-sm sm:text-base cursor-pointer">
                        <span class="pr-6">Bagaimana jika kuota lowongan yang saya inginkan sudah penuh?</span>
                        <i class="fas fa-chevron-down shrink-0 transition-transform duration-300" :class="{ 'rotate-180 text-teal-700 dark:text-teal-400': activeFaq === 2, 'text-slate-600 dark:text-slate-300': activeFaq !== 2 }"></i>
                    </button>
                    <div id="faq-panel-2" x-show="activeFaq === 2" x-cloak x-collapse class="px-5 sm:px-6 pb-6 border-t border-slate-100 dark:border-gray-700/50 pt-4 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Jangan khawatir! Sistem menyediakan opsi <strong>Daftar Tunggu (Waiting List)</strong> pada posisi tersebut jika ada peserta yang membatalkan diri, atau Anda dapat menggunakan fitur <strong>Penempatan Otomatis</strong> untuk dicarikan lowongan relevan lain yang masih memiliki kuota terbuka.
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="reveal bg-white dark:bg-gray-800 rounded-2xl border border-slate-200/80 dark:border-gray-700/50 overflow-hidden transition-all duration-300 shadow-sm w-full" style="--reveal-delay: 160ms" x-intersect.once="$el.classList.add('revealed')">
                    <button type="button" @click="activeFaq = (activeFaq === 3 ? null : 3)" :aria-expanded="activeFaq === 3 ? 'true' : 'false'" aria-controls="faq-panel-3" class="w-full min-h-[44px] text-left p-5 sm:p-6 font-bold text-slate-800 dark:text-slate-200 flex items-center justify-between hover:bg-slate-50/70 dark:hover:bg-gray-800 active:bg-slate-100 dark:active:bg-gray-800 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-teal-700 dark:focus-visible:ring-teal-400 text-sm sm:text-base cursor-pointer">
                        <span class="pr-6">Bagaimana cara memantau progres status lamaran saya?</span>
                        <i class="fas fa-chevron-down shrink-0 transition-transform duration-300" :class="{ 'rotate-180 text-teal-700 dark:text-teal-400': activeFaq === 3, 'text-slate-600 dark:text-slate-300': activeFaq !== 3 }"></i>
                    </button>
                    <div id="faq-panel-3" x-show="activeFaq === 3" x-cloak x-collapse class="px-5 sm:px-6 pb-6 border-t border-slate-100 dark:border-gray-700/50 pt-4 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Anda dapat memantau secara publik tanpa login melalui menu <strong>Lacak Permohonan</strong> dengan memasukkan Nomor Registrasi unik (format: <code>REG-YYYYMM-XXXXX</code>) yang diberikan setelah mendaftar, atau masuk ke dashboard peserta untuk melihat riwayat status lengkap.
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="reveal bg-white dark:bg-gray-800 rounded-2xl border border-slate-200/80 dark:border-gray-700/50 overflow-hidden transition-all duration-300 shadow-sm w-full" style="--reveal-delay: 240ms" x-intersect.once="$el.classList.add('revealed')">
                    <button type="button" @click="activeFaq = (activeFaq === 4 ? null : 4)" :aria-expanded="activeFaq === 4 ? 'true' : 'false'" aria-controls="faq-panel-4" class="w-full min-h-[44px] text-left p-5 sm:p-6 font-bold text-slate-800 dark:text-slate-200 flex items-center justify-between hover:bg-slate-50/70 dark:hover:bg-gray-800 active:bg-slate-100 dark:active:bg-gray-800 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-teal-700 dark:focus-visible:ring-teal-400 text-sm sm:text-base cursor-pointer">
                        <span class="pr-6">Apakah saya akan mendapatkan sertifikat resmi setelah selesai magang?</span>
                        <i class="fas fa-chevron-down shrink-0 transition-transform duration-300" :class="{ 'rotate-180 text-teal-700 dark:text-teal-400': activeFaq === 4, 'text-slate-600 dark:text-slate-300': activeFaq !== 4 }"></i>
                    </button>
                    <div id="faq-panel-4" x-show="activeFaq === 4" x-cloak x-collapse class="px-5 sm:px-6 pb-6 border-t border-slate-100 dark:border-gray-700/50 pt-4 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Ya. Peserta yang menyelesaikan program magang secara tertib, mengisi jurnal harian (logbook), dan dinilai baik oleh pembimbing lapangan akan memperoleh sertifikat elektronik resmi bertanda tangan digital dan ber-QR code unik yang diakui Pemerintah Kota Banjarmasin.
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div class="reveal bg-white dark:bg-gray-800 rounded-2xl border border-slate-200/80 dark:border-gray-700/50 overflow-hidden transition-all duration-300 shadow-sm w-full" style="--reveal-delay: 320ms" x-intersect.once="$el.classList.add('revealed')">
                    <button type="button" @click="activeFaq = (activeFaq === 5 ? null : 5)" :aria-expanded="activeFaq === 5 ? 'true' : 'false'" aria-controls="faq-panel-5" class="w-full min-h-[44px] text-left p-5 sm:p-6 font-bold text-slate-800 dark:text-slate-200 flex items-center justify-between hover:bg-slate-50/70 dark:hover:bg-gray-800 active:bg-slate-100 dark:active:bg-gray-800 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-teal-700 dark:focus-visible:ring-teal-400 text-sm sm:text-base cursor-pointer">
                        <span class="pr-6">Bagaimana cara memverifikasi keaslian sertifikat magang?</span>
                        <i class="fas fa-chevron-down shrink-0 transition-transform duration-300" :class="{ 'rotate-180 text-teal-700 dark:text-teal-400': activeFaq === 5, 'text-slate-600 dark:text-slate-300': activeFaq !== 5 }"></i>
                    </button>
                    <div id="faq-panel-5" x-show="activeFaq === 5" x-cloak x-collapse class="px-5 sm:px-6 pb-6 border-t border-slate-100 dark:border-gray-700/50 pt-4 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Siapa pun (termasuk kampus atau calon pemberi kerja) dapat memverifikasi keabsahan sertifikat melalui menu <strong>Pindai QR</strong> di portal ini dengan kamera smartphone, mengunggah berkas sertifikat, atau mencari langsung berdasarkan nomor registrasi sertifikat.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
