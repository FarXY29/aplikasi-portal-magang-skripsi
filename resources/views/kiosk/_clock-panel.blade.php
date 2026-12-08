<div class="bg-slate-900/60 rounded-3xl p-6 border border-slate-800/80 shadow-2xl relative overflow-hidden backdrop-blur-sm">
    <div class="absolute top-0 right-0 w-32 h-32 bg-teal-500/5 rounded-full blur-3xl -z-0" aria-hidden="true"></div>
    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1" id="live-date">
        {{ $kiosk['initial_date'] }}
    </p>
    <div class="text-5xl sm:text-6xl md:text-7xl font-black font-mono tracking-tight text-white flex items-center justify-center lg:justify-start gap-1" aria-label="Jam digital saat ini">
        <span id="live-hours">00</span>
        <span class="text-teal-400 animate-pulse" aria-hidden="true">:</span>
        <span id="live-minutes">00</span>
        <span class="text-teal-400 animate-pulse" aria-hidden="true">:</span>
        <span id="live-seconds" class="text-teal-400 text-4xl sm:text-5xl">00</span>
        <span class="text-xs font-bold text-slate-400 ml-2 self-end mb-2">{{ $kiosk['timezone_label'] }}</span>
    </div>
</div>
