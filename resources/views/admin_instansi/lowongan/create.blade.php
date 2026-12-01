<x-app-layout>
    @push('head')
        <meta name="turbo-cache-control" content="no-cache">
    @endpush

    <x-slot name="header">
        <x-ui.page-header
            title="Buat Lowongan Baru"
            icon="fas fa-plus"
            :breadcrumbs="[
                ['label' => 'Lowongan Magang', 'url' => route('dinas.lowongan.index')],
                ['label' => 'Buat Baru'],
            ]" />
    </x-slot>

    <div class="py-12 bg-slate-50 dark:bg-gray-900 min-h-screen relative overflow-hidden font-sans">
        <!-- Background Ornaments -->
        <div class="absolute top-0 left-0 w-full h-96 bg-gradient-to-b from-teal-50 dark:from-teal-950/20 to-slate-50 dark:to-gray-900 z-0"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-emerald-200 dark:bg-emerald-900/30 rounded-full mix-blend-multiply dark:mix-blend-soft-light filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute top-24 -left-24 w-72 h-72 bg-teal-300 dark:bg-teal-900/30 rounded-full mix-blend-multiply dark:mix-blend-soft-light filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>

        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 relative z-10">
            
            <div class="mb-8">
                <a href="{{ route('dinas.lowongan.index') }}" class="inline-flex items-center text-sm font-bold text-slate-500 dark:text-gray-400 hover:text-teal-700 dark:hover:text-teal-400 transition-all group bg-white dark:bg-gray-800/60 backdrop-blur-md px-4 py-2 rounded-full border border-slate-200 dark:border-gray-700 shadow-sm hover:shadow-md">
                    <div class="w-7 h-7 rounded-full bg-white dark:bg-gray-800 border border-slate-200 dark:border-gray-700 flex items-center justify-center mr-3 group-hover:border-teal-400 dark:group-hover:border-teal-600 group-hover:bg-teal-50 dark:group-hover:bg-teal-950/30 transition-colors">
                        <i class="fas fa-arrow-left text-xs text-slate-400 dark:text-gray-500 group-hover:text-teal-600 dark:group-hover:text-teal-400"></i>
                    </div>
                    Kembali ke Daftar Lowongan
                </a>
            </div>

            <div class="bg-white dark:bg-gray-800/80 backdrop-blur-xl rounded-3xl shadow-xl border border-slate-100/60 dark:border-gray-700/60 overflow-hidden transform transition-all">
                
                <div class="relative overflow-hidden bg-gradient-to-r from-teal-600 to-emerald-500 p-8 text-white">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-white dark:bg-gray-800 rounded-full opacity-10 blur-2xl"></div>
                    <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-24 h-24 bg-teal-900 dark:bg-teal-950 rounded-full opacity-10 blur-xl"></div>
                    <div class="relative z-10 flex items-center gap-5">
                        <div class="w-16 h-16 rounded-2xl bg-white/20 dark:bg-gray-800/30 backdrop-blur-md flex items-center justify-center text-white text-2xl border border-white/30 shadow-inner">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-black tracking-tight">Detail Lowongan Magang</h3>
                            <p class="text-teal-50 text-sm mt-1 font-medium opacity-90">Lengkapi informasi posisi magang yang dibutuhkan oleh instansi Anda.</p>
                        </div>
                    </div>
                </div>

                <div class="p-8 md:p-10">
                    <form action="{{ route('dinas.lowongan.store') }}" method="POST" id="lowongan-form">
                        @csrf
                        
                        <div class="space-y-10">
                            <!-- Section 1: Informasi Utama -->
                            <div>
                                <div class="flex items-center gap-3 mb-6 pb-2 border-b border-slate-100 dark:border-gray-700">
                                    <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 font-bold text-sm">1</span>
                                    <h4 class="text-md font-bold text-slate-800 dark:text-gray-200 tracking-wide uppercase">Informasi Posisi Magang</h4>
                                </div>

                                <div class="space-y-6">
                                    <!-- Nama Posisi / Jabatan Magang -->
                                    <div class="relative group">
                                        <label for="judul_posisi" class="block text-sm font-bold text-slate-700 dark:text-gray-300 mb-2 flex items-center gap-1.5">
                                            <i class="fas fa-briefcase text-teal-500 dark:text-teal-400"></i> Nama Posisi / Jabatan Magang <span class="text-red-500" title="Wajib diisi">*</span>
                                        </label>
                                        <div class="relative transition-all duration-300 group-focus-within:drop-shadow-sm">
                                            <input type="text" name="judul_posisi" id="judul_posisi" value="{{ old('judul_posisi') }}" 
                                                class="w-full px-5 py-3.5 bg-slate-50 dark:bg-gray-900 border @error('judul_posisi') border-red-400 focus:border-red-500 focus:ring-red-500/10 @else border-slate-200 dark:border-gray-700 focus:border-teal-500 focus:ring-teal-500/10 @enderror rounded-2xl focus:bg-white dark:focus:bg-gray-800 focus:ring-4 transition-all font-bold text-slate-800 dark:text-gray-100 text-lg placeholder-slate-400 dark:placeholder-gray-500"
                                                placeholder="Contoh: Programmer Web, Staff Administrasi, Desainer Grafis" required
                                                oninvalid="this.setCustomValidity('Harap isi bidang ini.')"
                                                oninput="this.setCustomValidity('')">
                                            @error('judul_posisi')
                                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-red-500">
                                                    <i class="fas fa-exclamation-circle text-lg"></i>
                                                </div>
                                            @enderror
                                        </div>
                                        <p class="text-xs text-slate-400 dark:text-gray-500 mt-2 ml-1 font-medium"><i class="fas fa-info-circle mr-1"></i> Tuliskan nama spesifik untuk posisi magang yang ditawarkan.</p>
                                        @error('judul_posisi') 
                                            <span class="text-red-500 text-xs mt-2 ml-1 font-bold flex items-center gap-1"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</span> 
                                        @enderror
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <!-- Rumpun Keilmuan / Kategori Jurusan -->
                                        <div class="relative group">
                                            <label for="required_major_category_id" class="block text-sm font-bold text-slate-700 dark:text-gray-300 mb-2 flex items-center gap-1.5">
                                                <i class="fas fa-layer-group text-teal-500 dark:text-teal-400"></i> Rumpun Keilmuan yang Dibutuhkan
                                            </label>
                                            <div class="relative transition-all duration-300 group-focus-within:drop-shadow-sm">
                                                <select name="required_major_category_id" id="required_major_category_id" 
                                                    class="w-full px-5 py-3.5 bg-slate-50 dark:bg-gray-900 border @error('required_major_category_id') border-red-400 @else border-slate-200 dark:border-gray-700 focus:border-teal-500 focus:ring-teal-500/10 @enderror rounded-2xl focus:bg-white dark:focus:bg-gray-800 focus:ring-4 transition-all font-bold text-slate-800 dark:text-gray-100 text-sm">
                                                    <option value="">-- Terbuka Untuk Semua Rumpun Keilmuan --</option>
                                                    @if(isset($categories))
                                                        @foreach($categories as $cat)
                                                            <option value="{{ $cat->id }}" {{ old('required_major_category_id') == $cat->id ? 'selected' : '' }}>
                                                                {{ $cat->name }} ({{ $cat->code }})
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <p class="text-xs text-slate-400 dark:text-gray-500 mt-2 ml-1 font-medium"><i class="fas fa-info-circle mr-1"></i> Standarisasi rumpun ilmu untuk seleksi dan rekomendasi pelamar.</p>
                                            @error('required_major_category_id') 
                                                <span class="text-red-500 text-xs mt-2 ml-1 font-bold flex items-center gap-1"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</span> 
                                            @enderror
                                        </div>

                                        <!-- Keterangan Jurusan / Syarat Tambahan -->
                                        <div class="relative group">
                                            <label for="required_major" class="block text-sm font-bold text-slate-700 dark:text-gray-300 mb-2 flex items-center gap-1.5">
                                                <i class="fas fa-graduation-cap text-teal-500 dark:text-teal-400"></i> Keterangan Jurusan Spesifik
                                            </label>
                                            <div class="relative transition-all duration-300 group-focus-within:drop-shadow-sm">
                                                <input type="text" name="required_major" id="required_major" value="{{ old('required_major') }}" 
                                                    class="w-full px-5 py-3.5 bg-slate-50 dark:bg-gray-900 border @error('required_major') border-red-400 focus:border-red-500 focus:ring-red-500/10 @else border-slate-200 dark:border-gray-700 focus:border-teal-500 focus:ring-teal-500/10 @enderror rounded-2xl focus:bg-white dark:focus:bg-gray-800 focus:ring-4 transition-all font-medium text-slate-800 dark:text-gray-100 placeholder-slate-400 dark:placeholder-gray-500"
                                                    placeholder="Contoh: Diutamakan Teknik Informatika, Sistem Informasi">
                                                @error('required_major')
                                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-red-500">
                                                        <i class="fas fa-exclamation-circle text-lg"></i>
                                                    </div>
                                                @enderror
                                            </div>
                                            <p class="text-xs text-slate-400 dark:text-gray-500 mt-2 ml-1 font-medium"><i class="fas fa-info-circle mr-1"></i> Opsional: Tuliskan spesifikasi peminatan jika ada.</p>
                                            @error('required_major') 
                                                <span class="text-red-500 text-xs mt-2 ml-1 font-bold flex items-center gap-1"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</span> 
                                            @enderror
                                        </div>

                                        <!-- Kuota Penerimaan -->
                                        <div class="relative group">
                                            <label for="kuota" class="block text-sm font-bold text-slate-700 dark:text-gray-300 mb-2 flex items-center gap-1.5">
                                                <i class="fas fa-users text-emerald-500 dark:text-emerald-400"></i> Kuota Penerimaan <span class="text-red-500" title="Wajib diisi">*</span>
                                            </label>
                                            <div class="relative transition-all duration-300 group-focus-within:drop-shadow-md">
                                                <input type="number" name="kuota" id="kuota" value="{{ old('kuota', 1) }}" min="1" 
                                                    class="w-full px-5 py-3.5 bg-slate-50 dark:bg-gray-900 border @error('kuota') border-red-400 focus:border-red-500 focus:ring-red-500/10 @else border-slate-200 dark:border-gray-700 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 @enderror rounded-2xl focus:bg-white dark:focus:bg-gray-800 transition-all font-medium text-slate-800 dark:text-gray-100" required
                                                    oninvalid="this.setCustomValidity('Harap isi bidang ini.')"
                                                    oninput="this.setCustomValidity('')">
                                                @error('kuota')
                                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-red-500">
                                                        <i class="fas fa-exclamation-circle text-lg"></i>
                                                    </div>
                                                @enderror
                                            </div>
                                            <p class="text-xs text-slate-400 dark:text-gray-500 mt-2 ml-1 font-medium"><i class="fas fa-info-circle mr-1"></i> Masukkan jumlah peserta magang yang dibutuhkan (minimal 1).</p>
                                            @error('kuota') 
                                                <span class="text-red-500 text-xs mt-2 ml-1 font-bold flex items-center gap-1"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</span> 
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section 2: Jadwal & Deskripsi -->
                            <div>
                                <div class="flex items-center gap-3 mb-6 pb-2 border-b border-slate-100 dark:border-gray-700">
                                    <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 font-bold text-sm">2</span>
                                    <h4 class="text-md font-bold text-slate-800 dark:text-gray-200 tracking-wide uppercase">Jadwal & Deskripsi Pekerjaan</h4>
                                </div>

                                <div class="space-y-6">
                                    <!-- Batas Akhir Pendaftaran -->
                                    <div class="relative group">
                                        <label for="batas_daftar" class="block text-sm font-bold text-slate-700 dark:text-gray-300 mb-2 flex items-center gap-1.5">
                                            <i class="far fa-calendar-alt text-indigo-500 dark:text-indigo-400"></i> Batas Akhir Pendaftaran
                                        </label>
                                        <div class="relative transition-all duration-300 group-focus-within:drop-shadow-md md:w-1/2">
                                            <input type="date" name="batas_daftar" id="batas_daftar" value="{{ old('batas_daftar') }}" 
                                                class="w-full px-5 py-3.5 bg-slate-50 dark:bg-gray-900 border @error('batas_daftar') border-red-400 focus:border-red-500 focus:ring-red-500/10 @else border-slate-200 dark:border-gray-700 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 @enderror rounded-2xl focus:bg-white dark:focus:bg-gray-800 transition-all font-medium text-slate-800 dark:text-gray-100 [color-scheme:light] dark:[color-scheme:dark]"
                                                min="{{ date('Y-m-d') }}">
                                            @error('batas_daftar')
                                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-red-500">
                                                    <i class="fas fa-exclamation-circle text-lg"></i>
                                                </div>
                                            @enderror
                                        </div>
                                        <p class="text-xs text-slate-400 dark:text-gray-500 mt-2 ml-1 font-medium"><i class="fas fa-info-circle mr-1"></i> Kosongkan jika pendaftaran tidak dibatasi tenggat waktu tertentu.</p>
                                        @error('batas_daftar') 
                                            <span class="text-red-500 text-xs mt-2 ml-1 font-bold flex items-center gap-1"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</span> 
                                        @enderror
                                    </div>

                                    <!-- Deskripsi Pekerjaan -->
                                    <div class="relative group">
                                        <label for="editor" class="block text-sm font-bold text-slate-700 dark:text-gray-300 mb-2 flex items-center gap-1.5">
                                            <i class="fas fa-file-alt text-teal-600 dark:text-teal-400"></i> Deskripsi Pekerjaan & Persyaratan Detail
                                        </label>
                                        <div class="rounded-2xl overflow-hidden border @error('deskripsi') border-red-400 focus-within:ring-red-500/10 focus-within:border-red-500 @else border-slate-200 dark:border-gray-700 focus-within:ring-teal-500/10 focus-within:border-teal-500 @enderror shadow-sm focus-within:ring-4 transition-all duration-300 bg-white dark:bg-gray-800">
                                            <x-ui.rich-text-editor
                                                name="deskripsi"
                                                id="editor"
                                                placeholder="Jelaskan tanggung jawab, jobdesk, dan kualifikasi khusus di sini..."
                                                :toolbar="['heading', '|', 'bold', 'italic', 'underline', 'bulletedList', 'numberedList', '|', 'outdent', 'indent', '|', 'undo', 'redo']">{{ old('deskripsi') }}</x-ui.rich-text-editor>
                                        </div>
                                        <p class="text-xs text-slate-400 dark:text-gray-500 mt-2 ml-1 font-medium"><i class="fas fa-info-circle mr-1"></i> Jabarkan ruang lingkup kerja, tugas, serta kompetensi khusus yang dibutuhkan.</p>
                                        @error('deskripsi') 
                                            <span class="text-red-500 text-xs mt-2 ml-1 font-bold flex items-center gap-1"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</span> 
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-12 pt-6 border-t border-slate-100 dark:border-gray-700 flex flex-col-reverse sm:flex-row items-center justify-end gap-4">
                            <a href="{{ route('dinas.lowongan.index') }}" class="w-full sm:w-auto text-center px-7 py-3.5 rounded-2xl border-2 border-slate-200 dark:border-gray-600 text-slate-600 dark:text-gray-300 font-bold hover:bg-slate-50 dark:hover:bg-gray-700 hover:text-slate-800 dark:hover:text-gray-100 transition-all focus:ring-4 focus:ring-slate-100 dark:focus:ring-gray-700">
                                Batal
                            </a>
                            <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-gradient-to-r from-teal-600 to-emerald-500 text-white rounded-2xl font-bold hover:from-teal-700 hover:to-emerald-600 shadow-lg shadow-teal-500/20 transition-all transform hover:-translate-y-0.5 active:translate-y-0 active:scale-95 flex items-center justify-center gap-2">
                                <i class="fas fa-paper-plane text-sm"></i> Terbitkan Lowongan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- Inject Keyframes for Blob Animations -->
    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
    </style>

    <script>
        // Double Submit Prevention + Auto-focus first error.
        // (Init rich-text editor ditangani oleh komponen rich-text-editor.)
        document.addEventListener("turbo:load", function() {
            // Double Submit Prevention
            const form = document.querySelector('#lowongan-form');
            if (form && !form.dataset.submitBound) {
                form.dataset.submitBound = '1';
                form.addEventListener('submit', function(e) {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
                        submitBtn.innerHTML = `
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Memproses...
                        `;
                    }
                });
            }

            // Auto-focus & Scroll to first error field
            const firstError = document.querySelector('.border-red-400');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => {
                    firstError.focus();
                }, 500);
            }
        });
    </script>
</x-app-layout>