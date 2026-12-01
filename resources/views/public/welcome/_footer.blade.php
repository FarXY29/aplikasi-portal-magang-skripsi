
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
                             <h4 class="font-extrabold text-lg leading-tight tracking-tight">SiMagang Kota Banjarmasin</h4>
                             <span class="text-[10px] text-teal-400 font-extrabold uppercase tracking-widest mt-1 block">Pemerintah Kota Banjarmasin</span>
                         </div>
                     </div>
                     <p class="text-xs sm:text-sm text-slate-300 leading-relaxed mt-2 max-w-sm">
                         Portal pendaftaran dan manajemen program magang/praktik kerja industri secara online, terpadu, dan transparan di lingkup Pemerintah Kota Banjarmasin.
                     </p>
                 </div>

                 <!-- Kolom 2 (Navigasi Cepat) -->
                 <div class="md:col-span-3 flex flex-col items-start gap-4">
                     <h5 class="text-xs font-black uppercase tracking-widest text-teal-400">Navigasi</h5>
                     <ul class="space-y-2.5 text-xs sm:text-sm text-slate-300 font-medium">
                          <li><a href="{{ url('/#lowongan') }}" class="hover:text-white transition duration-300">Cari Lowongan Magang</a></li>
                          <li><a href="{{ url('/#langkah') }}" class="hover:text-white transition duration-300">Alur Pendaftaran</a></li>
                          <li><a href="{{ route('tracking.index') }}" class="hover:text-white transition duration-300">Lacak Status Permohonan</a></li>
                          <li><a href="{{ route('qr.scanner') }}" class="hover:text-white transition duration-300">Scan QR & Verifikasi</a></li>
                          <li><a href="{{ url('/#faq') }}" class="hover:text-white transition duration-300">FAQ & Bantuan</a></li>
                      </ul>
                 </div>

                 <!-- Kolom 3 (Hubungi Kami) -->
                 <div class="md:col-span-4 flex flex-col items-start gap-4">
                     <h5 class="text-xs font-black uppercase tracking-widest text-teal-400">Hubungi Kami</h5>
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
                     <a href="https://diskominfotik.banjarmasinkota.go.id" target="_blank" rel="noopener noreferrer" aria-label="Website Resmi Diskominfotik Banjarmasin" class="w-11 h-11 rounded-xl bg-slate-800 hover:bg-teal-700 hover:text-white active:scale-95 transition-all duration-300 flex items-center justify-center text-slate-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-400"><i class="fas fa-globe text-sm"></i></a>
                 </div>
             </div>
         </div>
     </footer>
     
     <!-- Turbo Drive menangani prefetch & navigasi; instant.page dihapus untuk menghindari konflik. -->
     <script data-turbo-eval="false">
        (function() {
            if (window.__simagangPublicFooterBound) return;
            window.__simagangPublicFooterBound = true;

            const FILTER_KEYS = ['search', 'instansi_id', 'major_category_id', 'jurusan', 'sort', 'filter_jurusan', 'posisi'];

            function scrollToResults() {
                const params = new URLSearchParams(window.location.search);
                if (FILTER_KEYS.some((key) => params.has(key))) {
                    const element = document.getElementById('lowongan');
                    if (element) {
                        setTimeout(() => {
                            element.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }, 50);
                    }
                }
            }
            document.addEventListener('DOMContentLoaded', scrollToResults);
            document.addEventListener('turbo:load', scrollToResults);

            // Intercept GET form submissions to prevent full-page white flash and use Turbo
            document.addEventListener('submit', function(e) {
                if (e.defaultPrevented) return;

                const form = e.target;
                if (form && form.getAttribute('method')?.toLowerCase() === 'get' && (form.id === 'search-form' || form.id === 'filter-form')) {
                    e.preventDefault();

                    const url = new URL(form.action || window.location.href);
                    const formData = new FormData(form);
                    const params = new URLSearchParams();

                    for (const [key, value] of formData.entries()) {
                        if (value !== '') {
                            params.append(key, value);
                        }
                    }

                    // Merge parameters so search & filter parameters are preserved together
                    const currentParams = new URLSearchParams(window.location.search);
                    const preserveKeys = form.id === 'filter-form'
                        ? ['search', 'filter_jurusan', 'posisi']
                        : ['instansi_id', 'major_category_id', 'jurusan', 'sort', 'filter_jurusan', 'posisi'];

                    for (const key of preserveKeys) {
                        if (!params.has(key) && currentParams.has(key)) {
                            params.set(key, currentParams.get(key));
                        }
                    }

                    url.search = params.toString();
                    url.hash = 'lowongan';

                    if (window.Turbo) {
                        window.Turbo.visit(url.toString(), { action: 'advance' });
                    } else {
                        window.location.href = url.toString();
                    }
                }
            });
        })();
    </script>