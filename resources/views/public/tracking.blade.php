<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="view-transition" content="same-origin">
    <meta name="theme-color" content="#0f766e">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="SiMagang Banjarmasin">
    <link rel="apple-touch-icon" href="{{ asset('images/Banjarmasin_Logo.svg.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>Lacak Status Permohonan Magang - SiMagang Kota Banjarmasin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:300,400,500,600,700,800|outfit:300,400,500,600,700,800,900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            -webkit-tap-highlight-color: transparent;
        }
        h1, h2, h3, h4 {
            font-family: 'Outfit', sans-serif;
        }
    </style>
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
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
    </script>
</head>
<body class="bg-slate-50 dark:bg-gray-900 text-slate-600 dark:text-slate-400 min-h-screen overflow-x-clip flex flex-col antialiased transition-colors duration-300">

    @include('public.welcome._navbar', ['solid' => true])

    <script type="application/json" id="tracking-page-config">@json($trackingConfig)</script>

    <div class="flex-1 flex flex-col" x-data="publicTrackingApp()" x-init="initApp()">
        {{-- Hero & Search Form --}}
        @include('public.tracking._search-hero')

        <!-- Result Section -->
        <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

            <!-- Loading Skeleton -->
            <div x-show="loading" x-cloak class="space-y-6">
                <div class="animate-pulse bg-white dark:bg-gray-800 rounded-3xl p-6 sm:p-8 border border-slate-200 dark:border-gray-700 space-y-6">
                    <div class="h-6 bg-slate-200 dark:bg-gray-700 rounded-full w-1/3"></div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="h-20 bg-slate-100 dark:bg-gray-700/50 rounded-2xl"></div>
                        <div class="h-20 bg-slate-100 dark:bg-gray-700/50 rounded-2xl"></div>
                    </div>
                    <div class="h-24 bg-slate-100 dark:bg-gray-700/50 rounded-2xl"></div>
                </div>
            </div>

            <!-- Result Container -->
            <div x-show="!loading && searched" x-cloak>
                <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 dark:border-gray-700 pb-4">
                    <div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                            <i class="fas fa-list-check text-teal-700 dark:text-teal-400"></i> Hasil Pelacakan Permohonan
                        </h2>
                        <p class="text-xs text-slate-600 dark:text-gray-300 mt-0.5">
                            Menampilkan hasil pencarian untuk kata kunci: <strong class="text-slate-800 dark:text-gray-200" x-text="'&quot;' + keyword + '&quot;'"></strong>
                        </p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-slate-100 dark:bg-gray-800 text-slate-700 dark:text-gray-300 border border-slate-200 dark:border-gray-700 self-start sm:self-auto"
                          x-text="'Ditemukan: ' + results.length + ' Lamaran'"></span>
                </div>

                <!-- List of Results -->
                <template x-for="app in results" :key="app.id">
                    @include('public.tracking._result-card')
                </template>

                <!-- Empty Results -->
                <div x-show="results.length === 0" class="bg-white dark:bg-gray-800 rounded-3xl p-8 sm:p-12 text-center border border-slate-200/80 dark:border-gray-700 shadow-2xs">
                    <div class="w-16 h-16 rounded-2xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center text-2xl mx-auto mb-4 border border-amber-200 dark:border-amber-800">
                        <i class="fas fa-search-minus"></i>
                    </div>
                    <h3 class="text-lg font-black text-slate-900 dark:text-white mb-2">Permohonan Tidak Ditemukan</h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-gray-300 max-w-md mx-auto mb-6">
                        Tidak ditemukan permohonan magang dengan kata kunci <strong class="text-slate-800 dark:text-gray-200" x-text="'&quot;' + keyword + '&quot;'"></strong>. Pastikan Nomor Registrasi atau Token Verifikasi pendaftaran Anda sudah benar.
                    </p>
                    <button type="button" @click="resetSearch()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-100 hover:bg-slate-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-slate-800 dark:text-white rounded-xl text-xs font-bold transition">
                        <i class="fas fa-arrow-left"></i> Coba Kata Kunci Lain
                    </button>
                </div>
            </div>

            {{-- Initial Information State --}}
            @include('public.tracking._info-cards', ['infoCards' => $infoCards])
        </main>
    </div>

    @include('public.welcome._footer')
</body>
</html>
