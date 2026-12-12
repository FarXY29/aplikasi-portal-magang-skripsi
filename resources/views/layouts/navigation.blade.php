@php
    $user = Auth::user();
    $userInitial = strtoupper(substr($user->name, 0, 1));
    $roleLabel = $sidebarRoleLabel ?? ucwords(str_replace('_', ' ', (string) $user->role));
    $groups = $sidebarGroups ?? [];
@endphp

<!-- 1. TOP BRAND HEADER -->
<div class="flex items-center h-16 min-h-[4rem] max-h-16 border-b border-slate-200/80 dark:border-slate-800/90 flex-shrink-0 box-border transition-all duration-200 overflow-x-hidden"
     :class="sidebarCollapsed ? 'justify-between px-4 lg:justify-center lg:px-2' : 'justify-between px-4'">

    <a href="{{ route('home') }}"
       @click="sidebarOpen = false"
       class="flex items-center gap-3 group min-w-0 rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-500/70"
       :class="sidebarCollapsed ? 'lg:justify-center' : ''"
       @mouseenter="showTooltip($el, {{ \Illuminate\Support\Js::from(config('app.name', 'Portal Magang')) }}, 'Beranda Publik')"
       @mouseleave="hideTooltip()">
        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-teal-600 to-teal-700 text-white flex items-center justify-center p-1.5 shadow-sm group-hover:scale-105 transition-transform duration-150 flex-shrink-0">
            <x-ui.application-logo class="w-full h-full fill-current text-white" />
        </div>
        <div data-sidebar-collapse-hide
             class="flex flex-col min-w-0"
             :class="sidebarCollapsed ? 'lg:hidden' : ''">
            <span class="text-[15px] font-black tracking-tight leading-tight text-slate-900 dark:text-slate-100 truncate">
                Portal <span class="text-teal-600 dark:text-teal-400">Magang</span>
            </span>
            <span class="text-[10px] font-semibold uppercase tracking-widest text-slate-400 dark:text-slate-500 truncate mt-0.5">
                Pemkot Banjarmasin
            </span>
        </div>
    </a>

    <!-- Tombol Tutup untuk Drawer Mobile & Tablet (< lg) -->
    <button type="button"
            @click="sidebarOpen = false"
            class="lg:hidden w-8 h-8 rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900 hover:text-slate-900 dark:hover:text-slate-100 flex items-center justify-center transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-500/70 flex-shrink-0"
            aria-label="Tutup Menu Navigasi">
        <i class="fas fa-times text-sm" aria-hidden="true"></i>
    </button>
</div>

<!-- 2. MAIN SCROLLABLE NAVIGATION -->
<nav aria-label="Navigasi Utama"
     class="flex-1 overflow-y-auto overflow-x-hidden custom-scrollbar transition-all duration-200"
     :class="sidebarCollapsed ? 'px-3 py-4 space-y-5 lg:px-2.5 lg:py-4 lg:space-y-3' : 'px-3 py-4 space-y-5'">

    @foreach($groups as $groupIndex => $group)
        <div class="space-y-1">
            @if($groupIndex > 0)
                <div class="hidden lg:block mx-auto w-6 h-px bg-slate-200 dark:bg-slate-800 my-2"
                     :class="sidebarCollapsed ? '' : 'lg:hidden'"
                     aria-hidden="true"></div>
            @endif

            <p data-sidebar-collapse-hide
               class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400 dark:text-slate-500 truncate select-none"
               :class="sidebarCollapsed ? 'lg:hidden' : ''">
                {{ $group['label'] }}
            </p>

            @foreach($group['items'] as $navItem)
                <x-ui.sidebar-link
                    :href="$navItem['href']"
                    :label="$navItem['label']"
                    :icon="$navItem['icon']"
                    :active="$navItem['active']"
                    :badge="$navItem['badge']"
                    :tone="$navItem['tone']"
                    :external="$navItem['external']"
                />
            @endforeach
        </div>
    @endforeach
</nav>

