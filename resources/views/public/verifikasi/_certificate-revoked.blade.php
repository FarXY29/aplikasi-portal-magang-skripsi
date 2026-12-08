<!-- STATE 2: SERTIFIKAT DICABUT / DIBATALKAN -->
<div class="bg-gradient-to-b from-rose-600/20 via-rose-500/10 to-transparent dark:from-rose-950/40 p-8 text-center border-b border-rose-200 dark:border-rose-900/50">
    <div class="w-20 h-20 rounded-3xl bg-rose-600 text-white flex items-center justify-center mx-auto mb-4 shadow-lg shadow-rose-600/30">
        <i class="fas fa-ban text-3xl"></i>
    </div>
    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-rose-600 text-white text-[10px] font-black uppercase tracking-widest mb-2 shadow-xs">
        Tidak Berlaku
    </span>
    <h1 class="text-2xl sm:text-3xl font-black text-rose-700 dark:text-rose-400 font-display">
        Sertifikat Dibatalkan
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-gray-300 mt-2 max-w-sm mx-auto leading-relaxed font-semibold">
        Status keabsahan sertifikat ini telah <strong>DICABUT / DIBATALKAN</strong> secara resmi oleh Pemerintah Kota Banjarmasin.
    </p>
</div>

<div class="p-6 sm:p-8 space-y-6">
    <!-- Reason Box -->
    <div class="p-5 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/80 space-y-2">
        <span class="text-xs font-black text-rose-800 dark:text-rose-300 uppercase tracking-wider flex items-center gap-1.5">
            <i class="fas fa-triangle-exclamation"></i> Alasan Pembatalan Resmi:
        </span>
        <p class="text-sm font-semibold text-rose-900 dark:text-rose-200 leading-relaxed">
            {{ $v['revoked_reason'] }}
        </p>
        @if($v['revoked_at_label'])
            <span class="block text-[11px] font-mono text-rose-600 dark:text-rose-400 pt-2 border-t border-rose-200/60 dark:border-rose-900/60">
                Waktu Pencabutan: {{ $v['revoked_at_label'] }}
            </span>
        @endif
    </div>

    <!-- Participant Card Preview -->
    <div class="p-5 rounded-2xl bg-slate-50 dark:bg-gray-900/80 border border-slate-200/80 dark:border-gray-700/80 space-y-3">
        <span class="text-[10px] font-extrabold text-slate-600 dark:text-slate-300 uppercase tracking-wider block">Identitas Tercantum:</span>
        <div>
            <h3 class="text-lg font-black text-slate-800 dark:text-gray-100">{{ $v['participant_name'] }}</h3>
            <p class="text-xs text-slate-600 dark:text-gray-300 font-medium">{{ $v['asal_instansi'] }}</p>
        </div>
        <div class="pt-3 border-t border-slate-200/60 dark:border-gray-800 flex justify-between items-center text-xs">
            <span class="text-slate-600 dark:text-gray-300">Nomor Sertifikat:</span>
            <span class="font-mono font-bold text-slate-700 dark:text-slate-300 line-through">{{ $v['nomor_sertifikat'] }}</span>
        </div>
    </div>

    <div class="p-4 rounded-2xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-900/50 text-center text-xs text-amber-800 dark:text-amber-300">
        <i class="fas fa-circle-exclamation mr-1"></i>
        Peringatan: Dokumen ini tidak dapat digunakan untuk keperluan akademik, kedinasan, maupun administrasi lainnya.
    </div>
</div>
