<!-- STATE 4: KARTU SAH & PESERTA AKTIF MAGANG -->
<div class="bg-gradient-to-b from-teal-500/20 via-emerald-500/10 to-transparent dark:from-teal-950/40 p-8 text-center border-b border-teal-100 dark:border-teal-900/40 relative">
    <!-- Official ID Card Badge Stamp -->
    <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-teal-500 to-emerald-600 text-white flex items-center justify-center mx-auto mb-4 shadow-xl shadow-teal-500/30 border-2 border-teal-300/40">
        <i class="fas fa-id-card-clip text-3xl"></i>
    </div>

    <span class="inline-flex items-center gap-1.5 px-4 py-1 rounded-full bg-teal-700 text-white text-[10px] font-black uppercase tracking-widest mb-2 shadow-xs">
        <i class="fas fa-shield-check text-xs"></i> Kartu Identitas Resmi &amp; Aktif
    </span>

    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white font-display">
        Peserta Magang Aktif
    </h1>
    <p class="text-xs sm:text-sm text-teal-800 dark:text-teal-300 mt-1 font-bold">
        Pemerintah Kota Banjarmasin
    </p>
</div>

<div class="p-6 sm:p-8 space-y-6">
    <!-- Participant Photo & Identity Block -->
    <div class="flex flex-col sm:flex-row items-center gap-5 p-5 rounded-2xl bg-gradient-to-r from-teal-50/50 via-slate-50 to-white dark:from-gray-900 dark:via-gray-900/80 dark:to-gray-800 border border-teal-100 dark:border-gray-700/80 shadow-2xs">
        <!-- Photo Frame -->
        <div class="w-24 h-24 rounded-2xl bg-white dark:bg-gray-800 shadow-md border-2 border-teal-500/30 overflow-hidden shrink-0 flex items-center justify-center relative">
            @if($v['photo_url'])
                <img src="{{ $v['photo_url'] }}" class="w-full h-full object-cover" alt="{{ $v['participant_name'] }}">
            @else
                <div class="w-full h-full bg-gradient-to-br from-teal-50 to-slate-100 dark:from-gray-800 dark:to-gray-900 flex flex-col items-center justify-center text-slate-400">
                    <i class="fas fa-user text-3xl text-teal-600/60 dark:text-teal-400/60 mb-1"></i>
                    <span class="text-[9px] font-extrabold uppercase tracking-wider text-slate-400">Peserta</span>
                </div>
            @endif
            <div class="absolute bottom-0 inset-x-0 bg-teal-600/90 text-white text-[8px] font-black uppercase text-center py-0.5 tracking-wider">
                Aktif
            </div>
        </div>

        <!-- Info -->
        <div class="text-center sm:text-left space-y-1.5">
            <span class="inline-flex items-center gap-1 text-[10px] font-extrabold text-teal-600 dark:text-teal-400 uppercase tracking-widest">
                <i class="fas fa-circle-check text-xs"></i> Terdaftar Resmi
            </span>
            <h2 class="text-xl sm:text-2xl font-black text-slate-800 dark:text-gray-100 font-display">
                {{ $v['participant_name'] }}
            </h2>
            <p class="text-xs sm:text-sm font-semibold text-slate-600 dark:text-gray-300">
                {{ $v['asal_instansi'] }}
            </p>
            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 pt-1">
                @if($v['masked_nik'])
                    <span class="inline-block font-mono text-[11px] bg-white dark:bg-gray-800 text-slate-700 dark:text-slate-300 px-2.5 py-0.5 rounded-lg border border-slate-200 dark:border-gray-700 font-bold">
                        NIK/NIM: {{ $v['masked_nik'] }}
                    </span>
                @endif
                @if($v['major_label'])
                    <span class="inline-block text-[11px] bg-teal-100/60 dark:bg-teal-950/80 text-teal-800 dark:text-teal-300 px-2.5 py-0.5 rounded-lg font-bold">
                        {{ $v['major_label'] }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- Placement & Mentoring Details Grid (2x2) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-gray-900/60 border border-slate-200/70 dark:border-gray-700/70 space-y-1">
            <span class="text-[10px] font-extrabold text-slate-600 dark:text-slate-300 uppercase tracking-wider block">Instansi Penempatan</span>
            <span class="font-bold text-slate-800 dark:text-gray-200 block text-xs sm:text-sm">{{ $v['instansi_nama'] }}</span>
            @if(!empty($v['instansi_alamat']))
                <span class="text-[11px] text-slate-600 dark:text-gray-300 block leading-tight">{{ $v['instansi_alamat'] }}</span>
            @endif
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-gray-900/60 border border-slate-200/70 dark:border-gray-700/70 space-y-1">
            <span class="text-[10px] font-extrabold text-slate-600 dark:text-slate-300 uppercase tracking-wider block">Posisi / Divisi</span>
            <span class="font-bold text-slate-800 dark:text-gray-100 text-xs sm:text-sm block">{{ $v['judul_posisi'] }}</span>
            <span class="text-[11px] text-teal-600 dark:text-teal-400 font-semibold block">Kode: {{ $v['kode_unit_kerja'] }}</span>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-gray-900/60 border border-slate-200/70 dark:border-gray-700/70 space-y-1">
            <span class="text-[10px] font-extrabold text-slate-600 dark:text-slate-300 uppercase tracking-wider block">Periode Pelaksanaan</span>
            <span class="font-bold text-slate-800 dark:text-gray-200 block">{{ $v['tanggal_mulai_long'] }}</span>
            <span class="text-[11px] text-slate-600 dark:text-gray-300 block">s/d {{ $v['tanggal_selesai_long'] }}</span>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-gray-900/60 border border-slate-200/70 dark:border-gray-700/70 space-y-1">
            <span class="text-[10px] font-extrabold text-slate-600 dark:text-slate-300 uppercase tracking-wider block">Pembimbing Lapangan</span>
            <span class="font-bold text-slate-800 dark:text-gray-200 block">{{ $v['pembimbing_nama'] }}</span>
            @if(!empty($v['pembimbing_nip']))
                <span class="text-[10px] font-mono text-slate-600 dark:text-gray-300 block">NIP: {{ $v['pembimbing_nip'] }}</span>
            @endif
        </div>
    </div>

    <!-- Security & Integrity Notice -->
    <div class="p-4 rounded-2xl bg-teal-50/60 dark:bg-teal-950/30 border border-teal-200/70 dark:border-teal-800/50 flex items-start gap-3 text-xs">
        <i class="fas fa-shield-halved text-teal-600 dark:text-teal-400 text-base shrink-0 mt-0.5"></i>
        <div class="space-y-0.5">
            <span class="font-bold text-slate-800 dark:text-gray-200 block">Autentikasi Kartu Tanda Pengenal Resmi</span>
            <p class="text-[11px] text-slate-600 dark:text-gray-400 leading-relaxed">
                Kartu identitas ini sah digunakan sebagai tanda pengenal resmi selama bertugas di kantor/unit kerja Pemerintah Kota Banjarmasin.
            </p>
        </div>
    </div>

    <!-- Action Bar -->
    <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
        <button @click="copy()"
                type="button"
                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl border border-slate-200 dark:border-gray-700 font-bold text-xs transition"
                :class="copied ? 'bg-emerald-50 text-emerald-700 border-emerald-300 dark:bg-emerald-950/80 dark:text-emerald-300' : 'bg-slate-100 hover:bg-slate-200 dark:bg-gray-900 dark:hover:bg-gray-800 text-slate-700 dark:text-gray-300'">
            <i :class="copied ? 'fas fa-check text-emerald-600' : 'fas fa-link text-teal-600'"></i>
            <span x-text="copied ? 'Tautan Tersalin!' : 'Salin Tautan ID Card'">Salin Tautan ID Card</span>
        </button>

        <a href="{{ route('qr.scanner') }}" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-teal-700 hover:bg-teal-800 text-white font-extrabold text-xs uppercase tracking-wider shadow-md hover:shadow-lg transition">
            <i class="fas fa-qrcode text-xs"></i>
            <span>Pindai Kartu Lain</span>
        </a>
    </div>
</div>
