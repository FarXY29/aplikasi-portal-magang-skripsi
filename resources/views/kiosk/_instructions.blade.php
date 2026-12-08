<div class="space-y-4">
    @foreach($kiosk['instructions'] as $step)
        <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-900/40 border border-slate-800/60 text-left">
            <div class="w-10 h-10 rounded-xl bg-teal-500/10 text-teal-400 flex items-center justify-center text-lg shrink-0 border border-teal-500/20" aria-hidden="true">
                <i class="fas {{ $step['icon'] }}"></i>
            </div>
            <div>
                <h2 class="text-sm font-bold text-slate-200">{{ $step['title'] }}</h2>
                <p class="text-xs text-slate-400 mt-0.5">
                    {{ $step['prefix'] }}@if($step['highlight'])<strong>{{ $step['highlight'] }}</strong>@endif{{ $step['suffix'] }}
                </p>
            </div>
        </div>
    @endforeach
</div>

<div class="grid grid-cols-2 gap-3">
    <div class="p-3.5 rounded-2xl bg-slate-900/60 border border-slate-800 text-center">
        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Absen Masuk Buka</span>
        <span class="text-sm font-extrabold text-teal-400 font-mono mt-0.5 block">
            {{ $kiosk['jam_masuk'] }} {{ $kiosk['timezone_label'] }}
        </span>
    </div>
    <div class="p-3.5 rounded-2xl bg-slate-900/60 border border-slate-800 text-center">
        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Absen Pulang Buka</span>
        <span class="text-sm font-extrabold text-amber-400 font-mono mt-0.5 block">
            {{ $kiosk['jam_pulang'] }} {{ $kiosk['timezone_label'] }}
        </span>
    </div>
</div>
