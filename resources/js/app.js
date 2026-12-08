import './bootstrap';
import '@hotwired/turbo';
import './vendor-loader';
import '../css/peserta.css';

import Alpine from 'alpinejs';
import intersect from '@alpinejs/intersect';
import collapse from '@alpinejs/collapse';
import { registerPublicWelcome } from './public/welcome';
import { registerShareLink } from './public/share-link';
import { registerQrScanner } from './public/qr-scanner';
import { registerPublicTracking } from './public/tracking';

window.Alpine = Alpine;

Alpine.plugin(intersect);
Alpine.plugin(collapse);

// Alpine.start() only bootstraps [x-data] roots by default. Register
// [x-intersect] as an additional root selector so standalone reveal
// elements (no x-data wrapper) get their x-intersect directive initialized.
// NB: the directive attribute is literally "x-intersect.once" (the ".once"
// modifier is part of the attribute name), so it must be matched with a
// CSS-escaped selector.
Alpine.addRootSelector(() => '[x-intersect\\.once], [x-intersect]');

registerPublicWelcome(Alpine);
registerShareLink(Alpine);
registerQrScanner(Alpine);
registerPublicTracking(Alpine);

Alpine.start();

// Register service worker for offline shell / installability (production only).
// Guarded: requires HTTPS or localhost to avoid caching across environments.
if (
    'serviceWorker' in navigator &&
    import.meta.env.PROD &&
    (location.protocol === 'https:' || ['localhost', '127.0.0.1', '::1'].includes(location.hostname))
) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {
            /* SW unavailable - app continues to work normally. */
        });
    });
}


// ==========================================================================
// Accessible Form Validation: Sync aria-invalid with :user-invalid state
// ==========================================================================
(function () {
    const syncAria = (el) => {
        if (!el || typeof el.matches !== 'function') return;
        if (el.matches(':user-invalid')) {
            el.setAttribute('aria-invalid', 'true');
        } else if (el.matches(':user-valid')) {
            if (!el.classList.contains('border-rose-500')) {
                el.removeAttribute('aria-invalid');
            }
        }
    };
    document.addEventListener('blur', (e) => syncAria(e.target), true);
    document.addEventListener('input', (e) => {
        if (e.target && e.target.hasAttribute && e.target.hasAttribute('aria-invalid')) {
            syncAria(e.target);
        }
    });
})();
