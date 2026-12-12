/**
 * Landing page visual & utility Alpine components:
 *  - heroParallax: scroll-driven, rAF-throttled, reduced-motion safe
 *  - countUp: ease-out cubic number animation for summary stats
 *  - backToTop: IntersectionObserver-driven floating button
 *  - toastNotifier: lightweight global @notify.window toast
 */
export function registerLandingEffects(Alpine) {
    Alpine.data('welcomeNavbar', (solid = false) => ({
        mobileMenuOpen: false,
        scrolled: Boolean(solid),
        _observer: null,
        _onScrollFallback: null,
        init() {
            if (solid) {
                this.scrolled = true;
                return;
            }

            const sentinel = document.getElementById('scroll-top-sentinel');
            if (sentinel && 'IntersectionObserver' in window) {
                this.scrolled = (window.scrollY || window.pageYOffset || 0) > 16;
                this._observer = new IntersectionObserver(
                    (entries) => {
                        this.scrolled = !entries[0].isIntersecting;
                    },
                    { rootMargin: '0px' },
                );
                this._observer.observe(sentinel);
            } else {
                const syncScroll = () => {
                    this.scrolled = (window.scrollY || window.pageYOffset || 0) > 16;
                };
                syncScroll();
                this._onScrollFallback = syncScroll;
                window.addEventListener('scroll', this._onScrollFallback, { passive: true });
            }
        },
        toggleMobileMenu() {
            this.mobileMenuOpen = !this.mobileMenuOpen;
            document.body.classList.toggle('overflow-hidden', this.mobileMenuOpen);
        },
        closeMobileMenu() {
            if (!this.mobileMenuOpen) return;
            this.mobileMenuOpen = false;
            document.body.classList.remove('overflow-hidden');
        },
        destroy() {
            this._observer?.disconnect();
            this._observer = null;
            if (this._onScrollFallback) {
                window.removeEventListener('scroll', this._onScrollFallback);
                this._onScrollFallback = null;
            }
            if (this.mobileMenuOpen) {
                document.body.classList.remove('overflow-hidden');
            }
        },
    }));

    Alpine.data('heroParallax', () => ({
        y: 0,
        ticking: false,
        reduced: false,
        _motionQuery: null,
        _onMotionChange: null,
        init() {
            this._motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
            this.reduced = this._motionQuery.matches;
            this.update();

            this._onMotionChange = (e) => {
                this.reduced = e.matches;
                if (this.reduced) {
                    this.y = 0;
                }
            };
            this._motionQuery.addEventListener?.('change', this._onMotionChange);
        },
        destroy() {
            if (this._motionQuery && this._onMotionChange) {
                this._motionQuery.removeEventListener?.('change', this._onMotionChange);
            }
        },
        onScroll() {
            if (this.ticking || this.reduced) return;
            this.ticking = true;
            requestAnimationFrame(() => {
                this.y = Math.min(window.scrollY || 0, window.innerHeight || 0);
                this.ticking = false;
            });
        },
        update() {
            this.y = Math.min(window.scrollY || 0, window.innerHeight || 0);
        },
    }));

    Alpine.data('countUp', (target, duration = 1600, suffix = '') => ({
        value: target, // server-rendered value shown by default (SEO / no-JS fallback)
        start() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const from = 0;
            this.value = from;
            const startTime = performance.now();
            const step = (now) => {
                const progress = Math.min((now - startTime) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                this.value = Math.round(from + (target - from) * eased);
                if (progress < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        },
        get display() {
            return this.value.toLocaleString('id-ID') + suffix;
        },
    }));

    Alpine.data('backToTop', () => ({
        showBackToTop: false,
        _observer: null,
        init() {
            const sentinel = document.getElementById('scroll-top-sentinel');
            if (!sentinel) return;
            this._observer = new IntersectionObserver(
                (entries) => {
                    this.showBackToTop = !entries[0].isIntersecting;
                },
                { rootMargin: '300px 0px 0px 0px' },
            );
            this._observer.observe(sentinel);
        },
        destroy() {
            this._observer?.disconnect();
            this._observer = null;
        },
        scrollToTop() {
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
        },
    }));

    Alpine.data('toastNotifier', () => ({
        open: false,
        message: '',
        _timer: null,
        show(message) {
            this.message = message;
            this.open = true;
            if (this._timer) {
                clearTimeout(this._timer);
            }
            this._timer = setTimeout(() => {
                this.open = false;
                this._timer = null;
            }, 3500);
        },
        close() {
            this.open = false;
            if (this._timer) {
                clearTimeout(this._timer);
                this._timer = null;
            }
        },
        destroy() {
            if (this._timer) {
                clearTimeout(this._timer);
                this._timer = null;
            }
        },
    }));
}
