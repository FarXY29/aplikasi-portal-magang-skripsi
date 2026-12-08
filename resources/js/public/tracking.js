/**
 * Public application tracking Alpine component.
 *
 * Reads initial state from `#tracking-page-config` JSON script tag:
 *  - searchUrl: string
 *  - keyword: string
 *  - searched: boolean
 *  - results: Array<object>
 */

const RECENT_STORAGE_KEY = 'simagang_recent_tracking';

function parseTrackingConfig() {
    const el = document.getElementById('tracking-page-config');
    if (!el || !el.textContent) return {};
    try {
        return JSON.parse(el.textContent);
    } catch {
        return {};
    }
}

export function registerPublicTracking(Alpine) {
    Alpine.data('publicTrackingApp', () => {
        const config = parseTrackingConfig();

        return {
            searchUrl: config.searchUrl || '/lacak-permohonan/cari',
            keyword: config.keyword || '',
            loading: false,
            searched: Boolean(config.searched),
            results: Array.isArray(config.results) ? config.results : [],
            errorMsg: '',
            recentSearches: [],
            _abortController: null,
            _onPopState: null,

            initApp() {
                try {
                    const stored = localStorage.getItem(RECENT_STORAGE_KEY);
                    if (stored) {
                        const parsed = JSON.parse(stored);
                        if (Array.isArray(parsed)) {
                            this.recentSearches = parsed;
                        }
                    }
                } catch {
                    this.recentSearches = [];
                }

                this._onPopState = () => {
                    const params = new URLSearchParams(window.location.search);
                    const queryKeyword = params.get('keyword')?.trim() || '';
                    if (queryKeyword.length >= 4) {
                        this.keyword = queryKeyword.toUpperCase();
                        this.executeSearch(false);
                    } else {
                        this.resetSearch();
                    }
                };
                window.addEventListener('popstate', this._onPopState);

                const urlParams = new URLSearchParams(window.location.search);
                const queryKeyword = urlParams.get('keyword');
                if (queryKeyword && queryKeyword.trim().length >= 4 && !this.searched) {
                    this.keyword = queryKeyword.trim().toUpperCase();
                    this.executeSearch(false);
                }
            },

            destroy() {
                if (this._onPopState) {
                    window.removeEventListener('popstate', this._onPopState);
                    this._onPopState = null;
                }
                if (this._abortController) {
                    this._abortController.abort();
                    this._abortController = null;
                }
            },

            resetSearch() {
                this.keyword = '';
                this.results = [];
                this.searched = false;
                this.errorMsg = '';
            },

            saveRecentSearch(term) {
                if (!term || term.length < 4) return;
                const normalized = term.toUpperCase();
                this.recentSearches = [
                    normalized,
                    ...this.recentSearches.filter((t) => t !== normalized),
                ].slice(0, 5);
                try {
                    localStorage.setItem(RECENT_STORAGE_KEY, JSON.stringify(this.recentSearches));
                } catch {}
            },

            useRecentSearch(term) {
                this.keyword = term;
                this.executeSearch();
            },

            removeRecentSearch(term) {
                this.recentSearches = this.recentSearches.filter((t) => t !== term);
                try {
                    localStorage.setItem(RECENT_STORAGE_KEY, JSON.stringify(this.recentSearches));
                } catch {}
            },

            clearRecentSearches() {
                this.recentSearches = [];
                try {
                    localStorage.removeItem(RECENT_STORAGE_KEY);
                } catch {}
            },

            stage2CardClass(app) {
                if (app.status === 'dibatalkan') {
                    return 'bg-slate-100/80 dark:bg-gray-900 border-slate-200 dark:border-gray-700';
                }
                if (app.status === 'ditolak') {
                    return 'bg-rose-50/60 dark:bg-rose-950/20 border-rose-200 dark:border-rose-900/50';
                }
                if (app.status === 'menunggu') {
                    return 'bg-amber-50/60 dark:bg-amber-950/20 border-amber-200 dark:border-amber-900/50';
                }
                if (app.status_step >= 2) {
                    return 'bg-emerald-50/60 dark:bg-emerald-950/20 border-emerald-200 dark:border-emerald-900/50';
                }
                return 'bg-slate-50 dark:bg-gray-900 border-slate-200 dark:border-gray-800';
            },

            stage2BadgeClass(app) {
                if (app.status === 'dibatalkan') return 'bg-slate-500 text-white';
                if (app.status === 'ditolak') return 'bg-rose-600 text-white';
                if (app.status === 'menunggu') return 'bg-amber-600 text-white';
                if (app.status_step > 2) return 'bg-emerald-600 text-white';
                return 'bg-teal-600 text-white';
            },

            stage2Subtitle(app) {
                if (app.status === 'dibatalkan') return 'Dibatalkan';
                if (app.status === 'pending') return 'Sedang Ditinjau';
                if (app.status === 'menunggu') return 'Daftar Tunggu';
                if (app.status_step > 2) return 'Selesai Diverifikasi';
                return 'Menunggu';
            },

            stage3CardClass(app) {
                if (app.status_step < 3) {
                    return 'bg-slate-50 dark:bg-gray-900 border-slate-200 dark:border-gray-800';
                }
                return app.status === 'ditolak'
                    ? 'bg-rose-50/60 dark:bg-rose-950/20 border-rose-200 dark:border-rose-900/50'
                    : 'bg-emerald-50/60 dark:bg-emerald-950/20 border-emerald-200 dark:border-emerald-900/50';
            },

            stage3BadgeClass(app) {
                if (app.status_step < 3) {
                    return 'bg-slate-200 dark:bg-gray-800 text-slate-500';
                }
                return app.status === 'ditolak' ? 'bg-rose-600 text-white' : 'bg-emerald-600 text-white';
            },

            async executeSearch(pushState = true) {
                const cleanKeyword = this.keyword ? this.keyword.trim().toUpperCase() : '';
                if (cleanKeyword.length < 4) {
                    this.errorMsg =
                        'Silakan masukkan minimal 4 karakter Nomor Registrasi atau Token Verifikasi.';
                    return;
                }

                if (this._abortController) {
                    this._abortController.abort();
                }
                const controller = new AbortController();
                this._abortController = controller;

                this.errorMsg = '';
                this.loading = true;

                try {
                    const url = `${this.searchUrl}?keyword=${encodeURIComponent(cleanKeyword)}`;
                    const response = await fetch(url, {
                        method: 'GET',
                        signal: controller.signal,
                        headers: {
                            Accept: 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (!response.ok) {
                        const errJson = await response.json().catch(() => null);
                        this.errorMsg =
                            errJson?.message ||
                            'Terjadi kesalahan saat memproses pelacakan. Silakan coba lagi.';
                        return;
                    }

                    const json = await response.json();
                    if (json && json.success) {
                        this.results = json.data || [];
                        this.searched = true;

                        if (this.results.length > 0) {
                            this.saveRecentSearch(cleanKeyword);
                        }

                        if (pushState) {
                            const newUrl = `${window.location.pathname}?keyword=${encodeURIComponent(cleanKeyword)}`;
                            window.history.pushState({ keyword: cleanKeyword }, '', newUrl);
                        }
                    } else {
                        this.errorMsg = json?.message || 'Gagal memuat status lamaran.';
                    }
                } catch (err) {
                    if (err?.name === 'AbortError') return;
                    const form = document.getElementById('tracking-search-form');
                    if (form) {
                        form.submit();
                        return;
                    }
                    this.errorMsg = 'Koneksi jaringan terputus. Silakan coba beberapa saat lagi.';
                } finally {
                    if (this._abortController === controller) {
                        this._abortController = null;
                        this.loading = false;
                    }
                }
            },
        };
    });
}
