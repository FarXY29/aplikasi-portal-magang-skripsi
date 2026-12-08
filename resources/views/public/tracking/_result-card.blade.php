<div class="bg-white dark:bg-gray-800 rounded-3xl p-6 sm:p-8 shadow-2xs border border-slate-200/80 dark:border-gray-700 mb-8 space-y-6 transition hover:shadow-md">
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 border-b border-slate-100 dark:border-gray-700 pb-5">
        <div class="flex flex-wrap items-center gap-2">
            <span class="px-3 py-1 rounded-xl text-xs font-black bg-teal-50 dark:bg-teal-950/60 text-teal-800 dark:text-teal-300 border border-teal-200/80 dark:border-teal-800/60 flex items-center gap-1.5 font-mono">
                <i class="fas fa-barcode"></i> <span x-text="app.nomor_registrasi"></span>
            </span>
            <span :class="app.status_badge_class" class="px-3 py-1 rounded-xl text-xs font-black uppercase border flex items-center gap-1.5">
                <i :class="'fas ' + app.status_icon"></i> <span x-text="app.status_label"></span>
            </span>
            <template x-if="app.is_automatic_placement">
                <span class="px-2.5 py-1 rounded-xl text-xs font-bold bg-teal-50 dark:bg-teal-950/60 text-teal-800 dark:text-teal-300 border border-teal-200/80 dark:border-teal-800/60">
                    <i class="fas fa-magic text-[10px]"></i> Penempatan Otomatis
                </span>
            </template>
        </div>
        <span class="text-xs text-slate-600 dark:text-gray-300 font-semibold">
            Tgl Pengajuan: <strong class="text-slate-700 dark:text-gray-300" x-text="app.tgl_daftar + ' WITA'"></strong>
        </span>
    </div>

    <!-- Target & Applicant Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-slate-50 dark:bg-gray-900/60 p-5 rounded-2xl border border-slate-200/70 dark:border-gray-700">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-600 dark:text-gray-300 mb-1">Instansi Tujuan</p>
            <h3 class="text-base font-black text-slate-900 dark:text-white leading-tight" x-text="app.instansi"></h3>
            <p class="text-xs font-bold text-teal-700 dark:text-teal-400 mt-1" x-text="'Posisi: ' + app.posisi"></p>
        </div>
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-600 dark:text-gray-300 mb-1">Data Pelamar (Tersensor)</p>
            <h4 class="text-sm font-bold text-slate-800 dark:text-gray-200" x-text="app.nama_pemohon"></h4>
            <p class="text-xs text-slate-600 dark:text-gray-300 mt-0.5" x-text="app.asal_instansi + ' • ' + app.jurusan"></p>
        </div>
    </div>

    <!-- Timeline Progress Stepper -->
    <div>
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-gray-300 mb-4 flex items-center gap-1.5">
            <i class="fas fa-route text-teal-700 dark:text-teal-400"></i> Tahapan Permohonan
        </h4>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Stage 1 -->
            <div class="p-4 rounded-2xl border transition bg-emerald-50/60 dark:bg-emerald-950/20 border-emerald-200 dark:border-emerald-900/50">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs bg-emerald-600 text-white">
                        <i class="fas fa-check text-xs"></i>
                    </div>
                    <div>
                        <h5 class="text-xs font-black text-emerald-900 dark:text-emerald-300">1. Pengajuan Berkas</h5>
                        <p class="text-[11px] text-slate-600 dark:text-gray-300 font-medium">Terkirim ke sistem</p>
                    </div>
                </div>
            </div>

            <!-- Stage 2 -->
            <div class="p-4 rounded-2xl border transition" :class="stage2CardClass(app)">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs" :class="stage2BadgeClass(app)">
                        <template x-if="app.status === 'dibatalkan'">
                            <i class="fas fa-ban text-xs"></i>
                        </template>
                        <template x-if="app.status === 'ditolak'">
                            <i class="fas fa-times text-xs"></i>
                        </template>
                        <template x-if="app.status !== 'ditolak' && app.status !== 'dibatalkan' && app.status_step > 2">
                            <i class="fas fa-check text-xs"></i>
                        </template>
                        <template x-if="app.status !== 'ditolak' && app.status !== 'dibatalkan' && app.status_step <= 2">
                            <i class="fas fa-spinner fa-spin text-xs"></i>
                        </template>
                    </div>
                    <div>
                        <h5 class="text-xs font-black text-slate-900 dark:text-gray-100">2. Verifikasi Instansi</h5>
                        <p class="text-[11px] text-slate-600 dark:text-gray-300 font-medium" x-text="stage2Subtitle(app)"></p>
                    </div>
                </div>
            </div>

            <!-- Stage 3 -->
            <div class="p-4 rounded-2xl border transition" :class="stage3CardClass(app)">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs" :class="stage3BadgeClass(app)">
                        <template x-if="app.status_step >= 3">
                            <i :class="app.status === 'ditolak' ? 'fas fa-times' : 'fas fa-check'" class="text-xs"></i>
                        </template>
                        <template x-if="app.status_step < 3">
                            <i class="fas fa-flag-checkered text-xs"></i>
                        </template>
                    </div>
                    <div>
                        <h5 class="text-xs font-black text-slate-900 dark:text-gray-100">3. Keputusan Seleksi</h5>
                        <p class="text-[11px] text-slate-600 dark:text-gray-300 font-medium" x-text="app.status_label"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Callout Info -->
    <div :class="app.status_badge_class" class="p-4 sm:p-5 rounded-2xl border">
        <div class="flex items-start gap-3">
            <i :class="'fas ' + app.status_icon" class="text-lg mt-0.5 shrink-0"></i>
            <div>
                <h4 class="text-xs font-black uppercase tracking-wider mb-1" x-text="'Informasi Status: ' + app.status_label"></h4>
                <p class="text-xs sm:text-sm font-medium leading-relaxed" x-text="app.status_desc"></p>
                <template x-if="app.periode_mulai && app.periode_selesai">
                    <p class="text-xs font-bold mt-2">
                        <i class="far fa-calendar-alt mr-1"></i> Periode Magang: <span x-text="app.periode_mulai + ' s/d ' + app.periode_selesai"></span>
                    </p>
                </template>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
        @auth
            <a href="{{ route('dashboard') }}" class="min-h-[44px] px-5 py-2.5 bg-teal-700 hover:bg-teal-800 text-white rounded-xl text-xs font-bold shadow-2xs transition flex items-center gap-2">
                <i class="fas fa-columns"></i> Masuk ke Dashboard Saya &rarr;
            </a>
        @else
            <a href="{{ route('login') }}" class="min-h-[44px] px-5 py-2.5 bg-teal-700 hover:bg-teal-800 text-white rounded-xl text-xs font-bold shadow-2xs transition flex items-center gap-2">
                <i class="fas fa-sign-in-alt"></i> Masuk Akun untuk Cetak LoA &amp; ID Card
            </a>
        @endauth
    </div>
</div>
