/**
 * Kiosk Dynamic QR Presensi Runtime
 *
 * Responsibilities:
 * - Server-synced digital clock & date with midnight rollover (Asia/Makassar default).
 * - Dynamic QR polling with countdown progress bar and safe SVG DOM insertion.
 * - Automatic 401/403 signed-URL expiry recovery (with reload-loop guard).
 * - Offline / reconnecting visual feedback and online/visibility recovery.
 * - Fullscreen toggle with Turbo-safe lifecycle teardown.
 */

const AUTH_RELOAD_STORAGE_KEY = 'kiosk_last_auth_reload_at';
const AUTH_RELOAD_COOLDOWN_MS = 60_000;
const RETRY_DELAY_SECONDS = 5;

let activeTeardown = null;

function parseSafeSvg(svgMarkup) {
    if (typeof svgMarkup !== 'string' || !svgMarkup.trim()) {
        return null;
    }

    const parser = new DOMParser();
    const doc = parser.parseFromString(svgMarkup, 'image/svg+xml');
    if (doc.querySelector('parsererror')) {
        return null;
    }

    const svgEl = doc.documentElement;
    if (!svgEl || svgEl.tagName.toLowerCase() !== 'svg') {
        return null;
    }

    return document.importNode(svgEl, true);
}

function createFormatters(timeZone) {
    try {
        return {
            time: new Intl.DateTimeFormat('id-ID', {
                timeZone,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            }),
            date: new Intl.DateTimeFormat('id-ID', {
                timeZone,
                weekday: 'long',
                day: '2-digit',
                month: 'long',
                year: 'numeric',
            }),
        };
    } catch {
        return {
            time: new Intl.DateTimeFormat('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            }),
            date: new Intl.DateTimeFormat('id-ID', {
                weekday: 'long',
                day: '2-digit',
                month: 'long',
                year: 'numeric',
            }),
        };
    }
}

function attemptAuthReload() {
    try {
        const now = Date.now();
        const lastReload = Number(window.sessionStorage.getItem(AUTH_RELOAD_STORAGE_KEY) || '0');
        if (now - lastReload < AUTH_RELOAD_COOLDOWN_MS) {
            return false;
        }
        window.sessionStorage.setItem(AUTH_RELOAD_STORAGE_KEY, String(now));
    } catch {
        // sessionStorage unavailable (e.g. restricted kiosk privacy mode) — proceed with reload once.
    }

    window.location.reload();
    return true;
}

export function initKioskPresensi(root) {
    if (!root) return null;

    const fetchUrl = root.dataset.fetchUrl || '';
    const timeZone = root.dataset.timezone || 'Asia/Makassar';
    const initialInterval = Math.max(1, Number.parseInt(root.dataset.interval || '30', 10) || 30);
    const initialRemaining = Math.max(0, Number.parseInt(root.dataset.remainingSeconds || String(initialInterval), 10) || initialInterval);
    const initialServerTime = Number.parseInt(root.dataset.serverTime || '0', 10);

    let totalInterval = initialInterval;
    let remainingSeconds = initialRemaining;
    let serverOffsetMs = initialServerTime > 0 ? initialServerTime * 1000 - Date.now() : 0;
    let isFetching = false;
    let isDestroyed = false;
    let lastRenderedDate = '';
    let fadeTimeoutId = null;

    const hoursEl = document.getElementById('live-hours');
    const minutesEl = document.getElementById('live-minutes');
    const secondsEl = document.getElementById('live-seconds');
    const dateEl = document.getElementById('live-date');
    const countEl = document.getElementById('countdown-sec');
    const progressEl = document.getElementById('progress-bar');
    const qrContainer = document.getElementById('qr-svg-container');
    const qrCard = document.getElementById('qr-card');
    const offlineBanner = document.getElementById('qr-offline-banner');
    const offlineMessage = document.getElementById('qr-offline-message');
    const statusBadge = document.getElementById('kiosk-status-badge');
    const statusDot = document.getElementById('kiosk-status-dot');
    const statusText = document.getElementById('kiosk-status-text');
    const fullscreenBtn = document.getElementById('btn-fullscreen');
    const fullscreenText = document.getElementById('text-fullscreen');
    const fullscreenIcon = document.getElementById('icon-fullscreen');

    const formatters = createFormatters(timeZone);

    // 1. Live Server-Synced Clock & Midnight Date Rollover
    function updateLiveClock() {
        const now = new Date(Date.now() + serverOffsetMs);
        const parts = formatters.time.formatToParts(now);

        let hh = '00';
        let mm = '00';
        let ss = '00';
        for (const part of parts) {
            if (part.type === 'hour') hh = part.value.padStart(2, '0');
            if (part.type === 'minute') mm = part.value.padStart(2, '0');
            if (part.type === 'second') ss = part.value.padStart(2, '0');
        }

        if (hoursEl) hoursEl.textContent = hh;
        if (minutesEl) minutesEl.textContent = mm;
        if (secondsEl) secondsEl.textContent = ss;

        if (dateEl) {
            const formattedDate = formatters.date.format(now);
            if (formattedDate !== lastRenderedDate) {
                lastRenderedDate = formattedDate;
                dateEl.textContent = formattedDate;
            }
        }
    }

    // 2. Connection Status UI
    function setConnectionState(online, message = 'Koneksi terputus. Menghubungkan ulang secara otomatis...') {
        if (online) {
            if (statusBadge) {
                statusBadge.classList.remove('text-amber-400');
                statusBadge.classList.add('text-emerald-400');
            }
            if (statusDot) {
                statusDot.classList.remove('bg-amber-400');
                statusDot.classList.add('bg-emerald-400', 'animate-ping');
            }
            if (statusText) statusText.textContent = 'Live Active';
            if (qrCard) {
                qrCard.classList.remove('is-offline', 'border-amber-500/40');
                qrCard.classList.add('border-teal-500/30');
            }
            if (qrContainer) qrContainer.classList.remove('opacity-40');
            if (offlineBanner) offlineBanner.classList.add('hidden');
        } else {
            if (statusBadge) {
                statusBadge.classList.remove('text-emerald-400');
                statusBadge.classList.add('text-amber-400');
            }
            if (statusDot) {
                statusDot.classList.remove('bg-emerald-400', 'animate-ping');
                statusDot.classList.add('bg-amber-400');
            }
            if (statusText) statusText.textContent = 'Menghubungkan Ulang...';
            if (qrCard) {
                qrCard.classList.remove('border-teal-500/30');
                qrCard.classList.add('is-offline', 'border-amber-500/40');
            }
            if (qrContainer) qrContainer.classList.add('opacity-40');
            if (offlineMessage) offlineMessage.textContent = message;
            if (offlineBanner) offlineBanner.classList.remove('hidden');
        }
    }

    // 3. Countdown & Auto-Refresh
    function updateCountdownUI() {
        const displaySeconds = Math.max(0, remainingSeconds);
        if (countEl) countEl.textContent = String(displaySeconds);
        if (progressEl) {
            const percentage = Math.max(0, Math.min(100, (displaySeconds / totalInterval) * 100));
            progressEl.style.width = `${percentage}%`;
            progressEl.parentElement?.setAttribute('aria-valuenow', String(displaySeconds));
        }
    }

    function renderQrSvg(svgMarkup) {
        if (!qrContainer) return;

        const svgNode = parseSafeSvg(svgMarkup);
        if (!svgNode) return;

        if (fadeTimeoutId) {
            clearTimeout(fadeTimeoutId);
            fadeTimeoutId = null;
        }

        qrContainer.style.opacity = '0';
        fadeTimeoutId = window.setTimeout(() => {
            if (isDestroyed) return;
            qrContainer.replaceChildren(svgNode);
            qrContainer.style.opacity = '1';
        }, 150);
    }

    async function fetchNewQr() {
        if (isFetching || isDestroyed || !fetchUrl) return;
        isFetching = true;

        try {
            const response = await fetch(fetchUrl, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                cache: 'no-store',
            });

            if (response.status === 401 || response.status === 403) {
                const reloaded = attemptAuthReload();
                if (!reloaded) {
                    setConnectionState(false, 'Sesi tautan kiosk kedaluwarsa. Muat ulang halaman ini.');
                    remainingSeconds = RETRY_DELAY_SECONDS;
                }
                return;
            }

            if (!response.ok) {
                throw new Error(`Fetch failed ${response.status}`);
            }

            const data = await response.json();

            if (data.success && data.svg) {
                if (typeof data.interval === 'number' && data.interval > 0) {
                    totalInterval = data.interval;
                }
                if (typeof data.server_time === 'number' && data.server_time > 0) {
                    serverOffsetMs = data.server_time * 1000 - Date.now();
                }

                renderQrSvg(data.svg);
                setConnectionState(true);
                remainingSeconds = Number(data.remaining_seconds) || totalInterval;
            } else {
                setConnectionState(false, 'Gagal memperbarui kode QR. Mencoba ulang...');
                remainingSeconds = RETRY_DELAY_SECONDS;
            }
        } catch (err) {
            console.warn('Gagal memuat QR baru:', err);
            setConnectionState(false);
            remainingSeconds = RETRY_DELAY_SECONDS;
        } finally {
            isFetching = false;
            if (!isDestroyed) {
                updateCountdownUI();
            }
        }
    }

    // 4. Fullscreen Controller
    function syncFullscreenButton() {
        const isFullscreen = Boolean(document.fullscreenElement);
        if (fullscreenText) {
            fullscreenText.textContent = isFullscreen ? 'Keluar Layar Penuh' : 'Layar Penuh';
        }
        if (fullscreenIcon) {
            fullscreenIcon.className = isFullscreen ? 'fas fa-compress' : 'fas fa-expand';
        }
        if (fullscreenBtn) {
            fullscreenBtn.setAttribute('aria-pressed', String(isFullscreen));
        }
    }

    function toggleFullScreen() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen?.().then(syncFullscreenButton).catch((err) => {
                console.warn('Fullscreen error:', err);
            });
        } else if (document.exitFullscreen) {
            document.exitFullscreen().then(syncFullscreenButton).catch((err) => {
                console.warn('Exit fullscreen error:', err);
            });
        }
    }

    function handleOnline() {
        fetchNewQr();
    }

    function handleOffline() {
        setConnectionState(false);
    }

    function handleVisibilityChange() {
        if (!document.hidden) {
            updateLiveClock();
            fetchNewQr();
        }
    }

    function handleKeydown(event) {
        if (event.ctrlKey || event.metaKey || event.altKey) return;
        const targetTag = event.target?.tagName?.toLowerCase();
        if (targetTag === 'input' || targetTag === 'textarea' || targetTag === 'select') return;
        if (event.key === 'f' || event.key === 'F') {
            event.preventDefault();
            toggleFullScreen();
        }
    }

    // Boot timers & listeners
    updateLiveClock();
    updateCountdownUI();
    syncFullscreenButton();

    const liveClockInterval = window.setInterval(updateLiveClock, 1000);
    const countdownInterval = window.setInterval(() => {
        remainingSeconds--;
        if (remainingSeconds <= 0) {
            fetchNewQr();
        } else {
            updateCountdownUI();
        }
    }, 1000);

    fullscreenBtn?.addEventListener('click', toggleFullScreen);
    document.addEventListener('fullscreenchange', syncFullscreenButton);
    window.addEventListener('online', handleOnline);
    window.addEventListener('offline', handleOffline);
    document.addEventListener('visibilitychange', handleVisibilityChange);
    document.addEventListener('keydown', handleKeydown);

    function teardown() {
        isDestroyed = true;
        window.clearInterval(liveClockInterval);
        window.clearInterval(countdownInterval);
        if (fadeTimeoutId) {
            clearTimeout(fadeTimeoutId);
            fadeTimeoutId = null;
        }
        fullscreenBtn?.removeEventListener('click', toggleFullScreen);
        document.removeEventListener('fullscreenchange', syncFullscreenButton);
        window.removeEventListener('online', handleOnline);
        window.removeEventListener('offline', handleOffline);
        document.removeEventListener('visibilitychange', handleVisibilityChange);
        document.removeEventListener('keydown', handleKeydown);
    }

    return teardown;
}

function mountKiosk() {
    if (activeTeardown) {
        activeTeardown();
        activeTeardown = null;
    }

    const root = document.querySelector('[data-kiosk-root]');
    if (root) {
        activeTeardown = initKioskPresensi(root);
    }
}

function unmountKiosk() {
    if (activeTeardown) {
        activeTeardown();
        activeTeardown = null;
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountKiosk, { once: true });
} else {
    mountKiosk();
}

document.addEventListener('turbo:load', mountKiosk);
document.addEventListener('turbo:before-cache', unmountKiosk);
window.addEventListener('pagehide', unmountKiosk);
