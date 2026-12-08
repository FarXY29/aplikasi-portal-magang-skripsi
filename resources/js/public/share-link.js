/**
 * Reusable share & copy-URL Alpine components for public detail and verification pages.
 */
export function registerShareLink(Alpine) {
    Alpine.data('shareLink', (shareMeta = {}) => ({
        copied: false,
        shareMeta,
        _timer: null,
        destroy() {
            if (this._timer) {
                clearTimeout(this._timer);
                this._timer = null;
            }
        },
        share() {
            const url = window.location.href;
            if (navigator.share) {
                navigator.share({ ...this.shareMeta, url }).catch(() => {});
                return;
            }
            this.copyCurrentUrl();
        },
        copyCurrentUrl() {
            if (!navigator.clipboard?.writeText) return;
            navigator.clipboard
                .writeText(window.location.href)
                .then(() => {
                    this.copied = true;
                    if (this._timer) clearTimeout(this._timer);
                    this._timer = setTimeout(() => {
                        this.copied = false;
                        this._timer = null;
                    }, 2500);
                })
                .catch(() => {});
        },
    }));

    Alpine.data('copyLink', () => ({
        copied: false,
        _timer: null,
        destroy() {
            if (this._timer) {
                clearTimeout(this._timer);
                this._timer = null;
            }
        },
        copy() {
            if (!navigator.clipboard?.writeText) return;
            navigator.clipboard
                .writeText(window.location.href)
                .then(() => {
                    this.copied = true;
                    if (this._timer) clearTimeout(this._timer);
                    this._timer = setTimeout(() => {
                        this.copied = false;
                        this._timer = null;
                    }, 2500);
                })
                .catch(() => {});
        },
    }));
}
