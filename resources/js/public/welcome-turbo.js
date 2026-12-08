/**
 * Welcome page Turbo Drive enhancements (previously embedded in `_footer.blade.php`):
 *  - Auto-scrolls to `#lowongan` when query filter parameters are active
 *  - Intercepts GET submissions on `#search-form` / `#filter-form` to merge
 *    preserved filter keys and navigate smoothly via Turbo Drive
 */

const FILTER_KEYS = [
    'search',
    'instansi_id',
    'major_category_id',
    'jurusan',
    'sort',
    'filter_jurusan',
    'posisi',
];

export function initWelcomeTurboForms() {
    if (window.__simagangWelcomeTurboBound) return;
    window.__simagangWelcomeTurboBound = true;

    function scrollToResults() {
        const element = document.getElementById('lowongan');
        if (!element) return;

        const params = new URLSearchParams(window.location.search);
        if (FILTER_KEYS.some((key) => params.has(key))) {
            setTimeout(() => {
                element.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 50);
        }
    }

    document.addEventListener('DOMContentLoaded', scrollToResults);
    document.addEventListener('turbo:load', scrollToResults);

    // Smooth-scroll same-page section anchors (#lowongan, #langkah, #faq) directly
    // below the fixed scrolled navbar without triggering a Turbo visit or native jump offset bug.
    document.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) {
            return;
        }

        const link = e.target.closest('a[href^="#"]');
        if (!link) return;

        const hash = link.getAttribute('href');
        if (!hash || hash === '#') return;

        const target = document.getElementById(hash.slice(1));
        if (!target) return;

        e.preventDefault();

        // Scrolled navbar height is ~88px (h-16 + py-3). Use 92px for #lowongan (h2 inside container)
        // and 80px for full-bleed <section> elements (#langkah, #faq) which already have top padding.
        const offset = target.tagName === 'SECTION' ? 80 : 96;
        const top = Math.max(0, Math.round(target.getBoundingClientRect().top + window.scrollY - offset));
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        window.scrollTo({
            top,
            behavior: prefersReducedMotion ? 'auto' : 'smooth',
        });

        if (window.location.hash !== hash) {
            window.history.pushState(null, '', `${window.location.pathname}${window.location.search}${hash}`);
        }
    });

    document.addEventListener('submit', (e) => {
        if (e.defaultPrevented) return;

        const form = e.target;
        if (
            !form ||
            form.getAttribute('method')?.toLowerCase() !== 'get' ||
            (form.id !== 'search-form' && form.id !== 'filter-form')
        ) {
            return;
        }

        e.preventDefault();

        const url = new URL(form.action || window.location.href);
        const formData = new FormData(form);
        const params = new URLSearchParams();

        for (const [key, value] of formData.entries()) {
            if (value !== '') {
                params.append(key, String(value));
            }
        }

        // Preserve complementary search/filter parameters across form submissions
        const currentParams = new URLSearchParams(window.location.search);
        const preserveKeys =
            form.id === 'filter-form'
                ? ['search', 'filter_jurusan', 'posisi']
                : ['instansi_id', 'major_category_id', 'jurusan', 'sort', 'filter_jurusan', 'posisi'];

        for (const key of preserveKeys) {
            if (!params.has(key) && currentParams.has(key)) {
                params.set(key, currentParams.get(key));
            }
        }

        url.search = params.toString();
        url.hash = 'lowongan';

        if (window.Turbo) {
            window.Turbo.visit(url.toString(), { action: 'advance' });
        } else {
            window.location.href = url.toString();
        }
    });
}
