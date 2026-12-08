<x-guest-layout :public-navigation="true">
    <div class="py-8 sm:py-12 px-4 sm:px-6 lg:px-8 w-full max-w-2xl mx-auto" x-data="copyLink()">
        @include('public.verifikasi._breadcrumb', ['currentLabel' => 'Verifikasi ID Card'])

        <!-- Master ID Card Verification Card -->
        <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-2xl border border-slate-200/80 dark:border-gray-700 overflow-hidden relative">
            @switch($verification['state'])
                @case('invalid')
                    @include('public.verifikasi._not-found-state', [
                        'icon' => 'fa-id-badge',
                        'title' => 'ID Card Tidak Ditemukan',
                        'subtitle' => 'Token verifikasi ID Card tidak terdaftar pada pangkalan data resmi Pemerintah Kota Banjarmasin.',
                        'tokenLabel' => 'Token yang Dipindai:',
                        'searchedToken' => $verification['searched_token'],
                        'helperText' => 'Pastikan Anda memindai QR Code resmi yang tercantum pada ID Card fisik atau elektronik peserta magang Pemerintah Kota Banjarmasin.',
                    ])
                    @break

                @case('revoked')
                    @include('public.verifikasi._id-card-revoked', ['v' => $verification])
                    @break

                @case('finished')
                    @include('public.verifikasi._id-card-finished', ['v' => $verification])
                    @break

                @default
                    @include('public.verifikasi._id-card-active', ['v' => $verification])
            @endswitch

            <!-- Footer Card Note -->
            <div class="px-6 sm:px-8 py-4 bg-slate-50 dark:bg-gray-900/60 border-t border-slate-100 dark:border-gray-700/80 text-center text-slate-600 dark:text-slate-300 text-[11px] font-medium flex items-center justify-center gap-2">
                <i class="fas fa-lock text-teal-600 dark:text-teal-400 text-xs"></i>
                <span>Verifikasi Identitas Resmi Pemerintah Kota Banjarmasin</span>
            </div>
        </div>
    </div>
</x-guest-layout>
