<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="view-transition" content="same-origin">
    <meta name="theme-color" content="#0d9488">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Portal Magang">
    <link rel="apple-touch-icon" href="{{ asset('images/Banjarmasin_Logo.svg.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">

    <title>{{ config('app.name', 'Portal Magang') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }

        /* Zero-flash collapsed desktop sidebar sebelum Alpine terhidrasi */
        @media (min-width: 1024px) {
            html.sidebar-collapsed #app-sidebar { width: 5rem; }
            html.sidebar-collapsed #app-sidebar [data-sidebar-collapse-hide] { display: none; }
        }

        /* Transisi tombol aksi & baris tabel (dipakai lintas halaman admin) */
        .action-btn { transition: all 0.2s ease; }
        .action-btn:hover { transform: translateY(-1px); }
        .table-row { transition: background-color 0.15s ease; }
    </style>
    @stack('head')
    @stack('styles')
    <script>
        (function () {
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        if (localStorage.getItem('sidebarCollapsed') === 'true') {
            document.documentElement.classList.add('sidebar-collapsed');
        } else {
            document.documentElement.classList.remove('sidebar-collapsed');
        }

        // Dynamically listen to OS theme changes if user has not manually set a preference
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
            if (!('theme' in localStorage)) {
                if (e.matches) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }
        });

        // Force HTTPS on public domains (e.g. Cloudflare Tunnels) for camera/location APIs
        const isLocal = ['localhost', '127.0.0.1', '::1'].includes(location.hostname) || 
                        !location.hostname.includes('.') ||
                        location.hostname.endsWith('.test') ||
                        location.hostname.endsWith('.dev') ||
                        location.hostname.endsWith('.local') ||
                        location.hostname.startsWith('192.168.') || 
                        location.hostname.startsWith('10.') || 
                        location.hostname.startsWith('172.');
        if (location.protocol !== 'https:' && !isLocal) {
            location.replace('https:' + location.href.substring(location.protocol.length));
        }
        })();
    </script>
