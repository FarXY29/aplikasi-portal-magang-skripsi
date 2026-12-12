@props([
    'href',
    'label',
    'icon',
    'active' => false,
    'badge' => 0,
    'tone' => 'teal',
    'external' => false,
])

@php
    $badgeCount = (int) $badge;
    $badgeText = $badgeCount > 99 ? '99+' : (string) $badgeCount;
    $isAmber = $tone === 'amber';

    $tooltipSub = match (true) {
        $badgeCount > 0 => $badgeCount.' perlu ditinjau',
        $external => 'Buka di tab baru',
        default => null,
    };

    $rowClasses = match (true) {
        $active && $isAmber => 'bg-amber-50/90 dark:bg-amber-500/10 text-amber-800 dark:text-amber-300 font-semibold',
        $active => 'bg-teal-50/90 dark:bg-teal-500/10 text-teal-800 dark:text-teal-300 font-semibold',
        $isAmber => 'text-slate-600 dark:text-slate-400 font-medium hover:bg-amber-50/70 dark:hover:bg-amber-500/10 hover:text-amber-800 dark:hover:text-amber-300',
        default => 'text-slate-600 dark:text-slate-400 font-medium hover:bg-slate-100/80 dark:hover:bg-slate-900 hover:text-slate-900 dark:hover:text-slate-100',
    };

    $iconClasses = match (true) {
        $active && $isAmber => 'text-amber-600 dark:text-amber-400',
        $active => 'text-teal-600 dark:text-teal-400',
        $isAmber => 'text-slate-400 dark:text-slate-500 group-hover:text-amber-600 dark:group-hover:text-amber-400',
        default => 'text-slate-400 dark:text-slate-500 group-hover:text-slate-700 dark:group-hover:text-slate-200',
    };

    $indicatorClasses = $isAmber
        ? 'bg-amber-500 dark:bg-amber-400'
        : 'bg-teal-600 dark:bg-teal-400';

    $badgeClasses = $isAmber
        ? 'bg-amber-500 text-white dark:bg-amber-500/90 dark:text-slate-950'
        : 'bg-teal-600 text-white dark:bg-teal-500 dark:text-slate-950';

    $dotClasses = $isAmber
        ? 'bg-amber-500'
        : 'bg-teal-500';
@endphp

<a href="{{ $href }}"
   @if($external) target="_blank" rel="noopener noreferrer" @endif
   @if($active) aria-current="page" @endif
   @click="sidebarOpen = false"
   @mouseenter="showTooltip($el, {{ \Illuminate\Support\Js::from($label) }}, {{ \Illuminate\Support\Js::from($tooltipSub) }})"
   @mouseleave="hideTooltip()"
   @focus="showTooltip($el, {{ \Illuminate\Support\Js::from($label) }}, {{ \Illuminate\Support\Js::from($tooltipSub) }})"
   @blur="hideTooltip()"
   class="group relative flex items-center text-[13.5px] leading-snug rounded-xl transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-500/70 focus-visible:ring-offset-1 dark:focus-visible:ring-offset-slate-950 {{ $rowClasses }}"
   :class="sidebarCollapsed ? 'px-3 py-2.5 lg:px-0 lg:justify-center' : 'px-3 py-2.5'">

    @if($active)
        <span aria-hidden="true"
              class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-5 rounded-r-full {{ $indicatorClasses }}"></span>
    @endif

    <span class="relative flex items-center justify-center w-5 h-5 flex-shrink-0 transition-transform duration-150 group-hover:scale-105"
          :class="sidebarCollapsed ? 'mr-3 lg:mr-0' : 'mr-3'">
        <i class="{{ $icon }} text-[14px] {{ $iconClasses }}" aria-hidden="true"></i>

        @if($badgeCount > 0)
            <span x-show="sidebarCollapsed"
                  x-cloak
                  aria-hidden="true"
                  class="hidden lg:block absolute -top-1 -right-1 w-2 h-2 rounded-full ring-2 ring-white dark:ring-slate-950 {{ $dotClasses }}"></span>
        @endif
    </span>

    <span data-sidebar-collapse-hide
          class="truncate flex-1"
          :class="sidebarCollapsed ? 'lg:hidden' : ''">{{ $label }}</span>

    @if($badgeCount > 0)
        <span data-sidebar-collapse-hide
              class="ml-2 inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[10px] font-bold tabular-nums leading-none flex-shrink-0 {{ $badgeClasses }}"
              :class="sidebarCollapsed ? 'lg:hidden' : ''"
              aria-label="{{ $badgeCount }} perlu ditinjau">
            {{ $badgeText }}
        </span>
    @elseif($external)
        <i data-sidebar-collapse-hide
           class="fas fa-external-link-alt text-[10px] text-slate-400 dark:text-slate-500 ml-2 opacity-70 group-hover:opacity-100 flex-shrink-0"
           :class="sidebarCollapsed ? 'lg:hidden' : ''"
           aria-hidden="true"></i>
    @endif
</a>
