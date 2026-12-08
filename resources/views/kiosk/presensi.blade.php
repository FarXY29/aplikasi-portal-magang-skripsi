<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dynamic QR Presensi Kantor - {{ $instansi->nama_dinas }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="dns-prefetch" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:300,400,500,600,700,800|jetbrains-mono:500,700,800&display=swap" rel="stylesheet">

    @vite([
        'resources/css/app.css',
        'resources/css/kiosk.css',
        'resources/js/app.js',
        'resources/js/kiosk/presensi.js',
    ])
</head>
<body
    class="kiosk-body bg-slate-950 text-slate-100 min-h-screen flex flex-col justify-between selection:bg-teal-500 selection:text-white antialiased overflow-x-hidden"
    data-kiosk-root
    data-fetch-url="{{ $kiosk['fetch_url'] }}"
    data-remaining-seconds="{{ $kiosk['remaining_seconds'] }}"
    data-interval="{{ $kiosk['interval'] }}"
    data-server-time="{{ $kiosk['server_time'] }}"
    data-timezone="{{ $kiosk['timezone'] }}"
>
    @include('kiosk._header')

    <main class="flex-1 max-w-7xl w-full mx-auto px-6 py-8 flex flex-col lg:flex-row items-center justify-center gap-8 lg:gap-16">
        <div class="flex-1 w-full max-w-lg text-center lg:text-left space-y-6">
            @include('kiosk._clock-panel')
            @include('kiosk._instructions')
        </div>

        @include('kiosk._qr-card')
    </main>

    @include('kiosk._footer')
</body>
</html>
