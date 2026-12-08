<footer class="w-full bg-slate-900/60 border-t border-slate-800/80 px-6 py-3 text-center">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400 font-medium">
        <span>&copy; {{ date('Y') }} Portal Magang &amp; Praktik Kerja — Validasi Token Kehadiran Fisik</span>
        <span class="flex items-center gap-2">
            <i class="fas fa-location-dot text-rose-400" aria-hidden="true"></i> Radius Geofence: <strong>{{ $kiosk['radius_absen'] }} meter</strong>
        </span>
    </div>
</footer>
