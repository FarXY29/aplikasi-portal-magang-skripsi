@php
    $meta = \App\Support\AuditEventCatalog::resolve((string) $action);
    $compact = $compact ?? false;
@endphp

<span class="inline-flex items-center gap-1.5 {{ $compact ? 'px-2 py-0.5 text-[10px]' : 'px-2.5 py-1 text-[11px]' }} rounded-lg font-bold border {{ $meta['badge_class'] }} whitespace-nowrap"
      title="{{ $meta['action'] }}">
    <i class="{{ $meta['icon'] }} text-[10px] opacity-85" aria-hidden="true"></i>
    <span>{{ $meta['label'] }}</span>
</span>
