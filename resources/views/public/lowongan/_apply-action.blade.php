@php
    $isMobile = ($variant ?? 'desktop') === 'mobile';
    $primaryClass = $isMobile
        ? 'w-full bg-teal-700 hover:bg-teal-800 text-white h-12 px-5 rounded-2xl font-black shadow-lg shadow-teal-600/30 transition text-xs uppercase tracking-wider flex items-center justify-center gap-2 active:scale-95'
        : 'bg-teal-700 hover:bg-teal-800 text-white px-6 py-3 rounded-xl font-black shadow-md transition text-xs uppercase tracking-wider flex items-center gap-2 active:scale-95';
    $disabledClass = $isMobile
        ? 'w-full bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 h-12 px-4 rounded-2xl font-bold cursor-not-allowed text-xs uppercase tracking-wider flex items-center justify-center gap-1.5'
        : 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-5 py-3 rounded-xl font-bold cursor-not-allowed text-xs uppercase tracking-wider flex items-center gap-1.5';
    $previewClass = $isMobile
        ? 'w-full h-12 px-4 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200 border border-gray-200 dark:border-gray-700 rounded-2xl font-bold text-xs uppercase tracking-wider'
        : 'px-5 py-3 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200 border border-gray-200 dark:border-gray-700 rounded-xl font-bold text-xs uppercase tracking-wider';
@endphp

@switch($detail['action_state'])
    @case('apply')
        <a href="{{ $detail['apply_url'] }}" class="{{ $primaryClass }}">
            <span>Ajukan Lamaran</span>
            <i class="fas fa-arrow-right text-xs"></i>
        </a>
        @break

    @case('guest_apply')
        <a href="{{ $detail['apply_url'] }}" class="{{ $primaryClass }}">
            <span>Masuk &amp; Lamar</span>
            <i class="fas fa-arrow-right text-xs"></i>
        </a>
        @break

    @case('mismatch')
        <button disabled title="Kualifikasi yang dibutuhkan: {{ $detail['req_label'] }}" class="{{ $disabledClass }}">
            <i class="fas fa-lock text-xs"></i>
            @if($isMobile)
                <span class="truncate">Syarat Tidak Sesuai ({{ $detail['req_label_mobile'] }})</span>
            @else
                <span>Syarat Tidak Sesuai (Khusus: {{ $detail['req_label_desktop'] }})</span>
            @endif
        </button>
        @break

    @case('preview')
        <button disabled class="{{ $previewClass }}">
            Pratinjau Portal
        </button>
        @break

    @default
        <button disabled class="{{ $disabledClass }}">
            Lowongan Ditutup
        </button>
@endswitch
