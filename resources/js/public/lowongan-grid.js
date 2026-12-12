/**
 * Alpine controller for the public welcome vacancy explorer:
 *  - Live AJAX filtering & pagination via lean `_grid-fragment` responses
 *  - Centralized detail modal hydrated from a single JSON map (`#lowongan-jobs-data`)
 *  - History (`pushState` / `popstate`) sync with Turbo-safe lifecycle cleanup
 */

const SWAPPED_FRAGMENT_IDS = [
    'vacancies-cards-grid',
    'lowongan-pagination-container',
    'lowongan-results-actions',
    'active-filter-chips-container',
    'matching-qualification-banner',
];

function parseJsonScript(elementOrId, fallback) {
    const el = typeof elementOrId === 'string'
        ? document.getElementById(elementOrId)
        : elementOrId;

    if (!el || !el.textContent) {
        return fallback;
    }

    try {
        return JSON.parse(el.textContent);
    } catch {
        return fallback;
    }
}

export function registerLowonganGrid(Alpine) {
    Alpine.data('lowonganGridManager', () => {
        const config = parseJsonScript('welcome-grid-config', {});
        const initial = config.initialFilters || {};
        const defaultFilterJurusan = config.defaultFilterJurusan || 'all';
        const homeUrl = config.homeUrl || window.location.pathname;

        return {
            homeUrl,
            defaultFilterJurusan,
            isLoading: false,
            errorMessage: '',
            mobileFilterOpen: false,
            modalOpen: false,
            selectedJob: null,
            copied: false,
            jobsMap: parseJsonScript('lowongan-jobs-data', {}),
            _abortController: null,
            _onPopState: null,
            _onPaginationClick: null,
            _lastFocusedEl: null,
            filterState: {
                search: initial.search || '',
                instansi_id: initial.instansi_id || '',
                major_category_id: initial.major_category_id || '',
                jurusan: initial.jurusan || '',
                posisi: initial.posisi || '',
                sort: initial.sort || 'latest',
                filter_jurusan: initial.filter_jurusan || '',
            },
            tempFilter: {
                instansi_id: initial.instansi_id || '',
                major_category_id: initial.major_category_id || '',
                jurusan: initial.jurusan || '',
                sort: initial.sort || 'latest',
                filter_jurusan: initial.filter_jurusan || '',
            },

            initGrid() {
                this.bindPaginationDelegation();

                this._onPopState = () => {
                    this.readUrlParams();
                    const params = new URLSearchParams(window.location.search);
                    params.set('partial', 'grid');
                    const fetchUrl = `${this.homeUrl}?${params.toString()}`;
                    this.fetchGrid(fetchUrl, false);
                };
                window.addEventListener('popstate', this._onPopState);
            },

            destroy() {
                if (this._onPopState) {
                    window.removeEventListener('popstate', this._onPopState);
                    this._onPopState = null;
                }

                const paginationContainer = document.getElementById('lowongan-pagination-container');
                if (paginationContainer && this._onPaginationClick) {
                    paginationContainer.removeEventListener('click', this._onPaginationClick);
                    this._onPaginationClick = null;
                }

                if (this._abortController) {
                    this._abortController.abort();
                    this._abortController = null;
                }

                if (this.modalOpen || this.mobileFilterOpen) {
                    document.body.classList.remove('overflow-hidden');
                }
            },

            bindPaginationDelegation() {
                const paginationContainer = document.getElementById('lowongan-pagination-container');
                if (!paginationContainer) return;

                if (this._onPaginationClick) {
                    paginationContainer.removeEventListener('click', this._onPaginationClick);
                }

                this._onPaginationClick = (e) => {
                    const link = e.target.closest('a[href]');
                    if (!link || !paginationContainer.contains(link)) return;

                    e.preventDefault();
                    try {
                        const urlObj = new URL(link.href, window.location.origin);
                        const params = new URLSearchParams(urlObj.search);
                        params.delete('partial');

                        const query = params.toString();
                        const targetUrl = `${this.homeUrl}${query ? `?${query}` : ''}#lowongan`;
                        params.set('partial', 'grid');
                        const fetchUrl = `${this.homeUrl}?${params.toString()}`;

                        this.fetchGrid(fetchUrl, true, targetUrl);

                        const section = document.getElementById('lowongan');
                        section?.scrollIntoView({ behavior: 'smooth' });
                    } catch {
                        window.location.href = link.href;
                    }
                };

                paginationContainer.addEventListener('click', this._onPaginationClick);
            },

            readUrlParams() {
                const params = new URLSearchParams(window.location.search);
                this.filterState.search = params.get('search') || '';
                this.filterState.instansi_id = params.get('instansi_id') || '';
                this.filterState.major_category_id = params.get('major_category_id') || '';
                this.filterState.jurusan = params.get('jurusan') || '';
                this.filterState.posisi = params.get('posisi') || '';
                this.filterState.sort = params.get('sort') || 'latest';
                this.filterState.filter_jurusan = params.get('filter_jurusan') || this.defaultFilterJurusan;
                this.syncHeroSearch();
            },

            syncHeroSearch() {
                window.dispatchEvent(
                    new CustomEvent('lowongan-search-sync', { detail: this.filterState.search || '' }),
                );
            },

            scrollToLowongan() {
                const section = document.getElementById('lowongan');
                if (!section) return;
                const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const top = Math.max(0, Math.round(section.getBoundingClientRect().top + window.scrollY - 96));
                window.scrollTo({
                    top,
                    behavior: prefersReducedMotion ? 'auto' : 'smooth',
                });
            },

            applyHeroSearch(searchTerm) {
                const cleaned = typeof searchTerm === 'string' ? searchTerm.trim() : '';
                this.filterState.search = cleaned;
                this.applyFilter();
                if (cleaned !== '') {
                    this.scrollToLowongan();
                }
            },

            applyTrendingTag(jurusan) {
                this.filterState.jurusan = typeof jurusan === 'string' ? jurusan.trim() : '';
                this.applyFilter();
                this.scrollToLowongan();
            },

            activeFilterCount() {
                let count = 0;
                if (this.filterState.instansi_id) count++;
                if (this.filterState.major_category_id) count++;
                if (this.filterState.jurusan) count++;
                if (this.filterState.sort && this.filterState.sort !== 'latest') count++;
                if (
                    this.defaultFilterJurusan === 'my_major' &&
                    this.filterState.filter_jurusan === 'all'
                ) {
                    count++;
                }
                return count;
            },

            openJobModal(jobOrId) {
                const job =
                    typeof jobOrId === 'object' && jobOrId !== null
                        ? jobOrId
                        : this.jobsMap[String(jobOrId)] || null;

                if (!job) return;

                this._lastFocusedEl = document.activeElement instanceof HTMLElement ? document.activeElement : null;
                this.selectedJob = job;
                this.modalOpen = true;
                this.copied = false;
                document.body.classList.add('overflow-hidden');
            },

            closeJobModal() {
                this.modalOpen = false;
                this.selectedJob = null;
                document.body.classList.remove('overflow-hidden');
                if (this._lastFocusedEl && typeof this._lastFocusedEl.focus === 'function') {
                    this._lastFocusedEl.focus();
                    this._lastFocusedEl = null;
                }
            },

            shareJob() {
                if (!this.selectedJob) return;
                const shareData = {
                    title: `${this.selectedJob.judul_posisi} - ${this.selectedJob.instansi_nama}`,
                    text: `Lowongan Magang: ${this.selectedJob.judul_posisi} di ${this.selectedJob.instansi_nama}. Kuota: ${this.selectedJob.kuota} posisi.`,
                    url: this.selectedJob.show_url,
                };

                if (navigator.share) {
                    navigator.share(shareData).catch(() => {});
                } else if (navigator.clipboard?.writeText) {
                    navigator.clipboard
                        .writeText(this.selectedJob.show_url)
                        .then(() => {
                            this.copied = true;
                            window.dispatchEvent(
                                new CustomEvent('notify', {
                                    detail: 'Tautan lowongan berhasil disalin ke clipboard!',
                                }),
                            );
                            setTimeout(() => {
                                this.copied = false;
                            }, 2500);
                        })
                        .catch(() => {});
                }
            },

            openMobileFilter() {
                this.tempFilter.instansi_id = this.filterState.instansi_id;
                this.tempFilter.major_category_id = this.filterState.major_category_id;
                this.tempFilter.jurusan = this.filterState.jurusan;
                this.tempFilter.sort = this.filterState.sort || 'latest';
                this.tempFilter.filter_jurusan = this.filterState.filter_jurusan;
                this.mobileFilterOpen = true;
                document.body.classList.add('overflow-hidden');
            },

            closeMobileFilter() {
                this.mobileFilterOpen = false;
                document.body.classList.remove('overflow-hidden');
            },

            applyMobileFilter() {
                this.filterState.instansi_id = this.tempFilter.instansi_id;
                this.filterState.major_category_id = this.tempFilter.major_category_id;
                this.filterState.jurusan = this.tempFilter.jurusan;
                this.filterState.sort = this.tempFilter.sort;
                this.filterState.filter_jurusan = this.tempFilter.filter_jurusan;
                this.closeMobileFilter();
                this.applyFilter();
            },

            resetMobileFilter() {
                this.tempFilter.instansi_id = '';
                this.tempFilter.major_category_id = '';
                this.tempFilter.jurusan = '';
                this.tempFilter.sort = 'latest';
                this.tempFilter.filter_jurusan = this.defaultFilterJurusan;
                this.applyMobileFilter();
            },

            setQuickJurusan(jurusan) {
                this.filterState.jurusan = jurusan;
                this.applyFilter();
            },

            toggleQuickCategory(categoryId) {
                const targetId = String(categoryId || '');
                this.filterState.major_category_id =
                    String(this.filterState.major_category_id) === targetId ? '' : targetId;
                this.filterState.jurusan = '';
                this.applyFilter();
            },

            toggleQuickJurusan(jurusan) {
                const target = typeof jurusan === 'string' ? jurusan.trim() : '';
                const current = (this.filterState.jurusan || '').trim().toLowerCase();
                this.filterState.jurusan = current === target.toLowerCase() ? '' : target;
                this.filterState.major_category_id = '';
                this.applyFilter();
            },

            setFilterJurusan(scope) {
                this.filterState.filter_jurusan = scope;
                this.applyFilter();
            },

            removeFilter(key) {
                if (key === 'search') this.filterState.search = '';
                if (key === 'instansi_id') this.filterState.instansi_id = '';
                if (key === 'major_category_id') this.filterState.major_category_id = '';
                if (key === 'jurusan') this.filterState.jurusan = '';
                if (key === 'posisi') this.filterState.posisi = '';
                if (key === 'sort') this.filterState.sort = 'latest';
                if (key === 'filter_jurusan') {
                    this.filterState.filter_jurusan = this.defaultFilterJurusan;
                }
                this.applyFilter();
            },

            resetAllFilters() {
                this.filterState.search = '';
                this.filterState.instansi_id = '';
                this.filterState.major_category_id = '';
                this.filterState.jurusan = '';
                this.filterState.posisi = '';
                this.filterState.sort = 'latest';
                this.filterState.filter_jurusan = this.defaultFilterJurusan;
                this.applyFilter();
            },

            applyFilter() {
                this.syncHeroSearch();
                const params = new URLSearchParams();
                if (this.filterState.search) params.append('search', this.filterState.search);
                if (this.filterState.instansi_id) params.append('instansi_id', this.filterState.instansi_id);
                if (this.filterState.major_category_id) {
                    params.append('major_category_id', this.filterState.major_category_id);
                }
                if (this.filterState.jurusan) params.append('jurusan', this.filterState.jurusan);
                if (this.filterState.posisi) params.append('posisi', this.filterState.posisi);
                if (this.filterState.sort && this.filterState.sort !== 'latest') {
                    params.append('sort', this.filterState.sort);
                }
                if (this.filterState.filter_jurusan) {
                    params.append('filter_jurusan', this.filterState.filter_jurusan);
                }

                const query = params.toString();
                const targetUrl = `${this.homeUrl}${query ? `?${query}` : ''}#lowongan`;
                const fetchUrl = `${this.homeUrl}${query ? `?${query}&partial=grid` : '?partial=grid'}`;

                this.fetchGrid(fetchUrl, true, targetUrl);
            },

            fetchGrid(fetchUrl, pushState = true, targetUrl = null) {
                if (this._abortController) {
                    this._abortController.abort();
                }
                const controller = new AbortController();
                this._abortController = controller;

                this.isLoading = true;
                this.errorMessage = '';

                fetch(fetchUrl, {
                    signal: controller.signal,
                    headers: {
                        'X-Alpine-Fetch': '1',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                })
                    .then((response) => {
                        if (!response.ok) throw new Error('Gagal memuat lowongan');
                        return response.text();
                    })
                    .then((html) => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');

                        for (const id of SWAPPED_FRAGMENT_IDS) {
                            const incoming = doc.getElementById(id);
                            const current = document.getElementById(id);
                            if (incoming && current) {
                                current.innerHTML = incoming.innerHTML;
                            }
                        }

                        const incomingJobsScript = doc.getElementById('lowongan-jobs-data');
                        if (incomingJobsScript) {
                            const currentJobsScript = document.getElementById('lowongan-jobs-data');
                            if (currentJobsScript) {
                                currentJobsScript.textContent = incomingJobsScript.textContent;
                            }
                            this.jobsMap = parseJsonScript(incomingJobsScript, {});
                        }

                        if (pushState && targetUrl) {
                            window.history.pushState({ ...this.filterState }, '', targetUrl);
                        }
                    })
                    .catch((err) => {
                        if (err?.name === 'AbortError') return;
                        console.error('Error fetching grid partial:', err);
                        if (targetUrl) {
                            window.location.href = targetUrl;
                        } else {
                            this.errorMessage =
                                'Gagal memuat daftar lowongan. Silakan muat ulang atau coba lagi.';
                        }
                    })
                    .finally(() => {
                        if (this._abortController === controller) {
                            this._abortController = null;
                            this.isLoading = false;
                        }
                    });
            },
        };
    });
}
