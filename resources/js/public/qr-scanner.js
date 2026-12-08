/**
 * Public QR Scanner Alpine component for certificate & ID card verification.
 *
 * Reads server-generated config from `#qr-scanner-config` JSON script tag:
 *  - initialTab: 'camera' | 'manual'
 *  - verifyIdCardBaseUrl: string
 *  - verifyCertificateBaseUrl: string
 */

function parseScannerConfig() {
    const el = document.getElementById('qr-scanner-config');
    if (!el || !el.textContent) return {};
    try {
        return JSON.parse(el.textContent);
    } catch {
        return {};
    }
}

function playBeepSound() {
    try {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (AudioCtx) {
            const ctx = new AudioCtx();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(880, ctx.currentTime);
            gain.gain.setValueAtTime(0.15, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.15);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.15);
        }
    } catch {
        // Audio feedback is optional; ignore browser autoplay restrictions.
    }

    if (navigator.vibrate) {
        try {
            navigator.vibrate([80, 40, 80]);
        } catch {
            // Ignore unsupported vibration errors.
        }
    }
}

export function registerQrScanner(Alpine) {
    Alpine.data('qrScannerManager', () => {
        const config = parseScannerConfig();
        const verifyIdCardBaseUrl = (config.verifyIdCardBaseUrl || '/verify-id-card').replace(/\/+$/, '');
        const verifyCertificateBaseUrl = (
            config.verifyCertificateBaseUrl || '/verify-certificate'
        ).replace(/\/+$/, '');

        return {
            activeTab: config.initialTab === 'manual' ? 'manual' : 'camera',
            isScanning: false,
            isStarting: false,
            availableCameras: [],
            currentCameraIndex: 0,
            statusText: 'Siap',
            statusClass: 'text-slate-600 dark:text-slate-400 font-extrabold',
            resultHtml: '',
            debugVisible: false,
            debugProtocol: window.location.protocol,
            debugSecure: window.isSecureContext ? 'YA' : 'TIDAK (Wajib HTTPS)',
            debugErrorMsg: '',
            html5QrCode: null,
            _cleanup: null,

            init() {
                window._activeQrScanner = this;
                this.debugProtocol = window.location.protocol;
                this.debugSecure = window.isSecureContext ? 'YA' : 'TIDAK (Wajib HTTPS)';

                this._cleanup = () => {
                    this.stopScanning();
                };

                document.addEventListener('turbo:before-cache', this._cleanup);
                document.addEventListener('turbo:before-render', this._cleanup);
                window.addEventListener('pagehide', this._cleanup);

                this.ensureLibraries().catch(() => {});
            },

            destroy() {
                this.stopScanning();
                if (this._cleanup) {
                    document.removeEventListener('turbo:before-cache', this._cleanup);
                    document.removeEventListener('turbo:before-render', this._cleanup);
                    window.removeEventListener('pagehide', this._cleanup);
                    this._cleanup = null;
                }
                if (window._activeQrScanner === this) {
                    window._activeQrScanner = null;
                }
            },

            ensureLibraries() {
                return Promise.all([this.ensureHtml5Qrcode(), this.ensurePdfJs()]);
            },

            ensureHtml5Qrcode() {
                if (typeof window.Html5Qrcode !== 'undefined') {
                    return Promise.resolve(window.Html5Qrcode);
                }
                if (window.SimagangVendor?.html5Qrcode) {
                    return window.SimagangVendor.html5Qrcode().then((lib) => {
                        window.Html5Qrcode = lib;
                        return lib;
                    });
                }
                return Promise.reject(new Error('Gagal memuat library pemindai QR.'));
            },

            ensurePdfJs() {
                if (typeof window.pdfjsLib !== 'undefined') {
                    return Promise.resolve(window.pdfjsLib);
                }
                if (window.SimagangVendor?.pdfjs) {
                    return window.SimagangVendor.pdfjs().then((lib) => {
                        window.pdfjsLib = lib;
                        return lib;
                    });
                }
                return Promise.reject(new Error('Gagal memuat library PDF.js.'));
            },

            setStatus(message, className) {
                this.statusText = message;
                this.statusClass = className;
            },

            showDebug(error) {
                console.error('Camera error:', error);
                this.debugVisible = true;
                const errorName = error?.name || 'CameraError';
                const errorMessage = error?.message || String(error || 'Akses kamera ditolak.');
                this.debugErrorMsg = `${errorName}: ${errorMessage}`;
                this.setStatus('Gagal', 'text-rose-600 dark:text-rose-400 font-extrabold');
            },

            switchTab(tab) {
                this.activeTab = tab;
                if (tab === 'manual') {
                    this.stopScanning();
                }
            },

            async startScanning() {
                if (this.isStarting || this.isScanning) return;

                if (!window.isSecureContext || !navigator.mediaDevices?.getUserMedia) {
                    this.showDebug({
                        name: 'NotSupportedError',
                        message: 'Browser membutuhkan protokol HTTPS untuk mengakses kamera.',
                    });
                    return;
                }

                this.debugVisible = false;
                this.resultHtml = '';
                this.isStarting = true;
                this.setStatus('Memulai Kamera...', 'text-amber-500 font-extrabold');

                try {
                    await this.ensureHtml5Qrcode();

                    if (typeof window.Html5Qrcode === 'undefined') {
                        throw new Error('Library pemindai belum siap. Muat ulang halaman.');
                    }

                    if (!this.html5QrCode) {
                        this.html5QrCode = new window.Html5Qrcode('qr-reader');
                    }

                    try {
                        const devices = await window.Html5Qrcode.getCameras();
                        if (devices?.length > 0) {
                            this.availableCameras = devices;
                        }
                    } catch {
                        // Fall back to facingMode: environment when camera enumeration fails.
                    }

                    const cameraIdOrConfig =
                        this.availableCameras.length > 0 && this.availableCameras[this.currentCameraIndex]
                            ? this.availableCameras[this.currentCameraIndex].id
                            : { facingMode: 'environment' };

                    await this.html5QrCode.start(
                        cameraIdOrConfig,
                        { fps: 15, qrbox: { width: 260, height: 260 } },
                        (decodedText) => this.onScanSuccess(decodedText),
                        undefined,
                    );

                    this.isScanning = true;
                    this.setStatus('Kamera Aktif', 'text-emerald-600 dark:text-emerald-400 font-extrabold');
                } catch (err) {
                    this.showDebug(err);
                    this.isScanning = false;
                    if (this.html5QrCode) {
                        try {
                            await this.html5QrCode.clear();
                        } catch {}
                        this.html5QrCode = null;
                    }
                } finally {
                    this.isStarting = false;
                }
            },

            async stopScanning() {
                if (this.isStarting) return;

                const scanner = this.html5QrCode;
                this.html5QrCode = null;
                this.isScanning = false;

                if (scanner) {
                    try {
                        if (scanner.isScanning) {
                            await scanner.stop();
                        }
                    } catch {}
                    try {
                        await scanner.clear();
                    } catch {}
                }

                this.setStatus('Siap', 'text-slate-600 dark:text-slate-400 font-extrabold');
            },

            async switchCamera() {
                if (this.availableCameras.length > 1) {
                    this.currentCameraIndex = (this.currentCameraIndex + 1) % this.availableCameras.length;
                    await this.stopScanning();
                    await this.startScanning();
                }
            },

            triggerUpload() {
                if (this.$refs.fileInput) {
                    this.$refs.fileInput.click();
                } else {
                    document.getElementById('qr-file-input')?.click();
                }
            },

            async handleFileChange(e) {
                const file = e.target.files?.[0];
                if (!file) return;

                this.resultHtml = '';
                this.debugVisible = false;

                await this.stopScanning();
                this.setStatus('Membaca Berkas...', 'text-amber-500 font-extrabold');

                try {
                    if (file.type.startsWith('image/')) {
                        await this.scanImageFile(file);
                    } else if (file.type === 'application/pdf') {
                        await this.scanPdfFile(file);
                    } else {
                        this.resultHtml =
                            "<span class='text-rose-500 font-bold'>Gunakan format Gambar (PNG/JPEG) atau PDF!</span>";
                        this.setStatus('Siap', 'text-slate-600 dark:text-slate-400 font-extrabold');
                    }
                } catch {
                    this.resultHtml =
                        "<span class='text-rose-500 font-bold'>Kode QR tidak ditemukan pada berkas ini.</span>";
                    this.setStatus('Gagal', 'text-rose-600 font-extrabold');
                } finally {
                    if (this.$refs.fileInput) this.$refs.fileInput.value = '';
                }
            },

            async scanImageFile(file) {
                await this.ensureHtml5Qrcode();

                if (typeof window.Html5Qrcode === 'undefined') {
                    this.showDebug({ name: 'LibraryError', message: 'Library pemindai belum siap.' });
                    return;
                }

                if (!this.html5QrCode) {
                    this.html5QrCode = new window.Html5Qrcode('qr-reader');
                }

                try {
                    const decodedText = await this.html5QrCode.scanFile(file, false);
                    this.onScanSuccess(decodedText);
                } catch {
                    this.resultHtml =
                        "<span class='text-rose-500 font-bold'>Kode QR tidak ditemukan pada berkas gambar ini.</span>";
                    this.setStatus('Gagal', 'text-rose-600 font-extrabold');
                }
            },

            async scanPdfFile(file) {
                await this.ensurePdfJs();

                if (!window.pdfjsLib) {
                    this.showDebug({
                        name: 'PdfJsError',
                        message: 'Library PDF belum dimuat. Gunakan format gambar.',
                    });
                    return;
                }

                return new Promise((resolve) => {
                    const fileReader = new FileReader();
                    fileReader.onload = async () => {
                        try {
                            const typedarray = new Uint8Array(fileReader.result);
                            const pdf = await window.pdfjsLib.getDocument(typedarray).promise;
                            const page = await pdf.getPage(1);

                            const viewport = page.getViewport({ scale: 2.0 });
                            const canvas = document.createElement('canvas');
                            const context = canvas.getContext('2d');
                            canvas.height = viewport.height;
                            canvas.width = viewport.width;

                            await page.render({ canvasContext: context, viewport }).promise;

                            canvas.toBlob(async (blob) => {
                                if (!blob) {
                                    this.resultHtml =
                                        "<span class='text-rose-500 font-bold'>Gagal konversi PDF ke gambar.</span>";
                                    this.setStatus('Gagal', 'text-rose-600 font-extrabold');
                                    resolve();
                                    return;
                                }
                                const convertedFile = new File([blob], 'pdf_page.png', {
                                    type: 'image/png',
                                });
                                await this.scanImageFile(convertedFile);
                                resolve();
                            }, 'image/png');
                        } catch {
                            this.resultHtml =
                                "<span class='text-rose-500 font-bold'>Gagal membaca dokumen PDF atau QR tidak ditemukan.</span>";
                            this.setStatus('Gagal', 'text-rose-600 font-extrabold');
                            resolve();
                        }
                    };
                    fileReader.onerror = () => {
                        this.resultHtml =
                            "<span class='text-rose-500 font-bold'>Gagal membaca file PDF.</span>";
                        this.setStatus('Gagal', 'text-rose-600 font-extrabold');
                        resolve();
                    };
                    fileReader.readAsArrayBuffer(file);
                });
            },

            onScanSuccess(decodedText) {
                const text = String(decodedText || '').trim();
                if (!text) return;

                if (/^(javascript|data|vbscript):/i.test(text)) {
                    this.stopScanning().then(() => {
                        this.resultHtml = "<span class='text-rose-500 font-bold'>Format QR tidak valid.</span>";
                        this.setStatus('Gagal', 'text-rose-600 font-extrabold');
                    });
                    return;
                }

                playBeepSound();
                this.resultHtml =
                    "<span class='text-teal-600 dark:text-teal-400 flex items-center justify-center gap-1.5'><i class='fas fa-check-circle'></i> QR Berhasil Terdeteksi! Mengalihkan...</span>";

                this.stopScanning().then(() => {
                    let pathname = text;
                    let isExternalUrl = false;

                    if (/^https?:\/\//i.test(text)) {
                        try {
                            const parsed = new URL(text);
                            pathname = parsed.pathname;
                            isExternalUrl = parsed.origin !== window.location.origin;
                        } catch {
                            this.resultHtml =
                                "<span class='text-rose-500 font-bold'>Format tautan QR tidak valid.</span>";
                            this.setStatus('Gagal', 'text-rose-600 font-extrabold');
                            return;
                        }
                    }

                    const idCardMatch = pathname.match(/verify-id-card\/([a-zA-Z0-9_\-]+)/);
                    if (idCardMatch) {
                        window.location.href = `${verifyIdCardBaseUrl}/${encodeURIComponent(idCardMatch[1])}`;
                        return;
                    }

                    const certMatch = pathname.match(/verify-certificate\/([a-zA-Z0-9_\-]+)/);
                    if (certMatch) {
                        window.location.href = `${verifyCertificateBaseUrl}/${encodeURIComponent(certMatch[1])}`;
                        return;
                    }

                    if (isExternalUrl) {
                        this.resultHtml =
                            "<span class='text-rose-500 font-bold'>QR Code tidak berasal dari sistem verifikasi SiMagang.</span>";
                        this.setStatus('Gagal', 'text-rose-600 font-extrabold');
                        return;
                    }

                    window.location.href = `${verifyIdCardBaseUrl}/${encodeURIComponent(text)}`;
                });
            },
        };
    });

    window.stopQrScanning = function () {
        window._activeQrScanner?.stopScanning();
    };
}
