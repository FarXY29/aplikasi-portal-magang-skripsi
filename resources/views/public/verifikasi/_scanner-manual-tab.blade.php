<!-- Tab 2: Manual Certificate Number Search -->
<div x-show="activeTab === 'manual'" x-cloak class="p-6 sm:p-10 max-w-md mx-auto space-y-6">
    <div class="text-center space-y-2">
        <div class="w-12 h-12 rounded-2xl bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 border border-teal-200 dark:border-teal-800/60 flex items-center justify-center mx-auto shadow-2xs">
            <i class="fas fa-file-signature text-lg"></i>
        </div>
        <h3 class="text-base sm:text-lg font-black text-slate-800 dark:text-gray-100">
            Cari Nomor Sertifikat / ID Card
        </h3>
        <p class="text-xs text-slate-600 dark:text-gray-300 leading-relaxed font-medium">
            Masukkan Nomor Sertifikat resmi atau Token Verifikasi ID Card untuk melihat data keabsahan.
        </p>
    </div>

    @if(session('error') || $errors->has('nomor_sertifikat'))
        <x-ui.alert type="error" :dismissible="true">
            {{ session('error') ?? $errors->first('nomor_sertifikat') }}
        </x-ui.alert>
    @endif

    <form action="{{ route('certificate.search') }}" method="POST" class="space-y-4" x-data="{ manualInput: @js((string) old('nomor_sertifikat', '')) }">
        @csrf
        <div>
            <label for="nomor_sertifikat" class="block text-xs font-extrabold text-slate-600 dark:text-gray-300 uppercase tracking-wider mb-2">
                Nomor Sertifikat / Token ID Card
            </label>
            <div class="relative">
                <input type="text" id="nomor_sertifikat" name="nomor_sertifikat" x-model="manualInput"
                       placeholder="Contoh: SERT/DISKOMINFO/2026/001 atau token..."
                       required
                       class="w-full px-4 py-3.5 pr-10 border border-slate-200 dark:border-gray-700 rounded-2xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm font-bold bg-slate-50 dark:bg-gray-900 text-slate-800 dark:text-gray-100 placeholder-slate-400 dark:placeholder-gray-500 shadow-2xs transition">
                <button type="button" x-show="manualInput.length > 0" @click="manualInput = ''" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">
                    <i class="fas fa-times-circle text-sm"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="w-full bg-teal-700 hover:bg-teal-800 active:scale-98 text-white font-extrabold py-3.5 px-6 rounded-2xl shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 text-xs uppercase tracking-wider">
            <i class="fas fa-search text-xs"></i>
            <span>Verifikasi Sekarang</span>
        </button>
    </form>

    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-gray-900 border border-slate-200/70 dark:border-gray-800 text-xs text-slate-600 dark:text-gray-300 space-y-1.5">
        <span class="font-bold text-slate-700 dark:text-slate-300 block mb-1">
            <i class="fas fa-circle-info text-teal-600 dark:text-teal-400 mr-1"></i> Informasi Tambahan:
        </span>
        <p class="text-[11px] leading-relaxed">Nomor sertifikat tercantum di bagian atas sertifikat fisik, atau di bawah QR code sertifikat elektronik.</p>
    </div>
</div>
