<section>
    <div class="border-b border-gray-100 dark:border-gray-700 pb-5 mb-6">
        <h3 class="font-semibold text-lg text-gray-900 dark:text-gray-100 flex items-center gap-2">
            <i class="fas fa-user-circle text-teal-600 dark:text-teal-400"></i>
            {{ __('Informasi Profil') }}
        </h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            {{ __("Perbarui foto profil, informasi dasar akun, dan data akademik atau instansi Anda.") }}
        </p>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" enctype="multipart/form-data" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        <!-- Foto Profil dengan Preview Langsung -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5 p-5 rounded-xl bg-gray-50 dark:bg-gray-900/80 border border-gray-200 dark:border-gray-700/60 mb-6">
            <div class="relative flex shrink-0 overflow-hidden rounded-full w-20 h-20 border-2 border-white dark:border-gray-800 shadow-md ring-2 ring-teal-500/20 dark:ring-teal-500/40">
                @if ($user->photo && \Illuminate\Support\Facades\Storage::exists('public/' . $user->photo))
                    <img id="profile-preview" src="{{ asset('storage/' . $user->photo) }}" alt="Foto Profil" class="h-full w-full object-cover">
                @else
                    <img id="profile-preview" src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&color=0D9488&background=CCFBF1&size=128" alt="Foto Profil Default" class="h-full w-full object-cover">
                @endif
            </div>

            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-3">
                    <label for="photo" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-sm font-medium transition-all border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-2xs hover:bg-gray-50 dark:hover:bg-gray-900 hover:text-gray-900 dark:hover:text-gray-100 text-gray-700 dark:text-gray-300 h-9 px-4 py-2 cursor-pointer active:scale-95">
                        <i class="fas fa-camera text-teal-600 dark:text-teal-400 text-xs"></i>
                        <span>Ubah Foto</span>
                        <input id="photo" name="photo" type="file" onchange="previewPhoto(event)" class="sr-only" accept="image/*" />
                    </label>
                    @if ($user->photo)
                        <span class="text-xs font-semibold text-teal-700 dark:text-teal-300 bg-teal-50 dark:bg-teal-950/50 border border-teal-200/60 dark:border-teal-900/40 px-2.5 py-1 rounded-md">
                            <i class="fas fa-check-circle mr-1"></i> Foto Terupload
                        </span>
                    @endif
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Format: JPG, PNG. Maksimal ukuran 2MB. Disarankan pas foto formal atau rapi.</p>
                <x-ui.input-error class="mt-2" :messages="$errors->get('photo')" />
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Nama -->
            <div class="space-y-1.5">
                <label class="flex items-center gap-1.5 text-sm leading-none font-medium text-gray-700 dark:text-gray-300 select-none" for="name">
                    <span>{{ __('Nama Lengkap') }}</span> <span class="text-red-500">*</span>
                </label>
                <input id="name" name="name" type="text" class="w-full min-w-0 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-gray-100 shadow-2xs transition-all outline-none focus:border-teal-600 dark:focus:border-teal-500 focus:ring-3 focus:ring-teal-600/15" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
                <x-ui.input-error class="mt-1" :messages="$errors->get('name')" />
            </div>

            <!-- Username -->
            <div class="space-y-1.5">
                <label class="flex items-center gap-1.5 text-sm leading-none font-medium text-gray-700 dark:text-gray-300 select-none" for="username">
                    <span>{{ __('Username') }}</span> <span class="text-red-500">*</span>
                </label>
                <input id="username" name="username" type="text" class="w-full min-w-0 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-gray-100 shadow-2xs transition-all outline-none focus:border-teal-600 dark:focus:border-teal-500 focus:ring-3 focus:ring-teal-600/15" value="{{ old('username', $user->username) }}" required autocomplete="username" placeholder="username_anda" />
                <p class="text-[11px] text-gray-400 dark:text-gray-500">Digunakan untuk login alternatif selain email.</p>
                <x-ui.input-error class="mt-1" :messages="$errors->get('username')" />
            </div>

            <!-- Email -->
            <div class="space-y-1.5 md:col-span-2">
                <label class="flex items-center gap-1.5 text-sm leading-none font-medium text-gray-700 dark:text-gray-300 select-none" for="email">
                    <span>{{ __('Alamat Email') }}</span> <span class="text-red-500">*</span>
                </label>
                <input id="email" name="email" type="email" class="w-full min-w-0 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-gray-100 shadow-2xs transition-all outline-none focus:border-teal-600 dark:focus:border-teal-500 focus:ring-3 focus:ring-teal-600/15" value="{{ old('email', $user->email) }}" required autocomplete="username" />
                <x-ui.input-error class="mt-1" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-2 p-3 bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-900/60 rounded-lg text-xs text-amber-800 dark:text-amber-300 flex items-center justify-between">
                        <span>{{ __('Alamat email Anda belum diverifikasi.') }}</span>
                        <button form="send-verification" class="font-bold underline text-amber-900 dark:text-amber-200 hover:text-amber-700">
                            {{ __('Kirim ulang verifikasi.') }}
                        </button>
                    </div>
                @endif
            </div>
        </div>

        @php
            $hasExistingSig = !empty($user->signature) && (
                \Illuminate\Support\Facades\Storage::disk('private')->exists($user->signature)
                || \Illuminate\Support\Facades\Storage::disk('public')->exists($user->signature)
                || file_exists(public_path('storage/' . $user->signature))
                || file_exists(storage_path('app/public/' . $user->signature))
            );
            $sigUrl = $hasExistingSig ? route('storage.access', ['type' => 'signature', 'filename' => basename($user->signature)]) : '';
        @endphp
        @if ($user->hasPortalRole(['pembimbing_lapangan', 'admin_instansi']) || in_array($user->role, ['pembimbing_lapangan', 'dinas', 'admin_instansi'], true))
        <div class="border-t border-gray-100 dark:border-gray-700 pt-5 mt-5"
             x-data="{
                 initialUrl: @js($sigUrl, JSON_UNESCAPED_SLASHES),
                 previewUrl: @js($sigUrl, JSON_UNESCAPED_SLASHES),
                 isNew: false,
                 handleFileChange(event) {
                     const file = event.target.files[0];
                     if (file) {
                         if (file.size > 2 * 1024 * 1024) {
                             alert('Ukuran file maksimal adalah 2MB');
                             this.resetSelection();
                             return;
                         }
                         this.previewUrl = URL.createObjectURL(file);
                         this.isNew = true;
                     }
                 },
                 resetSelection() {
                     const input = this.$refs.sigInput;
                     if (input) input.value = '';
                     this.previewUrl = this.initialUrl;
                     this.isNew = false;
                 }
             }">
            <div class="flex items-center justify-between mb-3">
                <h4 class="text-sm font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                    <i class="fas fa-file-signature text-teal-600 dark:text-teal-400"></i>
                    <span>{{ __('Tanda Tangan & Paraf Digital') }}</span>
                </h4>
                <template x-if="isNew">
                    <button type="button" x-on:click="resetSelection()" class="text-xs text-rose-600 dark:text-rose-400 hover:underline font-semibold flex items-center gap-1">
                        <i class="fas fa-undo text-[10px]"></i> Batalkan Pilihan
                    </button>
                </template>
            </div>
            
            <div class="p-4 sm:p-5 rounded-2xl bg-gray-50 dark:bg-gray-900/80 border border-gray-200 dark:border-gray-700/60 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5">
                <div class="flex-1 space-y-2 w-full">
                    <label for="signature" class="text-xs font-bold text-gray-700 dark:text-gray-300 block">Unggah Tanda Tangan / Paraf (PNG Transparan Disarankan)</label>
                    <input id="signature" name="signature" type="file" x-ref="sigInput" x-on:change="handleFileChange($event)"
                        class="block w-full text-xs text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-50 dark:file:bg-teal-950/60 file:text-teal-700 dark:file:text-teal-300 hover:file:bg-teal-100 dark:hover:file:bg-teal-900 cursor-pointer border border-gray-300 dark:border-gray-700 rounded-xl bg-white dark:bg-gray-900 shadow-2xs" 
                        accept="image/png, image/jpeg, image/jpg" />
                    <p class="text-[11px] text-gray-400 dark:text-gray-500 italic">Tanda tangan ini otomatis dijadikan paraf pada rekap logbook mahasiswa dan dokumen penilaian.</p>
                    <x-ui.input-error class="mt-1" :messages="$errors->get('signature')" />
                </div>

                {{-- Preview Box --}}
                <div class="shrink-0 text-center flex flex-col items-center">
                    <div class="w-24 h-24 sm:w-28 sm:h-28 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl flex items-center justify-center bg-white dark:bg-gray-900 overflow-hidden p-1.5 shadow-2xs group relative">
                        <img :src="previewUrl" x-show="Boolean(previewUrl)" alt="Signature" class="max-h-full max-w-full object-contain filter drop-shadow-xs transition-transform duration-200 group-hover:scale-105">
                        <div x-show="!Boolean(previewUrl)" class="flex flex-col items-center justify-center text-gray-400 dark:text-gray-500 text-xs p-2 text-center">
                            <i class="fas fa-signature text-2xl mb-1 text-gray-300 dark:text-gray-600"></i>
                            <span class="text-[10px] leading-tight font-medium">Belum ada TTD</span>
                        </div>
                    </div>
                    
                    {{-- Status Badge --}}
                    <div class="mt-1.5">
                        <template x-if="isNew">
                            <span class="inline-flex items-center gap-1 text-[11px] text-teal-600 dark:text-teal-400 font-bold bg-teal-50 dark:bg-teal-950/50 px-2 py-0.5 rounded-full border border-teal-200 dark:border-teal-800">
                                <i class="fas fa-magic text-[10px]"></i> TTD Baru
                            </span>
                        </template>
                        <template x-if="!isNew && previewUrl">
                            <span class="inline-flex items-center gap-1 text-[11px] text-emerald-600 dark:text-emerald-400 font-bold bg-emerald-50 dark:bg-emerald-950/50 px-2 py-0.5 rounded-full border border-emerald-200 dark:border-emerald-800">
                                <i class="fas fa-check-circle text-[10px]"></i> Terpasang
                            </span>
                        </template>
                        <template x-if="!isNew && !previewUrl">
                            <span class="inline-flex items-center gap-1 text-[11px] text-gray-400 dark:text-gray-500 font-medium">
                                <i class="fas fa-minus-circle text-[10px]"></i> Kosong
                            </span>
                        </template>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if ($user->role === 'pembimbing')
        <div class="border-t border-gray-100 dark:border-gray-700 pt-5 mt-5">
            <h4 class="text-sm font-bold text-gray-900 dark:text-gray-100 mb-4 flex items-center gap-2">
                <i class="fas fa-briefcase text-teal-600 dark:text-teal-400"></i>
                <span>{{ __('Informasi Dosen / Pembimbing') }}</span>
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- NIDN / NIP -->
                <div class="space-y-1.5">
                    <label class="flex items-center gap-1.5 text-sm leading-none font-medium text-gray-700 dark:text-gray-300 select-none" for="nik">
                        <span>{{ __('NIDN / NIP / NIK') }}</span>
                    </label>
                    <input id="nik" name="nik" type="text" class="w-full min-w-0 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-gray-100 shadow-2xs transition-all outline-none focus:border-teal-600 dark:focus:border-teal-500 focus:ring-3 focus:ring-teal-600/15" value="{{ old('nik', $user->nik) }}" placeholder="Nomor Induk Dosen / Pegawai" />
                    <x-ui.input-error class="mt-1" :messages="$errors->get('nik')" />
                </div>

                <!-- No HP -->
                <div class="space-y-1.5">
                    <label class="flex items-center gap-1.5 text-sm leading-none font-medium text-gray-700 dark:text-gray-300 select-none" for="phone">
                        <span>{{ __('Nomor WhatsApp') }}</span>
                    </label>
                    <input id="phone" name="phone" type="text" class="w-full min-w-0 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-gray-100 shadow-2xs transition-all outline-none focus:border-teal-600 dark:focus:border-teal-500 focus:ring-3 focus:ring-teal-600/15" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 0812xxxx" />
                    <x-ui.input-error class="mt-1" :messages="$errors->get('phone')" />
                </div>

                <!-- Asal Instansi -->
                <div class="space-y-1.5 md:col-span-2">
                    <label class="flex items-center gap-1.5 text-sm leading-none font-medium text-gray-700 dark:text-gray-300 select-none" for="asal_instansi">
                        <span>{{ __('Asal Sekolah / Universitas') }}</span> <span class="text-red-500">*</span>
                    </label>
                    <input id="asal_instansi" name="asal_instansi" type="text" class="w-full min-w-0 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-gray-100 shadow-2xs transition-all outline-none focus:border-teal-600 dark:focus:border-teal-500 focus:ring-3 focus:ring-teal-600/15" value="{{ old('asal_instansi', $user->asal_instansi) }}" placeholder="Contoh: Universitas Lambung Mangkurat" required />
                    <p class="text-xs text-teal-600 dark:text-teal-400 mt-1 font-bold"><i class="fas fa-info-circle mr-1"></i> Penting! Ketikkan nama kampus persis dengan yang diketik mahasiswa agar mereka bisa menemukan nama Anda di pilihan pembimbing.</p>
                    <x-ui.input-error class="mt-1" :messages="$errors->get('asal_instansi')" />
                </div>
            </div>
        </div>
        @endif

        @if ($user->role === 'peserta')
        <div class="border-t border-gray-100 dark:border-gray-700 pt-5 mt-5">
            <h4 class="text-sm font-bold text-gray-900 dark:text-gray-100 mb-4 flex items-center gap-2">
                <i class="fas fa-user-graduate text-teal-600 dark:text-teal-400"></i>
                <span>{{ __('Informasi Akademik & Magang') }}</span>
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- NIM / NPM -->
                <div class="space-y-1.5">
                    <label class="flex items-center gap-1.5 text-sm leading-none font-medium text-gray-700 dark:text-gray-300 select-none" for="nik">
                        <span>{{ __('NIM / NPM') }}</span>
                    </label>
                    <input id="nik" name="nik" type="text" class="w-full min-w-0 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-gray-100 shadow-2xs transition-all outline-none focus:border-teal-600 dark:focus:border-teal-500 focus:ring-3 focus:ring-teal-600/15" value="{{ old('nik', $user->nik) }}" placeholder="Nomor Induk Mahasiswa" />
                    <p class="text-[11px] text-gray-400 dark:text-gray-500">Nomor ini akan tercetak di sertifikat magang.</p>
                    <x-ui.input-error class="mt-1" :messages="$errors->get('nik')" />
                </div>

                <!-- No HP -->
                <div class="space-y-1.5">
                    <label class="flex items-center gap-1.5 text-sm leading-none font-medium text-gray-700 dark:text-gray-300 select-none" for="phone">
                        <span>{{ __('Nomor WhatsApp') }}</span>
                    </label>
                    <input id="phone" name="phone" type="text" class="w-full min-w-0 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-gray-100 shadow-2xs transition-all outline-none focus:border-teal-600 dark:focus:border-teal-500 focus:ring-3 focus:ring-teal-600/15" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 0812xxxx" />
                    <x-ui.input-error class="mt-1" :messages="$errors->get('phone')" />
                </div>

                <!-- Asal Instansi -->
                <div class="space-y-1.5">
                    <label class="flex items-center gap-1.5 text-sm leading-none font-medium text-gray-700 dark:text-gray-300 select-none" for="asal_instansi">
                        <span>{{ __('Asal Sekolah / Universitas') }}</span> <span class="text-red-500">*</span>
                    </label>
                    <input id="asal_instansi" name="asal_instansi" type="text" class="w-full min-w-0 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-gray-100 shadow-2xs transition-all outline-none focus:border-teal-600 dark:focus:border-teal-500 focus:ring-3 focus:ring-teal-600/15" value="{{ old('asal_instansi', $user->asal_instansi) }}" placeholder="Contoh: Universitas Lambung Mangkurat" required />
                    <p class="text-[11px] text-gray-400 dark:text-gray-500">Tulis nama lengkap instansi agar Dosen dapat menemukan data Anda.</p>
                    <x-ui.input-error class="mt-1" :messages="$errors->get('asal_instansi')" />
                </div>

                <!-- Jurusan / Program Studi Terstandarisasi -->
                <div class="space-y-1.5" x-data="{
                    isCustom: {{ empty($user->major_id) && !empty($user->major) ? 'true' : 'false' }},
                    customMajor: '{{ old('major', $user->major) }}',
                    onSelectMajor(e) {
                        if (e.target.value === 'custom') {
                            this.isCustom = true;
                        } else {
                            this.isCustom = false;
                            const opt = e.target.selectedOptions[0];
                            if (opt && opt.getAttribute('data-name')) {
                                this.customMajor = opt.getAttribute('data-name');
                            }
                        }
                    }
                }">
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-1.5 text-sm leading-none font-medium text-gray-700 dark:text-gray-300 select-none" for="major_id">
                            <span>{{ __('Jurusan / Program Studi') }}</span> <span class="text-red-500">*</span>
                        </label>
                        @if($user->majorDetail)
                            <span class="text-[10px] font-bold text-teal-600 dark:text-teal-400 bg-teal-50 dark:bg-teal-950/40 px-2 py-0.5 rounded border border-teal-200 dark:border-teal-800">
                                {{ $user->majorDetail->category->name ?? 'Terdaftar' }}
                            </span>
                        @endif
                    </div>
                    <select id="major_id" name="major_id" @change="onSelectMajor($event)" class="w-full min-w-0 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-gray-100 shadow-2xs transition-all outline-none focus:border-teal-600 dark:focus:border-teal-500 focus:ring-3 focus:ring-teal-600/15">
                        <option value="">-- Pilih Jurusan / Program Studi Resmi --</option>
                        @if(isset($categories))
                            @foreach($categories as $category)
                                <optgroup label="── {{ $category->name }} ({{ $category->code }}) ──">
                                    @foreach($category->majors as $m)
                                        <option value="{{ $m->id }}" data-name="{{ $m->name }}" {{ old('major_id', $user->major_id) == $m->id ? 'selected' : '' }}>
                                            [{{ $m->degree_level }}] {{ $m->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        @endif
                        <option value="custom" {{ (empty($user->major_id) && !empty($user->major)) || old('major_id') === 'custom' ? 'selected' : '' }}>-- Jurusan Lainnya (Tulis Manual) --</option>
                    </select>

                    <div x-show="isCustom" x-transition class="pt-1.5">
                        <input id="major" name="major" type="text" x-model="customMajor" class="w-full min-w-0 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-gray-100 shadow-2xs transition-all outline-none focus:border-teal-600 dark:focus:border-teal-500 focus:ring-3 focus:ring-teal-600/15" placeholder="Contoh: Teknik Informatika" />
                    </div>
                    <input type="hidden" name="major" :value="customMajor" x-show="!isCustom">
                    <p class="text-[11px] text-gray-400 dark:text-gray-500">Menentukan posisi magang yang sesuai dengan kualifikasi Anda.</p>
                    <x-ui.input-error class="mt-1" :messages="$errors->get('major')" />
                    <x-ui.input-error class="mt-1" :messages="$errors->get('major_id')" />
                </div>

                <!-- Pemilihan Pembimbing Sekolah -->
                <div class="md:col-span-2 mt-2 p-5 bg-teal-50/60 dark:bg-teal-950/30 rounded-xl border border-teal-100 dark:border-teal-900/50">
                    <label class="flex items-center gap-2 text-sm font-bold text-teal-900 dark:text-teal-200 select-none mb-2" for="pembimbing_sekolah_id">
                        <i class="fas fa-user-tie text-teal-600 dark:text-teal-400"></i>
                        <span>{{ __('Pilih Dosen / Pembimbing Kampus Anda (Opsional)') }}</span>
                    </label>
                    
                    @if(isset($pembimbings) && count($pembimbings) > 0)
                        <select id="pembimbing_sekolah_id" name="pembimbing_sekolah_id" class="w-full min-w-0 rounded-lg border border-teal-300 dark:border-teal-800 bg-white dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-gray-100 shadow-2xs focus:border-teal-600 focus:ring-3 focus:ring-teal-600/15">
                            <option value="">-- Belum ada / Menyusul --</option>
                            @foreach($pembimbings as $pembimbing)
                                <option value="{{ $pembimbing->id }}" {{ old('pembimbing_sekolah_id', $user->pembimbing_sekolah_id) == $pembimbing->id ? 'selected' : '' }}>
                                    {{ $pembimbing->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-teal-700 dark:text-teal-400 mt-2"><i class="fas fa-check-circle mr-1"></i> Dengan memilih dosen pembimbing, beliau dapat memantau aktivitas magang (Logbook & Absensi) Anda secara real-time.</p>
                    @else
                        <select id="pembimbing_sekolah_id" name="pembimbing_sekolah_id" class="w-full min-w-0 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-100 dark:bg-gray-900 px-3 py-2 text-sm text-gray-500 dark:text-gray-400 shadow-2xs" disabled>
                            <option value="">Tidak ada pembimbing yang terdaftar dari institusi Anda.</option>
                        </select>
                        <p class="text-xs text-red-500 dark:text-red-400 mt-2 font-medium"><i class="fas fa-exclamation-circle mr-1"></i> Pastikan nama Asal Kampus Anda benar. Jika sudah benar namun tetap kosong, berarti dosen pembimbing Anda belum membuat akun.</p>
                    @endif
                    
                    <x-ui.input-error class="mt-2" :messages="$errors->get('pembimbing_sekolah_id')" />
                </div>
            </div>
        </div>
        @endif

        <div class="pt-6 border-t border-gray-100 dark:border-gray-700 flex items-center justify-end gap-3 mt-6">
            @if (session('status') === 'profile-updated')
                <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-teal-50 dark:bg-teal-950/60 border border-teal-200 dark:border-teal-800 text-teal-700 dark:text-teal-300 text-xs font-semibold shadow-2xs">
                    <i class="fas fa-check-circle text-teal-600 dark:text-teal-400"></i>
                    <span>{{ __('Perubahan berhasil disimpan') }}</span>
                </div>
            @endif

            <button type="submit" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-sm font-medium transition-all focus:outline-none focus:ring-2 focus:ring-teal-600/20 text-white h-9 px-5 py-2 bg-teal-600 hover:bg-teal-700 dark:bg-teal-500 dark:hover:bg-teal-600 active:scale-95 shadow-xs cursor-pointer">
                <i class="fas fa-save text-xs"></i>
                <span>{{ __('Simpan Perubahan') }}</span>
            </button>
        </div>
    </form>
</section>

@push('scripts')
    <script>
        function previewPhoto(event) {
            var input = event.target;
            var reader = new FileReader();
            reader.onload = function(){
                var dataURL = reader.result;
                var output = document.getElementById('profile-preview');
                output.src = dataURL;
            };
            if(input.files[0]) {
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endpush