<!-- 3. BOTTOM ACCOUNT TRIGGER & UPWARD POPOVER MENU -->
<div x-data="{
        accountMenuOpen: false,
        isDark: document.documentElement.classList.contains('dark'),
        toggleDarkMode() {
            this.isDark = !this.isDark;
            localStorage.theme = this.isDark ? 'dark' : 'light';
            document.documentElement.classList.toggle('dark', this.isDark);
        }
     }"
     @click.outside="accountMenuOpen = false"
     @keydown.escape.window="accountMenuOpen = false"
     class="relative border-t border-slate-200/80 dark:border-slate-800/90 p-2.5 flex-shrink-0">

    <!-- Upward Popover Menu -->
    <div x-show="accountMenuOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 translate-y-1.5 scale-[0.98]"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-1.5 scale-[0.98]"
         role="menu"
         aria-label="Menu Akun"
         class="absolute z-50 bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 rounded-2xl shadow-xl shadow-slate-900/10 dark:shadow-black/40 p-1.5"
         :class="sidebarCollapsed ? 'bottom-full left-2.5 right-2.5 mb-2 lg:bottom-2.5 lg:left-full lg:right-auto lg:ml-2.5 lg:mb-0 lg:w-64' : 'bottom-full left-2.5 right-2.5 mb-2'">

        <!-- Ringkasan Identitas -->
        <div class="px-3 py-2 border-b border-slate-100 dark:border-slate-800 mb-1">
            <p class="text-xs font-bold text-slate-900 dark:text-slate-100 truncate">{{ $user->name }}</p>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate mt-0.5">{{ $user->email }}</p>
        </div>

        <!-- Pengaturan Profil -->
        <a href="{{ route('profile.edit') }}"
           role="menuitem"
           @click="accountMenuOpen = false; sidebarOpen = false"
           class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] font-medium transition-colors {{ request()->routeIs('profile.*') ? 'bg-teal-50 dark:bg-teal-500/10 text-teal-800 dark:text-teal-300 font-semibold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100/80 dark:hover:bg-slate-800' }}">
            <i class="fas fa-user-circle w-4 text-center {{ request()->routeIs('profile.*') ? 'text-teal-600 dark:text-teal-400' : 'text-slate-400 dark:text-slate-500' }}" aria-hidden="true"></i>
            <span class="truncate">Pengaturan Profil</span>
        </a>

        <!-- Beranda Publik -->
        <a href="{{ route('home') }}"
           role="menuitem"
           @click="accountMenuOpen = false; sidebarOpen = false"
           class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100/80 dark:hover:bg-slate-800 transition-colors">
            <i class="fas fa-globe w-4 text-center text-slate-400 dark:text-slate-500" aria-hidden="true"></i>
            <span class="truncate">Beranda Publik</span>
        </a>

        <!-- Mode Gelap Toggle -->
        <button type="button"
                role="menuitemcheckbox"
                :aria-checked="isDark ? 'true' : 'false'"
                @click="toggleDarkMode()"
                class="w-full flex items-center justify-between gap-2.5 px-3 py-2 rounded-xl text-[13px] font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100/80 dark:hover:bg-slate-800 transition-colors">
            <span class="flex items-center gap-2.5 min-w-0">
                <i class="fas w-4 text-center text-slate-400 dark:text-slate-500"
                   :class="isDark ? 'fa-sun text-amber-400' : 'fa-moon'"
                   aria-hidden="true"></i>
                <span class="truncate">Mode Gelap</span>
            </span>
            <span class="relative inline-flex h-5 w-9 flex-shrink-0 items-center rounded-full transition-colors duration-200"
                  :class="isDark ? 'bg-teal-600' : 'bg-slate-300 dark:bg-slate-700'">
                <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white shadow-sm transition-transform duration-200"
                      :class="isDark ? 'translate-x-[18px]' : 'translate-x-0.5'"></span>
            </span>
        </button>

        <div class="my-1 border-t border-slate-100 dark:border-slate-800"></div>

        <!-- Keluar -->
        <form method="POST" action="{{ route('logout') }}" data-turbo="false">
            @csrf
            <button type="submit"
                    role="menuitem"
                    class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/50 transition-colors text-left">
                <i class="fas fa-sign-out-alt w-4 text-center" aria-hidden="true"></i>
                <span class="truncate">Keluar</span>
            </button>
        </form>
    </div>

    <!-- Compact User Trigger Button -->
    <button type="button"
            @click="accountMenuOpen = !accountMenuOpen; hideTooltip()"
            :aria-expanded="accountMenuOpen ? 'true' : 'false'"
            aria-haspopup="menu"
            @mouseenter="if (!accountMenuOpen) showTooltip($el, {{ \Illuminate\Support\Js::from($user->name) }}, {{ \Illuminate\Support\Js::from($roleLabel) }})"
            @mouseleave="hideTooltip()"
            class="w-full flex items-center rounded-xl transition-colors duration-150 text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-500/70"
            :class="[
                accountMenuOpen ? 'bg-slate-100 dark:bg-slate-900' : 'hover:bg-slate-100/80 dark:hover:bg-slate-900',
                sidebarCollapsed ? 'gap-2.5 p-2 lg:justify-center lg:p-1.5' : 'gap-2.5 p-2'
            ]">
        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-teal-600 to-teal-700 text-white flex items-center justify-center font-bold text-xs shadow-sm flex-shrink-0">
            {{ $userInitial }}
        </div>

        <div data-sidebar-collapse-hide
             class="min-w-0 flex-1"
             :class="sidebarCollapsed ? 'lg:hidden' : ''">
            <p class="text-xs font-bold text-slate-900 dark:text-slate-100 truncate leading-tight">{{ $user->name }}</p>
            <p class="text-[11px] font-medium text-slate-500 dark:text-slate-400 truncate leading-tight mt-0.5">{{ $roleLabel }}</p>
        </div>

        <i data-sidebar-collapse-hide
           class="fas fa-chevron-up text-[10px] text-slate-400 dark:text-slate-500 transition-transform duration-150 flex-shrink-0"
           :class="[
               accountMenuOpen ? 'rotate-180 text-teal-600 dark:text-teal-400' : '',
               sidebarCollapsed ? 'lg:hidden' : ''
           ]"
           aria-hidden="true"></i>
    </button>
</div>
