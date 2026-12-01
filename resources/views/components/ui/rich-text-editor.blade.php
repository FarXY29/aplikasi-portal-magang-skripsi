@props([
    'name' => 'deskripsi',
    'id' => 'editor',
    'placeholder' => 'Jelaskan tanggung jawab, jobdesk, dan kualifikasi khusus di sini...',
    'minHeight' => '250px',
    'toolbar' => [
        'undo', 'redo', '|', 'heading', '|',
        'bold', 'italic', 'underline', 'bulletedList', 'numberedList', '|',
        'outdent', 'indent',
    ],
])

{{--
    Komponen Rich-Text Editor lokal berbasis Vite (zero-CDN & CSP-safe).
    Menyinkronkan HTML semantik langsung ke <textarea> asli dan disanitasi
    di server melalui App\Services\HtmlSanitizer::clean().
--}}

@php
    $rteConfig = json_encode([
        'toolbar' => array_values($toolbar),
        'placeholder' => $placeholder,
        'minHeight' => $minHeight,
    ]);
@endphp

<style>
    .simagang-rte-body:empty::before {
        content: attr(data-placeholder);
        color: #94a3b8;
        pointer-events: none;
    }
    .dark .simagang-rte-body:empty::before {
        color: #6b7280;
    }
    .simagang-rte-body h3 {
        font-size: 1.05rem;
        font-weight: 700;
        margin: 0.5rem 0;
    }
    .simagang-rte-body ul {
        list-style-type: disc;
        padding-left: 1.5rem;
        margin: 0.35rem 0;
    }
    .simagang-rte-body ol {
        list-style-type: decimal;
        padding-left: 1.5rem;
        margin: 0.35rem 0;
    }
</style>

<textarea id="{{ $id }}" name="{{ $name }}"
    data-rte-editor
    data-rte-config='{{ $rteConfig }}'
    placeholder="{{ $placeholder }}"
    rows="8"
    {{ $attributes->merge(['class' => 'w-full border-0 p-4 focus:ring-0 bg-white dark:bg-gray-900 text-slate-800 dark:text-gray-100']) }}>{{ $slot }}</textarea>

@once
    @push('scripts')
    <script>
        (function () {
            function mountAllEditors() {
                const editors = document.querySelectorAll('textarea[data-rte-editor]');
                if (!editors.length || !window.SimagangVendor || typeof window.SimagangVendor.richText !== 'function') {
                    return;
                }

                window.SimagangVendor.richText().then(function (mod) {
                    editors.forEach(function (el) {
                        if (el.dataset.rteMounted === '1') return;
                        let config = {};
                        try { config = JSON.parse(el.dataset.rteConfig || '{}'); } catch (e) {}
                        mod.mountRichTextEditor(el, config);
                    });
                }).catch(function (err) {
                    console.warn('Rich-text editor gagal dimuat, fallback ke textarea biasa.', err);
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', mountAllEditors);
            } else {
                mountAllEditors();
            }
            document.addEventListener('turbo:load', mountAllEditors);
        })();
    </script>
    @endpush
@endonce
