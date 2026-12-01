/**
 * SIMAGANG Local Rich-Text Editor (Zero-CDN, CSP-safe)
 * Provides basic formatting toolbar synced directly to the underlying <textarea>.
 */

const BUTTON_DEFS = {
    heading: {
        label: 'H3',
        title: 'Subjudul',
        icon: null,
        run: () => document.execCommand('formatBlock', false, 'h3'),
    },
    bold: {
        label: 'B',
        title: 'Tebal (Ctrl+B)',
        icon: 'fas fa-bold',
        run: () => document.execCommand('bold'),
    },
    italic: {
        label: 'I',
        title: 'Miring (Ctrl+I)',
        icon: 'fas fa-italic',
        run: () => document.execCommand('italic'),
    },
    underline: {
        label: 'U',
        title: 'Garis Bawah (Ctrl+U)',
        icon: 'fas fa-underline',
        run: () => document.execCommand('underline'),
    },
    bulletedList: {
        label: 'UL',
        title: 'Daftar Poin',
        icon: 'fas fa-list-ul',
        run: () => document.execCommand('insertUnorderedList'),
    },
    numberedList: {
        label: 'OL',
        title: 'Daftar Bernomor',
        icon: 'fas fa-list-ol',
        run: () => document.execCommand('insertOrderedList'),
    },
    outdent: {
        label: 'Outdent',
        title: 'Kurangi Indentasi',
        icon: 'fas fa-outdent',
        run: () => document.execCommand('outdent'),
    },
    indent: {
        label: 'Indent',
        title: 'Tambah Indentasi',
        icon: 'fas fa-indent',
        run: () => document.execCommand('indent'),
    },
    undo: {
        label: 'Undo',
        title: 'Batalkan',
        icon: 'fas fa-undo',
        run: () => document.execCommand('undo'),
    },
    redo: {
        label: 'Redo',
        title: 'Ulangi',
        icon: 'fas fa-redo',
        run: () => document.execCommand('redo'),
    },
};

export function mountRichTextEditor(textarea, config = {}) {
    if (!textarea || textarea.dataset.rteMounted === '1') {
        return;
    }
    textarea.dataset.rteMounted = '1';

    const toolbarItems = Array.isArray(config.toolbar) && config.toolbar.length
        ? config.toolbar
        : ['heading', '|', 'bold', 'italic', 'underline', 'bulletedList', 'numberedList', '|', 'outdent', 'indent', '|', 'undo', 'redo'];

    const wrapper = document.createElement('div');
    wrapper.className = 'simagang-rte w-full bg-white dark:bg-gray-900';

    const toolbar = document.createElement('div');
    toolbar.setAttribute('role', 'toolbar');
    toolbar.setAttribute('aria-label', 'Format Teks');
    toolbar.className = 'flex flex-wrap items-center gap-1 px-3 py-2 bg-slate-50 dark:bg-gray-800 border-b border-slate-200 dark:border-gray-700';

    const editable = document.createElement('div');
    editable.contentEditable = 'true';
    editable.setAttribute('role', 'textbox');
    editable.setAttribute('aria-multiline', 'true');
    editable.dataset.placeholder = config.placeholder || '';
    editable.style.minHeight = config.minHeight || '250px';
    editable.className = 'simagang-rte-body prose prose-sm dark:prose-invert max-w-none p-4 focus:outline-none text-slate-800 dark:text-gray-100 leading-relaxed';
    editable.innerHTML = textarea.value || '';

    const syncToTextarea = () => {
        const html = editable.innerHTML.trim();
        textarea.value = html === '<br>' ? '' : html;
        textarea.dispatchEvent(new Event('input', { bubbles: true }));
    };

    toolbarItems.forEach((item) => {
        if (item === '|') {
            const sep = document.createElement('span');
            sep.setAttribute('aria-hidden', 'true');
            sep.className = 'w-px h-5 bg-slate-200 dark:bg-gray-700 mx-1';
            toolbar.appendChild(sep);
            return;
        }

        const def = BUTTON_DEFS[item];
        if (!def) return;

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.title = def.title;
        btn.setAttribute('aria-label', def.title);
        btn.className = 'min-w-[32px] h-8 px-2 rounded-lg text-xs font-bold text-slate-600 dark:text-gray-300 hover:bg-slate-200/70 dark:hover:bg-gray-700 hover:text-teal-700 dark:hover:text-teal-300 transition flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-500';

        if (def.icon) {
            const icon = document.createElement('i');
            icon.className = def.icon;
            icon.setAttribute('aria-hidden', 'true');
            btn.appendChild(icon);
        } else {
            btn.textContent = def.label;
        }

        btn.addEventListener('mousedown', (e) => {
            e.preventDefault();
        });
        btn.addEventListener('click', () => {
            editable.focus();
            def.run();
            syncToTextarea();
        });

        toolbar.appendChild(btn);
    });

    editable.addEventListener('input', syncToTextarea);
    editable.addEventListener('blur', syncToTextarea);

    const form = textarea.closest('form');
    if (form) {
        form.addEventListener('submit', syncToTextarea);
    }

    textarea.classList.add('hidden');
    textarea.parentNode.insertBefore(wrapper, textarea);
    wrapper.appendChild(toolbar);
    wrapper.appendChild(editable);
}
