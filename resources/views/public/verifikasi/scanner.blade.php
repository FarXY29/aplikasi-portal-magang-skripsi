<x-guest-layout :public-navigation="true">
    <script type="application/json" id="qr-scanner-config">@json($scannerConfig)</script>

    <div class="py-8 sm:py-12 px-4 sm:px-6 lg:px-8 w-full max-w-4xl mx-auto"
         x-data="qrScannerManager()"
         x-init="init()">

        <!-- Main Card Container -->
        <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-xl border border-slate-200/80 dark:border-gray-700 overflow-hidden">

            <!-- Card Header -->
            <div class="p-6 sm:p-8 bg-gradient-to-b from-teal-50/50 via-transparent to-transparent dark:from-teal-950/20 text-center border-b border-slate-100 dark:border-gray-700/80">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-600 text-white flex items-center justify-center mx-auto mb-4 shadow-lg shadow-teal-500/25">
                    <i class="fas fa-qrcode text-2xl"></i>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-800 dark:text-gray-100 tracking-tight font-display">
                    Verifikasi Keabsahan Sertifikat &amp; ID Card
                </h1>
                <p class="mt-2 text-xs sm:text-sm text-slate-600 dark:text-gray-300 max-w-md mx-auto leading-relaxed font-medium">
                    Pindai kode QR pada ID Card peserta magang, sertifikat resmi, unggah berkas, atau cari berdasarkan nomor registrasi Pemerintah Kota Banjarmasin.
                </p>

                <!-- Dual-Tab Navigation Buttons -->
                <div class="mt-6 inline-flex p-1.5 rounded-2xl bg-slate-100 dark:bg-gray-900/90 border border-slate-200 dark:border-gray-700/80 max-w-sm w-full">
                    <button type="button" @click="switchTab('camera')"
                            class="flex-1 min-h-[44px] py-2.5 px-4 rounded-xl text-xs font-extrabold transition-all duration-200 flex items-center justify-center gap-2"
                            :class="activeTab === 'camera' ? 'bg-white dark:bg-gray-800 text-teal-700 dark:text-teal-400 shadow-md' : 'text-slate-600 dark:text-gray-300 hover:text-slate-800 dark:hover:text-gray-200'">
                        <i class="fas fa-camera text-xs"></i>
                        <span>Pemindai QR</span>
                    </button>
                    <button type="button" @click="switchTab('manual')"
                            class="flex-1 min-h-[44px] py-2.5 px-4 rounded-xl text-xs font-extrabold transition-all duration-200 flex items-center justify-center gap-2"
                            :class="activeTab === 'manual' ? 'bg-white dark:bg-gray-800 text-teal-700 dark:text-teal-400 shadow-md' : 'text-slate-600 dark:text-gray-300 hover:text-slate-800 dark:hover:text-gray-200'">
                        <i class="fas fa-magnifying-glass text-xs"></i>
                        <span>Cari Nomor</span>
                    </button>
                </div>
            </div>

            {{-- Tab 1: Camera & File Scanner --}}
            @include('public.verifikasi._scanner-camera-tab')

            {{-- Tab 2: Manual Certificate Number Search --}}
            @include('public.verifikasi._scanner-manual-tab')

            <!-- Footer Card Note -->
            <div class="px-6 sm:px-8 py-4 bg-slate-50 dark:bg-gray-900/60 border-t border-slate-100 dark:border-gray-700/80 text-center text-slate-600 dark:text-slate-300 text-[11px] font-medium flex items-center justify-center gap-2">
                <i class="fas fa-lock text-teal-600 dark:text-teal-400 text-xs"></i>
                <span>Sistem Verifikasi Digital Terenkripsi Pemerintah Kota Banjarmasin</span>
            </div>
        </div>
    </div>
</x-guest-layout>