</head>
<body class="font-sans antialiased bg-slate-50 dark:bg-gray-900 text-slate-800 dark:text-gray-100 transition-colors duration-300" 
      x-data="{ 
          sidebarOpen: false, 
          sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true',
          activeTooltip: null,
          tooltipSub: null,
          tooltipTop: 0,
          showTooltip(el, text, sub = null) {
              if (!this.sidebarCollapsed || window.innerWidth < 1024) return;
              const rect = el.getBoundingClientRect();
              this.tooltipTop = rect.top + (rect.height / 2);
              this.activeTooltip = text;
              this.tooltipSub = sub;
          },
          hideTooltip() {
              this.activeTooltip = null;
              this.tooltipSub = null;
          },
          toggleSidebarCollapse() {
              this.sidebarCollapsed = !this.sidebarCollapsed;
              localStorage.setItem('sidebarCollapsed', this.sidebarCollapsed);
              document.documentElement.classList.toggle('sidebar-collapsed', this.sidebarCollapsed);
              this.hideTooltip();
          },
          handleGlobalKeydown(e) {
              if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'b' && window.innerWidth >= 1024) {
                  const tag = e.target?.tagName;
                  if (['INPUT', 'TEXTAREA', 'SELECT'].includes(tag) || e.target?.isContentEditable) return;
                  e.preventDefault();
                  this.toggleSidebarCollapse();
              }
          }
      }" 
      @keydown.escape.window="sidebarOpen = false"
      @keydown.window="handleGlobalKeydown($event)"
      @open-mobile-menu.window="sidebarOpen = true">
    
    <div class="flex h-screen overflow-hidden">

        <!-- Backdrop untuk Mode Drawer (Mobile & Tablet < lg) -->
        <div x-show="sidebarOpen" x-cloak 
             x-transition:enter="transition-opacity ease-linear duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false" 
             class="fixed inset-0 z-40 bg-slate-950/50 backdrop-blur-[2px] lg:hidden">
        </div>

        <!-- MAIN SIDEBAR (Unified Desktop Rail & Mobile/Tablet Slide-Over Drawer) -->
        <aside id="app-sidebar"
               aria-label="Sidebar Navigasi"
               :class="{
                   'translate-x-0': sidebarOpen,
                   '-translate-x-full': !sidebarOpen,
                   'lg:w-20': sidebarCollapsed,
                   'lg:w-64': !sidebarCollapsed
               }"
               class="flex fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] lg:max-w-none bg-white dark:bg-slate-950 border-r border-slate-200/80 dark:border-slate-800/90 shadow-2xl lg:shadow-none lg:static lg:inset-auto lg:translate-x-0 transition-all duration-200 ease-out transform h-full flex-col flex-shrink-0 -translate-x-full">
            @include('layouts.navigation')
        </aside>

        <!-- MAIN CONTENT WRAPPER -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-slate-50 dark:bg-gray-900">
            
            <!-- DESKTOP & TABLET HEADER (md dan ke atas) -->
            <header class="hidden md:flex bg-white/85 dark:bg-gray-900/85 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800/90 h-16 min-h-[4rem] max-h-16 items-center justify-between px-6 lg:px-8 z-30 sticky top-0 flex-shrink-0 box-border">
                
                <!-- Sisi Kiri: Hamburger + Toggle Collapse + Breadcrumb / Status Peran -->
                <div class="flex items-center gap-3.5 flex-1 min-w-0">
                    <!-- Tombol Hamburger (Muncul pada tablet md ke lg untuk membuka drawer sidebar) -->
                    <button type="button"
                            @click="sidebarOpen = true"
                            :aria-expanded="sidebarOpen ? 'true' : 'false'"
                            aria-controls="app-sidebar"
                            class="w-9 h-9 -ml-1.5 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:text-teal-700 dark:hover:text-teal-400 hover:bg-slate-100/90 dark:hover:bg-slate-800 rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-500/70 lg:hidden transition active:scale-95 flex-shrink-0"
                            title="Buka Menu Navigasi"
                            aria-label="Buka Menu Navigasi">
                        <i class="fas fa-bars text-base" aria-hidden="true"></i>
                    </button>

                    <!-- Tombol Tunggal Toggle Collapse Sidebar (Desktop lg ke atas) -->
                    <button type="button"
                            @click="toggleSidebarCollapse()"
                            :aria-expanded="sidebarCollapsed ? 'false' : 'true'"
                            aria-controls="app-sidebar"
                            class="hidden lg:flex w-9 h-9 -ml-1.5 items-center justify-center text-slate-500 dark:text-slate-400 hover:text-teal-700 dark:hover:text-teal-400 hover:bg-slate-100/90 dark:hover:bg-slate-800 rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-500/70 transition active:scale-95 flex-shrink-0"
                            :title="sidebarCollapsed ? 'Perluas Sidebar (Ctrl+B)' : 'Kecilkan Sidebar (Ctrl+B)'"
                            :aria-label="sidebarCollapsed ? 'Perluas Sidebar' : 'Kecilkan Sidebar'">
                        <i class="fas text-sm transition-transform duration-200" :class="sidebarCollapsed ? 'fa-indent' : 'fa-outdent'" aria-hidden="true"></i>
                    </button>
                    
                    <div class="flex items-center gap-2.5 text-xs font-semibold text-slate-500 dark:text-gray-400 truncate">
                        <span class="inline-flex items-center gap-1.5 font-black text-slate-800 dark:text-gray-200">
                            <i class="fas fa-layer-group text-teal-600 dark:text-teal-400 text-xs" aria-hidden="true"></i>
                            {{ config('app.name', 'Portal Magang') }}
                        </span>
                        <i class="fas fa-chevron-right text-[9px] text-slate-300 dark:text-gray-600" aria-hidden="true"></i>
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-teal-50 dark:bg-teal-500/10 text-teal-700 dark:text-teal-300 border border-teal-200/70 dark:border-teal-800/70 tracking-wider">
                            {{ $sidebarRoleLabel ?? str_replace('_', ' ', Auth::user()->role) }}
                        </span>
                    </div>
                </div>

                <!-- Sisi Kanan: Combined Date & Time Pill + Notification Bell -->
                <div class="flex items-center gap-3 print:hidden">
                    
                    <!-- Combined Date & Time Pill -->
                    <div class="flex items-center gap-3 bg-slate-100/90 dark:bg-gray-800/80 px-3.5 py-1.5 rounded-xl border border-slate-200/80 dark:border-gray-700/60 shadow-sm text-xs">
                        <div class="flex items-center gap-1.5 font-bold text-slate-600 dark:text-gray-300">
                            <i class="far fa-calendar-alt text-teal-600 dark:text-teal-400 text-xs" aria-hidden="true"></i>
                            <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                        </div>
                        <div class="h-3.5 w-px bg-slate-300 dark:bg-gray-600"></div>
                        <div id="realtime-clock" data-turbo-permanent class="flex items-center gap-1.5 font-mono font-black text-teal-700 dark:text-teal-400">
                            <i class="far fa-clock text-xs" aria-hidden="true"></i>
                            <span id="clock-span">00:00:00</span>
                        </div>
                    </div>

                    @include('layouts.partials._notification-bell')
                </div>
            </header>

            <!-- MOBILE NATIVE TOP BAR (Android & iOS < md) -->
            <header class="md:hidden sticky top-0 z-30 bg-white/90 dark:bg-slate-950/90 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800/90 px-4 py-3 flex items-center justify-between">
                <div class="flex items-center gap-2.5 min-w-0">
                    <!-- Tombol Hamburger Mobile (Membuka Unified Sidebar Drawer) -->
                    <button type="button"
                            @click="sidebarOpen = true"
                            :aria-expanded="sidebarOpen ? 'true' : 'false'"
                            aria-controls="app-sidebar"
                            class="w-9 h-9 -ml-1 flex items-center justify-center rounded-xl text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-900 hover:text-teal-700 dark:hover:text-teal-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-500/70 active:scale-95 transition flex-shrink-0"
                            title="Buka Menu Navigasi"
                            aria-label="Buka Menu Navigasi">
                        <i class="fas fa-bars text-lg" aria-hidden="true"></i>
                    </button>

                    <!-- Brand Logo Mobile -->
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-teal-600 to-teal-700 text-white flex items-center justify-center p-1 shadow-sm flex-shrink-0">
                            <x-ui.application-logo class="w-full h-full fill-current text-white" />
                        </div>
                        <div class="min-w-0">
                            <h1 class="text-sm font-black text-slate-900 dark:text-slate-100 leading-none truncate">Portal<span class="text-teal-600 dark:text-teal-400">Magang</span></h1>
                            <span class="inline-block mt-0.5 px-1.5 py-0.5 text-[8px] font-bold uppercase bg-teal-50 dark:bg-teal-500/10 text-teal-800 dark:text-teal-300 rounded border border-teal-200/70 dark:border-teal-800/70 tracking-wider">
                                {{ $sidebarRoleLabel ?? str_replace('_', ' ', Auth::user()->role) }}
                            </span>
                        </div>
                    </a>
                </div>

                <div class="flex items-center gap-2">
                    @include('layouts.partials._notification-bell')

                    <div id="mobile-clock" data-turbo-permanent class="text-[11px] font-mono font-bold text-teal-800 dark:text-teal-300 bg-teal-50/90 dark:bg-teal-500/10 px-2.5 py-1.5 rounded-lg border border-teal-200/70 dark:border-teal-800/70">
                        <i class="far fa-clock mr-1 text-teal-600 dark:text-teal-400" aria-hidden="true"></i><span id="mobile-clock-span">00:00:00</span>
                    </div>
                </div>
            </header>

            <!-- MAIN BODY SLOT -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 dark:bg-gray-900 custom-scrollbar p-4 pb-24 md:p-6 lg:p-8 md:pb-8">
                @if(isset($header))
                    <div class="max-w-7xl mx-auto mb-6">
                        {{ $header }}
                    </div>
                @endif
                {{ $slot }}
            </main>

        </div>
    </div>

    @include('layouts.partials._mobile-bottom-nav')
    <script>
        (function () {
            let clockTimer = null;

            function updateClock() {
                const clockSpan = document.getElementById('clock-span');
                const mobileClockSpan = document.getElementById('mobile-clock-span');
                if (!clockSpan && !mobileClockSpan) return;

                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');
                const timeStr = `${hours}:${minutes}:${seconds}`;
                if (clockSpan) clockSpan.textContent = timeStr;
                if (mobileClockSpan) mobileClockSpan.textContent = timeStr;
            }

            function startClock() {
                updateClock();
                clearInterval(clockTimer);
                clockTimer = setInterval(updateClock, 1000);

                // Close the sidebar drawer after every Turbo navigation so a
                // half-open state never carries over between pages.
                if (window.Alpine && typeof window.Alpine.$data === 'function') {
                    try {
                        const bodyData = window.Alpine.$data(document.body);
                        if (bodyData && 'sidebarOpen' in bodyData) {
                            bodyData.sidebarOpen = false;
                        }
                    } catch (e) {
                        /* body not yet initialised by Alpine; nothing to reset. */
                    }
                }
            }

            // First load + every Turbo navigation (turbo:load fires on initial load too).
            document.addEventListener('turbo:load', startClock);
            if (document.readyState !== 'loading') {
                startClock();
            } else {
                document.addEventListener('DOMContentLoaded', startClock, { once: true });
            }

            // Stop the interval while Turbo snapshots the page to avoid orphan timers.
            document.addEventListener('turbo:before-cache', function () {
                clearInterval(clockTimer);
                clockTimer = null;
            });
        })();
    </script>
    <!-- Global Image Modal (Native <dialog>) -->
    <dialog id="global-image-modal" closedby="any" class="modern-dialog fixed inset-0 z-50 max-w-5xl w-full p-4 sm:p-6 outline-none bg-transparent">
        <div class="relative max-w-5xl max-h-[92vh] w-full flex flex-col items-center justify-center">
            <!-- Top Controls Bar -->
            <div class="w-full flex items-center justify-between gap-4 mb-3 text-white">
                <div class="flex items-center gap-2.5 truncate">
                    <div class="w-7 h-7 rounded-lg bg-white/10 backdrop-blur-md flex items-center justify-center text-teal-400 border border-white/15">
                        <i class="fas fa-image text-xs"></i>
                    </div>
                    <span id="global-image-modal-title" class="text-xs sm:text-sm font-bold tracking-wide truncate text-gray-100">Pratinjau Foto</span>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a id="global-image-modal-link" href="#" target="_blank" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold backdrop-blur-md border border-white/15 transition flex items-center gap-1.5 shadow-xs" title="Buka berkas di tab baru">
                        <i class="fas fa-external-link-alt text-[10px]"></i>
                        <span class="hidden sm:inline">Buka Asli</span>
                    </a>
                    <button type="button" onclick="closeImageModal()" class="w-8 h-8 rounded-xl bg-white/10 hover:bg-rose-600/80 text-white flex items-center justify-center backdrop-blur-md border border-white/15 transition focus:outline-none shadow-xs" title="Tutup (Esc)">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                </div>
            </div>

            <!-- Image Viewport -->
            <div class="relative w-full flex items-center justify-center overflow-hidden rounded-2xl bg-black/60 border border-white/10 p-1.5 shadow-2xl">
                <img id="global-image-modal-img" src="" class="max-w-full max-h-[80vh] object-contain rounded-xl select-none" alt="Preview Image">
            </div>
        </div>
    </dialog>

    <script>
        function openImageModal(src, title = 'Pratinjau Foto') {
            const modal = document.getElementById('global-image-modal');
            const img = document.getElementById('global-image-modal-img');
            const titleEl = document.getElementById('global-image-modal-title');
            const linkEl = document.getElementById('global-image-modal-link');
            
            if (!modal || !img) return;

            img.src = src;
            if (titleEl) titleEl.textContent = title || 'Pratinjau Foto';
            if (linkEl) linkEl.href = src;

            if (typeof modal.showModal === 'function') {
                modal.showModal();
            }
        }
        
        function closeImageModal() {
            const modal = document.getElementById('global-image-modal');
            const img = document.getElementById('global-image-modal-img');
            
            if (!modal) return;

            if (typeof modal.close === 'function') {
                modal.close();
            }
            
            setTimeout(() => {
                if (img) img.src = '';
            }, 250);
        }
        
        (function() {
            const imgModal = document.getElementById('global-image-modal');
            if (imgModal) {
                imgModal.addEventListener('click', function(e) {
                    if (e.target !== imgModal) return;
                    const rect = imgModal.getBoundingClientRect();
                    const isInDialog = (
                        rect.top <= e.clientY &&
                        e.clientY <= rect.top + rect.height &&
                        rect.left <= e.clientX &&
                        e.clientX <= rect.left + rect.width
                    );
                    if (!isInDialog) closeImageModal();
                });
            }
        })();
    </script>
    <x-ui.confirm-dialog />

    <!-- Global Floating Tooltip saat Sidebar Collapsed di Desktop -->
    <div x-show="activeTooltip && sidebarCollapsed"
         x-cloak
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 translate-x-1"
         x-transition:enter-end="opacity-100 translate-x-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-x-0"
         x-transition:leave-end="opacity-0 translate-x-1"
         :style="`top: ${tooltipTop}px; left: 5rem;`"
         class="hidden lg:flex fixed -translate-y-1/2 ml-3 z-[999] pointer-events-none items-center">
        <div class="px-3 py-1.5 rounded-xl bg-slate-900 dark:bg-slate-800 text-white text-xs font-semibold whitespace-nowrap shadow-xl border border-slate-700/70 flex flex-col gap-0.5 relative">
            <span x-text="activeTooltip" class="leading-tight"></span>
            <template x-if="tooltipSub">
                <span x-text="tooltipSub" class="text-[10px] font-semibold tracking-wide text-teal-400"></span>
            </template>
            <div class="absolute right-full top-1/2 -translate-y-1/2 border-[5px] border-transparent border-r-slate-900 dark:border-r-slate-800"></div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>