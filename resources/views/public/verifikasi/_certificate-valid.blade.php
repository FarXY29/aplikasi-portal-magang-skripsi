<!-- STATE 3: SERTIFIKAT SAH & VALID (LULUS MAGANG) -->
<div class="bg-gradient-to-b from-emerald-500/20 via-teal-500/10 to-transparent dark:from-emerald-950/40 p-8 text-center border-b border-emerald-100 dark:border-emerald-900/40 relative">
    <!-- Certificate Seal Stamp -->
    <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center mx-auto mb-4 shadow-xl shadow-emerald-500/30 border-2 border-emerald-300/40">
        <i class="fas fa-award text-3xl"></i>
    </div>

    <span class="inline-flex items-center gap-1.5 px-4 py-1 rounded-full bg-emerald-700 text-white text-[10px] font-black uppercase tracking-widest mb-2 shadow-xs">
        <i class="fas fa-shield-check text-xs"></i> Dokumen Resmi &amp; Terverifikasi
    </span>

    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white font-display">
        Sertifikat Sah &amp; Valid
    </h1>
    <p class="text-xs sm:text-sm text-emerald-800 dark:text-emerald-300 mt-1 font-bold">
        Program Magang Resmi Pemerintah Kota Banjarmasin
    </p>
</div>

<div class="p-6 sm:p-8 space-y-6">
    <!-- Identitas Peserta Block -->
    <div class="text-center pb-6 border-b border-slate-100 dark:border-gray-700/80 space-y-1.5">
        <span class="text-[10px] font-extrabold text-teal-600 dark:text-teal-400 uppercase tracking-widest block">Diberikan Kepada:</span>
        <h2 class="text-xl sm:text-2xl font-black text-slate-800 dark:text-gray-100 font-display">
            {{ $v['participant_name'] }}
        </h2>
        <p class="text-xs sm:text-sm font-semibold text-slate-600 dark:text-gray-300">
            {{ $v['asal_instansi'] }}
        </p>
        @if($v['masked_nik'])
            <span class="inline-block font-mono text-[11px] bg-slate-100 dark:bg-gray-900 text-slate-600 dark:text-slate-300 px-3 py-1 rounded-lg mt-1 font-bold">
                NIK / NIM: {{ $v['masked_nik'] }}
            </span>
        @endif
    </div>

    <!-- Details Grid 2x2 -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-gray-900/60 border border-slate-200/70 dark:border-gray-700/70 space-y-1">
            <span class="text-[10px] font-extrabold text-slate-600 dark:text-slate-300 uppercase tracking-wider block">Nomor Registrasi</span>
            <span class="font-mono font-black text-slate-800 dark:text-gray-200 text-xs sm:text-sm break-all">
                {{ $v['nomor_registrasi'] }}
            </span>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-gray-900/60 border border-slate-200/70 dark:border-gray-700/70 space-y-1">
            <span class="text-[10px] font-extrabold text-slate-600 dark:text-slate-300 uppercase tracking-wider block">Predikat &amp; Nilai Akhir</span>
            <div class="flex items-center gap-2">
                @if($v['has_score'])
                    <span class="font-bold text-slate-800 dark:text-gray-100 text-xs sm:text-sm">{{ $v['predikat'] }}</span>
                    <span class="font-mono text-xs px-2 py-0.5 rounded-md bg-emerald-100 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 font-extrabold">
                        {{ $v['avg_nilai_formatted'] }}
                    </span>
                @else
                    <span class="font-bold text-slate-600 dark:text-gray-300 text-xs sm:text-sm">Belum Dinilai</span>
                @endif
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-gray-900/60 border border-slate-200/70 dark:border-gray-700/70 space-y-1">
            <span class="text-[10px] font-extrabold text-slate-600 dark:text-slate-300 uppercase tracking-wider block">Instansi Penempatan</span>
            <span class="font-bold text-slate-800 dark:text-gray-200 block">{{ $v['instansi_nama'] }}</span>
            <span class="text-[11px] text-slate-600 dark:text-gray-300 block">Posisi: {{ $v['judul_posisi'] }}</span>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-gray-900/60 border border-slate-200/70 dark:border-gray-700/70 space-y-1">
            <span class="text-[10px] font-extrabold text-slate-600 dark:text-slate-300 uppercase tracking-wider block">Periode Magang</span>
            <span class="font-bold text-slate-800 dark:text-gray-200 block">{{ $v['periode_short'] }}</span>
        </div>
    </div>

    <!-- Digital Legal Signature & QR Verification Info -->
    @if($v['has_certificate'])
        <div class="p-4 sm:p-5 rounded-2xl bg-teal-50/60 dark:bg-teal-950/30 border border-teal-200/70 dark:border-teal-800/50 flex flex-col sm:flex-row items-start sm:items-center gap-4 text-xs">
            @if($v['qr_code_url'])
                <div class="w-16 h-16 rounded-xl bg-white dark:bg-gray-900 p-1.5 border border-teal-200 dark:border-teal-800 shadow-2xs shrink-0 mx-auto sm:mx-0">
                    <img src="{{ $v['qr_code_url'] }}" alt="QR Validation" class="w-full h-full object-contain">
                </div>
            @endif
            <div class="space-y-1 flex-grow">
                <span class="text-[10px] font-extrabold text-teal-700 dark:text-teal-400 uppercase tracking-widest block">Penandatangan Resmi:</span>
                <p class="font-black text-slate-800 dark:text-gray-100 text-xs sm:text-sm">{{ $v['signer_name'] }}</p>
                <span class="text-[10px] text-slate-600 dark:text-gray-300 font-mono block">
                    Signature Hash: <span class="text-teal-700 dark:text-teal-300 select-all break-all">{{ $v['signature_hash_short'] }}...</span>
                </span>
            </div>
        </div>
    @endif

    <!-- Action Bar -->
    <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
        <button @click="copy()"
                type="button"
                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl border border-slate-200 dark:border-gray-700 font-bold text-xs transition"
                :class="copied ? 'bg-emerald-50 text-emerald-700 border-emerald-300 dark:bg-emerald-950/80 dark:text-emerald-300' : 'bg-slate-100 hover:bg-slate-200 dark:bg-gray-900 dark:hover:bg-gray-800 text-slate-700 dark:text-gray-300'">
            <i :class="copied ? 'fas fa-check text-emerald-600' : 'fas fa-link text-teal-600'"></i>
            <span x-text="copied ? 'Tautan Tersalin!' : 'Salin Tautan Bukti'">Salin Tautan Bukti</span>
        </button>

        <a href="{{ route('qr.scanner') }}" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-teal-700 hover:bg-teal-800 text-white font-extrabold text-xs uppercase tracking-wider shadow-md hover:shadow-lg transition">
            <i class="fas fa-qrcode text-xs"></i>
            <span>Pindai Sertifikat Lain</span>
        </a>
    </div>
</div>
