@php
    $isOnWelcomePage = request()->routeIs('home', 'lowongan.index');
    $footerNavLinks = [
        ['href' => $isOnWelcomePage ? '#lowongan' : url('/#lowongan'), 'label' => 'Cari Lowongan Magang', 'same_page_anchor' => $isOnWelcomePage],
        ['href' => $isOnWelcomePage ? '#langkah' : url('/#langkah'), 'label' => 'Alur Pendaftaran', 'same_page_anchor' => $isOnWelcomePage],
        ['href' => route('tracking.index'), 'label' => 'Lacak Status Permohonan', 'same_page_anchor' => false],
        ['href' => route('qr.scanner'), 'label' => 'Scan QR & Verifikasi', 'same_page_anchor' => false],
        ['href' => $isOnWelcomePage ? '#faq' : url('/#faq'), 'label' => 'FAQ & Bantuan', 'same_page_anchor' => $isOnWelcomePage],
    ];
@endphp
<!-- Footer Section -->
<footer class="bg-slate-900 text-slate-300 dark:bg-slate-950 dark:text-slate-300 pt-16 pb-8 mt-auto border-t border-slate-800 dark:border-slate-900 pb-safe w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <!-- Footer Grid -->
        <div class="reveal grid grid-cols-1 md:grid-cols-12 gap-8 sm:gap-10 pb-12 border-b border-slate-800 dark:border-slate-900 text-left w-full" style="--reveal-delay: 0ms" x-intersect.once="$el.classList.add('revealed')">
            <!-- Kolom 1 (Branding & Logo) -->
            <div class="md:col-span-5 flex flex-col items-start gap-4">
                <div class="flex items-center gap-3">
                    <div class="bg-white dark:bg-gray-800/10 rounded-2xl p-2.5 border border-white/10 flex items-center justify-center">
                        <x-ui.application-logo class="w-10 h-10 fill-current text-teal-400" />
                    </div>
                    <div>
                        <p class="font-display font-extrabold text-lg leading-tight tracking-tight">SiMagang Kota Banjarmasin</p>
                        <span class="text-[10px] text-teal-400 font-extrabold uppercase tracking-widest mt-1 block">Pemerintah Kota Banjarmasin</span>
                    </div>
                </div>
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed mt-2 max-w-sm">
                    Portal pendaftaran dan manajemen program magang/praktik kerja industri secara online, terpadu, dan transparan di lingkup Pemerintah Kota Banjarmasin.
                </p>
            </div>

            <!-- Kolom 2 (Navigasi Cepat) -->
            <div class="md:col-span-3 flex flex-col items-start gap-4">
                <h2 class="text-xs font-black uppercase tracking-widest text-teal-400">Navigasi</h2>
                <ul class="space-y-2.5 text-xs sm:text-sm text-slate-300 font-medium">
                    @foreach($footerNavLinks as $link)
                        <li><a href="{{ $link['href'] }}" @if($link['same_page_anchor']) data-turbo="false" @endif class="hover:text-white transition duration-300">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <!-- Kolom 3 (Hubungi Kami) -->
            <div class="md:col-span-4 flex flex-col items-start gap-4">
                <h2 class="text-xs font-black uppercase tracking-widest text-teal-400">Hubungi Kami</h2>
                <ul class="space-y-3 text-xs sm:text-sm text-slate-300">
                    <li class="flex items-start gap-3 leading-relaxed">
                        <i class="fas fa-map-marker-alt text-teal-500 mt-1 shrink-0"></i>
                        <span>Dinas Komunikasi, Informatika dan Statistik<br>Kota Banjarmasin, Kalimantan Selatan</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-globe text-teal-500 shrink-0"></i>
                        <a href="https://diskominfotik.banjarmasinkota.go.id" target="_blank" rel="noopener noreferrer" class="hover:text-white transition duration-300">diskominfotik.banjarmasinkota.go.id</a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Footer Bottom Bar -->
        <div class="pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-center md:text-left text-[11px] sm:text-xs text-slate-300 w-full">
            <p>&copy; {{ date('Y') }} Dinas Komunikasi, Informatika dan Statistik Kota Banjarmasin. Hak Cipta Dilindungi.</p>

            <!-- Official Portal Link -->
            <div class="flex gap-3">
                <a href="https://diskominfotik.banjarmasinkota.go.id" target="_blank" rel="noopener noreferrer" aria-label="Website Resmi Diskominfotik Banjarmasin" class="w-11 h-11 rounded-xl bg-slate-800 hover:bg-teal-700 hover:text-white active:scale-95 transition-all duration-300 flex items-center justify-center text-slate-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-400">
                    <i class="fas fa-globe text-sm"></i>
                </a>
            </div>
        </div>
    </div>
</footer>
