<!-- Tab 1: Camera & File Scanner -->
<div x-show="activeTab === 'camera'" class="p-6 sm:p-8 space-y-6">

    <!-- Viewfinder Screen -->
    <div class="relative mx-auto border-2 border-teal-500/40 dark:border-teal-500/30 rounded-3xl overflow-hidden shadow-xl bg-slate-950 aspect-square max-w-sm w-full">

        <!-- Camera Feed Target -->
        <div id="qr-reader" class="w-full h-full"></div>

        <!-- Scanning Overlay (Visible When Camera Active) -->
        <div id="scanner-overlay" x-show="isScanning" x-cloak class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
            <!-- Frame Corner Brackets -->
            <div class="w-56 h-56 relative flex items-center justify-center">
                <div class="absolute -top-1 -left-1 w-6 h-6 border-t-4 border-l-4 border-teal-400 rounded-tl-lg shadow-[0_0_10px_#2dd4bf]"></div>
                <div class="absolute -top-1 -right-1 w-6 h-6 border-t-4 border-r-4 border-teal-400 rounded-tr-lg shadow-[0_0_10px_#2dd4bf]"></div>
                <div class="absolute -bottom-1 -left-1 w-6 h-6 border-b-4 border-l-4 border-teal-400 rounded-bl-lg shadow-[0_0_10px_#2dd4bf]"></div>
                <div class="absolute -bottom-1 -right-1 w-6 h-6 border-b-4 border-r-4 border-teal-400 rounded-br-lg shadow-[0_0_10px_#2dd4bf]"></div>

                <!-- Laser Line Animation -->
                <div class="absolute w-full h-0.5 bg-gradient-to-r from-transparent via-teal-400 to-transparent left-0 laser-line shadow-[0_0_12px_#2dd4bf]"></div>
            </div>
            <span class="text-[10px] text-teal-300 bg-slate-950/90 px-3.5 py-1.5 rounded-full mt-4 font-black tracking-widest uppercase border border-teal-500/30">
                Memindai Kode QR...
            </span>
        </div>

        <!-- Placeholder Screen (Camera Inactive) -->
        <div id="scanner-placeholder" x-show="!isScanning" class="absolute inset-0 flex flex-col items-center justify-center bg-slate-900 text-slate-300 p-6 text-center">
            <div class="w-16 h-16 rounded-2xl bg-teal-500/20 border border-teal-500/30 text-teal-400 flex items-center justify-center mb-3 shadow-inner">
                <i class="fas fa-camera text-2xl"></i>
            </div>
            <p class="font-bold text-white text-sm">Kamera Belum Aktif</p>
            <p class="text-xs text-slate-400 mt-1 max-w-[240px]">Klik tombol <strong>Buka Kamera</strong> di bawah atau unggah berkas sertifikat Anda.</p>
        </div>
    </div>

    <!-- Status & Action Buttons -->
    <div class="flex flex-col items-center gap-4 max-w-sm mx-auto w-full">
        <div id="scanner-status" role="status" aria-live="polite" class="text-xs text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-gray-900 px-4 py-1.5 rounded-full font-bold border border-slate-200 dark:border-gray-700">
            Status: <span :class="statusClass" x-text="statusText">Siap</span>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-2.5 w-full">
            <button type="button"
                    id="btn-start-scan"
                    @click="startScanning()"
                    x-show="!isScanning"
                    :disabled="isStarting"
                    class="flex-1 bg-teal-700 hover:bg-teal-800 active:scale-98 text-white px-5 py-3.5 rounded-2xl text-xs uppercase tracking-wider font-extrabold transition shadow-md flex items-center justify-center gap-2 disabled:opacity-75 disabled:cursor-not-allowed">
                <i class="fas fa-camera text-sm" :class="{ 'fa-spin': isStarting }"></i>
                <span x-text="isStarting ? 'Menyiapkan...' : 'Buka Kamera'">Buka Kamera</span>
            </button>

            <button type="button"
                    id="btn-stop-scan"
                    @click="stopScanning()"
                    x-show="isScanning"
                    x-cloak
                    class="flex-1 bg-rose-600 hover:bg-rose-700 active:scale-98 text-white px-5 py-3.5 rounded-2xl text-xs uppercase tracking-wider font-extrabold transition shadow-md flex items-center justify-center gap-2">
                <i class="fas fa-stop text-sm"></i>
                <span>Hentikan Kamera</span>
            </button>

            <button type="button"
                    id="btn-switch-cam"
                    @click="switchCamera()"
                    x-show="isScanning && availableCameras.length > 1"
                    x-cloak
                    class="bg-slate-100 hover:bg-slate-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-slate-700 dark:text-gray-200 px-3.5 py-3.5 rounded-2xl text-xs font-bold transition shadow-xs"
                    title="Ganti Kamera">
                <i class="fas fa-camera-rotate text-sm"></i>
            </button>

            <input type="file"
                   id="qr-file-input"
                   x-ref="fileInput"
                   @change="handleFileChange($event)"
                   accept="image/*,application/pdf"
                   class="hidden">

            <button type="button"
                    id="btn-upload-file"
                    @click="triggerUpload()"
                    class="flex-1 bg-slate-100 hover:bg-slate-200 dark:bg-gray-900 dark:hover:bg-gray-800 text-slate-700 dark:text-gray-200 border border-slate-200 dark:border-gray-700 px-5 py-3.5 rounded-2xl text-xs uppercase tracking-wider font-extrabold transition flex items-center justify-center gap-2">
                <i class="fas fa-file-arrow-up text-sm text-teal-600 dark:text-teal-400"></i>
                <span>Unggah PDF / Gambar</span>
            </button>
        </div>

        <!-- Feedback Alert Message Container -->
        <div id="qr-reader-results" x-html="resultHtml" class="text-center font-bold text-xs sm:text-sm min-h-[1.5rem]"></div>
    </div>

    <!-- Troubleshooting & Camera Diagnostic Guide -->
    <div id="debug-panel" x-show="debugVisible" x-cloak class="max-w-md mx-auto bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900/60 rounded-2xl p-5 text-left text-xs">
        <h4 class="text-rose-800 dark:text-rose-300 font-bold flex items-center gap-2 mb-2">
            <i class="fas fa-triangle-exclamation text-rose-500"></i>
            <span>Kendala Akses Kamera Terdeteksi:</span>
        </h4>
        <p class="text-slate-600 dark:text-slate-300 mb-3 leading-relaxed">
            Pastikan izin kamera telah diberikan pada browser Anda dan situs diakses menggunakan protokol aman (HTTPS).
        </p>
        <div class="bg-white dark:bg-gray-900 p-3 rounded-xl border border-rose-100 dark:border-rose-900/40 text-[11px] font-mono text-rose-700 dark:text-rose-300 space-y-1">
            <div><strong>Protokol:</strong> <span id="debug-protocol" x-text="debugProtocol"></span></div>
            <div><strong>Secure Context:</strong> <span id="debug-secure" x-text="debugSecure"></span></div>
            <div id="debug-error-msg" x-text="debugErrorMsg" class="pt-1.5 border-t border-rose-100 dark:border-rose-900/40 text-rose-600 dark:text-rose-400 break-words"></div>
        </div>
    </div>
</div>
