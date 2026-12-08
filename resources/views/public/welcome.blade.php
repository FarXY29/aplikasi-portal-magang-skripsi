<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes, viewport-fit=cover">
    <meta name="view-transition" content="same-origin">
    <meta name="theme-color" content="#0f766e">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Portal Magang">
    <link rel="apple-touch-icon" href="{{ asset('images/Banjarmasin_Logo.svg.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>SiMagang - Pemerintah Kota Banjarmasin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Font Awesome self-hosted via Vite (app.css); font via fonts.bunny.net -->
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
        // Progressive enhancement flag: enables reveal/entrance animations only with JS.
        document.documentElement.classList.add('js');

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
<body class="bg-slate-50 dark:bg-gray-900 text-slate-600 dark:text-slate-400 flex flex-col min-h-screen overflow-x-clip antialiased transition-colors duration-300">
    <!-- Sentinel for Zero-Jank Scroll Position Observation -->
    <div id="scroll-top-sentinel" class="w-full h-px pointer-events-none opacity-0 -mb-px" aria-hidden="true"></div>

    @if (session('success'))
        <div class="fixed top-24 left-1/2 transform -translate-x-1/2 z-[100] w-full max-w-xl px-4">
            <x-ui.alert type="success" :dismissible="true">
                {{ session('success') }}
            </x-ui.alert>
        </div>
    @endif

    @include('public.welcome._navbar')
    @include('public.welcome._hero')
    @include('public.welcome._stats')
    @include('public.welcome._lowongan-grid')
    @include('public.welcome._alur-magang')
    @include('public.welcome._faq')
    @include('public.welcome._footer')
    @include('public.welcome._floating-controls')
</body>
</html>
