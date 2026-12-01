<!-- Alur & Tahapan Pendaftaran Magang (SIMAGANG Pemkot Banjarmasin) -->
<section id="langkah" class="bg-white dark:bg-gray-800/40 border-y border-slate-200/70 dark:border-gray-800 py-14 sm:py-20 scroll-mt-20 w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            <!-- Left Column: Section Intro + Assurance Card -->
            <div class="lg:col-span-5 space-y-6">
                <div class="reveal" style="--reveal-delay: 0ms" x-intersect.once="$el.classList.add('revealed')">
                    <div class="flex items-center gap-2 text-xs font-bold tracking-widest text-teal-700 dark:text-teal-400 uppercase mb-3">
                        <i class="fas fa-route text-teal-700 dark:text-teal-400 text-xs"></i>
                        <span>ALUR PENDAFTARAN</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight font-display leading-tight">
                        Tahapan transparan menuju pengalaman magang
                    </h2>
                    <p class="text-slate-600 dark:text-slate-300 text-sm sm:text-base mt-3 leading-relaxed">
                        Empat tahapan terpadu dari registrasi berkas, pemilihan formasi dinas, validasi kuota, hingga penerbitan sertifikat digital bertanda QR Pemerintah Kota Banjarmasin.
                    </p>
                </div>

                <!-- Assurance & Direct Action Card -->
                <div class="reveal p-5 sm:p-6 bg-slate-50 dark:bg-gray-800 rounded-2xl border border-slate-200/90 dark:border-gray-700 space-y-4 shadow-2xs" style="--reveal-delay: 150ms" x-intersect.once="$el.classList.add('revealed')">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-950/80 border border-teal-200/80 dark:border-teal-800/80 flex items-center justify-center text-teal-700 dark:text-teal-400 shrink-0">
                            <i class="fas fa-shield-halved text-base"></i>
                        </div>
                        <div>
                            <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white leading-tight font-display">
                                Layanan Publik Bebas Biaya
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-1 leading-relaxed">
                                Seluruh proses pendaftaran, seleksi instansi dinas, verifikasi berkas, hingga penerbitan e-sertifikat tidak dipungut biaya apapun.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-slate-200/70 dark:border-gray-700">
                        <a href="{{ route('tracking.index') }}" class="inline-flex items-center gap-2 min-h-[44px] text-xs font-semibold text-slate-700 dark:text-slate-200 hover:text-teal-700 dark:hover:text-teal-400 bg-white dark:bg-gray-700/70 hover:bg-slate-100 dark:hover:bg-gray-700 border border-slate-200 dark:border-gray-600 px-4 py-2.5 rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700">
                            <i class="fas fa-radar text-xs text-teal-700 dark:text-teal-400"></i>
                            <span>Lacak Permohonan</span>
                        </a>
                        @auth
                            <a href="#lowongan" class="inline-flex items-center gap-2 min-h-[44px] text-xs font-bold text-white bg-teal-700 hover:bg-teal-800 active:bg-teal-900 px-4 py-2.5 rounded-xl transition-all shadow-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700 focus-visible:ring-offset-2">
                                <span>Lihat Lowongan Magang</span>
                                <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        @else
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 min-h-[44px] text-xs font-bold text-white bg-teal-700 hover:bg-teal-800 active:bg-teal-900 px-4 py-2.5 rounded-xl transition-all shadow-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700 focus-visible:ring-offset-2">
                                    <span>Daftar Akun Baru</span>
                                    <i class="fas fa-arrow-right text-[10px]"></i>
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Right Column: Vertical Timeline Steps -->
            <div class="lg:col-span-7">
                <ol class="relative space-y-5 border-l-2 border-slate-200 dark:border-gray-700 pl-6 sm:pl-8 ml-3">
                    <!-- Step 1 -->
                    <li class="reveal relative bg-slate-50/70 dark:bg-gray-800/80 rounded-2xl border border-slate-200/90 dark:border-gray-700 p-5" style="--reveal-delay: 0ms" x-intersect.once="$el.classList.add('revealed')">
                        <span class="absolute -left-[2.15rem] sm:-left-[2.65rem] top-5 w-7 h-7 rounded-full bg-teal-700 text-white font-mono text-xs font-bold flex items-center justify-center ring-4 ring-white dark:ring-gray-900">1</span>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <h3 class="text-base font-bold text-slate-900 dark:text-white font-display">Registrasi &amp; Biodata</h3>
                            <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-300 bg-white dark:bg-gray-700 border border-slate-200 dark:border-gray-600 px-2.5 py-0.5 rounded-md">Akun &amp; Profil Siap</span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                            Daftarkan akun menggunakan email aktif dan NIK. Lengkapi asal instansi pendidikan, jurusan, serta unggah berkas persyaratan dasar.
                        </p>
                    </li>

                    <!-- Step 2 -->
                    <li class="reveal relative bg-slate-50/70 dark:bg-gray-800/80 rounded-2xl border border-slate-200/90 dark:border-gray-700 p-5" style="--reveal-delay: 80ms" x-intersect.once="$el.classList.add('revealed')">
                        <span class="absolute -left-[2.15rem] sm:-left-[2.65rem] top-5 w-7 h-7 rounded-full bg-teal-700 text-white font-mono text-xs font-bold flex items-center justify-center ring-4 ring-white dark:ring-gray-900">2</span>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <h3 class="text-base font-bold text-slate-900 dark:text-white font-display">Pilih Instansi</h3>
                            <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-300 bg-white dark:bg-gray-700 border border-slate-200 dark:border-gray-600 px-2.5 py-0.5 rounded-md">Formasi &amp; Slot Terpilih</span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                            Eksplorasi posisi di dinas, badan, atau kecamatan Pemkot Banjarmasin yang sesuai kualifikasi jurusan dan tentukan rentang jadwal magang.
                        </p>
                    </li>

                    <!-- Step 3 -->
                    <li class="reveal relative bg-slate-50/70 dark:bg-gray-800/80 rounded-2xl border border-slate-200/90 dark:border-gray-700 p-5" style="--reveal-delay: 160ms" x-intersect.once="$el.classList.add('revealed')">
                        <span class="absolute -left-[2.15rem] sm:-left-[2.65rem] top-5 w-7 h-7 rounded-full bg-teal-700 text-white font-mono text-xs font-bold flex items-center justify-center ring-4 ring-white dark:ring-gray-900">3</span>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <h3 class="text-base font-bold text-slate-900 dark:text-white font-display">Validasi &amp; Konfirmasi</h3>
                            <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-300 bg-white dark:bg-gray-700 border border-slate-200 dark:border-gray-600 px-2.5 py-0.5 rounded-md">Surat Penerimaan Resmi</span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                            Admin instansi memvalidasi berkas dan sisa kuota. Anda dapat memantau status seleksi kapan saja melalui halaman pelacakan mandiri.
                        </p>
                    </li>

                    <!-- Step 4 -->
                    <li class="reveal relative bg-teal-50/60 dark:bg-teal-950/30 rounded-2xl border border-teal-600/40 dark:border-teal-500/50 p-5" style="--reveal-delay: 240ms" x-intersect.once="$el.classList.add('revealed')">
                        <span class="absolute -left-[2.15rem] sm:-left-[2.65rem] top-5 w-7 h-7 rounded-full bg-emerald-700 text-white font-mono text-xs font-bold flex items-center justify-center ring-4 ring-white dark:ring-gray-900">4</span>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <h3 class="text-base font-bold text-slate-900 dark:text-white font-display">Presensi &amp; E-Sertifikat</h3>
                            <span class="text-[11px] font-bold text-teal-800 dark:text-teal-200 bg-teal-100 dark:bg-teal-950/80 border border-teal-300 dark:border-teal-800 px-2.5 py-0.5 rounded-md">Sertifikat QR Sah</span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                            Jalani masa magang dengan presensi digital GPS dan logbook harian hingga penerbitan sertifikat elektronik resmi bertanda QR terverifikasi.
                        </p>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>
