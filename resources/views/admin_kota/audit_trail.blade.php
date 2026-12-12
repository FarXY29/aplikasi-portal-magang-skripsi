<x-app-layout>
    @push('head')
        <meta name="turbo-cache-control" content="no-cache">
    @endpush

    <x-slot name="header">
        <x-ui.page-header
            title="Audit Trail & Keamanan Sistem"
            subtitle="Pantau seluruh aktivitas autentikasi, perubahan data, peringatan anti-fraud, dan tata kelola portal secara real-time."
            icon="fas fa-shield-halved"
            iconColor="teal"
            :breadcrumbs="[['label' => 'Audit Trail']]">
            <x-slot name="actions">
                <a href="{{ route('admin.audit_trail.export_csv', request()->query()) }}"
                   class="action-btn inline-flex items-center px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider shadow-xs">
                    <i class="fas fa-file-csv mr-2 text-[11px]"></i> Export CSV
                </a>
                <a href="{{ route('admin.audit_trail.export_pdf', request()->query()) }}"
                   target="_blank"
                   class="action-btn inline-flex items-center px-3.5 py-2 bg-slate-800 dark:bg-gray-700 hover:bg-slate-700 dark:hover:bg-gray-600 text-white rounded-xl text-xs font-bold uppercase tracking-wider shadow-xs">
                    <i class="fas fa-file-pdf mr-2 text-[11px]"></i> Cetak PDF
                </a>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    @php
        $presets = [
            'all' => ['label' => 'Semua Aktivitas', 'icon' => 'fas fa-layer-group'],
            'security' => ['label' => 'Keamanan & Auth', 'icon' => 'fas fa-key'],
            'fraud' => ['label' => 'Anti-Fraud', 'icon' => 'fas fa-shield-virus'],
            'changes' => ['label' => 'Perubahan Data', 'icon' => 'fas fa-code-compare'],
            'critical' => ['label' => 'Peringatan & Kritis', 'icon' => 'fas fa-triangle-exclamation'],
        ];
        $advancedFilterActive = filled($filters['action']) || filled($filters['model_type']) || filled($filters['role']) || $filters['sort'] !== 'latest' || $filters['per_page'] !== 20;
    @endphp

    <div class="space-y-5 font-[Inter]"
         x-data="{
             logs: @js($inspectorPayloads),
             drawerOpen: false,
             selectedLog: null,
             showRawJson: false,
             copied: false,
             advancedOpen: @js($advancedFilterActive),
             openInspector(id) {
                 this.selectedLog = this.logs[id] || null;
                 this.showRawJson = false;
                 this.copied = false;
                 if (this.selectedLog) {
                     this.drawerOpen = true;
                     document.body.classList.add('overflow-hidden');
                 }
             },
             closeInspector() {
                 this.drawerOpen = false;
                 document.body.classList.remove('overflow-hidden');
             },
             async copyJson() {
                 if (!this.selectedLog) return;
                 try {
                     await navigator.clipboard.writeText(JSON.stringify(this.selectedLog.raw_metadata || {}, null, 2));
                     this.copied = true;
                     setTimeout(() => this.copied = false, 2000);
                 } catch (e) {}
             }
         }"
         @keydown.escape.window="if (drawerOpen) closeInspector()">

        {{-- Back Navigation --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.dashboard') }}" class="group inline-flex items-center text-xs font-bold text-slate-500 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">
                <div class="w-7 h-7 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 flex items-center justify-center mr-2 group-hover:border-teal-500 shadow-2xs transition-colors">
                    <i class="fas fa-arrow-left text-[10px] text-gray-400 group-hover:text-teal-600 dark:group-hover:text-teal-400"></i>
                </div>
                Kembali ke Dashboard
            </a>
            <div class="text-[11px] font-semibold text-slate-500 dark:text-gray-400">
                Menampilkan <span class="font-mono font-bold text-slate-800 dark:text-gray-200">{{ number_format($auditLogs->total()) }}</span> log sesuai filter
            </div>
        </div>

        {{-- KPI Summary Strip --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-gray-800 p-4 sm:p-5 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-xs flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-wider truncate">Total Log Tercatat</p>
                    <h3 class="text-2xl font-black font-mono text-slate-900 dark:text-gray-100 mt-1">{{ number_format($stats['total']) }}</h3>
                    <p class="text-[11px] text-slate-500 dark:text-gray-400 mt-0.5 truncate">Append-only audit trail</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-slate-100 dark:bg-gray-900 border border-slate-200/80 dark:border-gray-700 text-slate-600 dark:text-gray-300 flex items-center justify-center shrink-0">
                    <i class="fas fa-database text-base"></i>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 p-4 sm:p-5 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-xs flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-wider truncate">Aktivitas Hari Ini</p>
                    <h3 class="text-2xl font-black font-mono text-teal-600 dark:text-teal-400 mt-1">{{ number_format($stats['today']) }}</h3>
                    <p class="text-[11px] text-slate-500 dark:text-gray-400 mt-0.5 truncate">{{ number_format($stats['active_actors_today']) }} aktor aktif hari ini</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-teal-50 dark:bg-teal-950/50 border border-teal-100 dark:border-teal-800/60 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0">
                    <i class="fas fa-bolt text-base"></i>
                </div>
            </div>

            <a href="{{ route('admin.audit_trail', ['severity' => 'warning']) }}"
               class="bg-white dark:bg-gray-800 p-4 sm:p-5 rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-amber-300 dark:hover:border-amber-700 shadow-xs flex items-center justify-between gap-3 transition">
                <div class="min-w-0">
                    <p class="text-[11px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-wider truncate">Peringatan (7 Hari)</p>
                    <h3 class="text-2xl font-black font-mono text-amber-600 dark:text-amber-400 mt-1">{{ number_format($stats['warning_count']) }}</h3>
                    <p class="text-[11px] text-amber-700/80 dark:text-amber-400/80 mt-0.5 truncate">Login gagal, hapus, flag</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-amber-50 dark:bg-amber-950/50 border border-amber-100 dark:border-amber-800/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                    <i class="fas fa-triangle-exclamation text-base"></i>
                </div>
            </a>

            <a href="{{ route('admin.audit_trail', ['severity' => 'critical']) }}"
               class="bg-white dark:bg-gray-800 p-4 sm:p-5 rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-rose-300 dark:hover:border-rose-700 shadow-xs flex items-center justify-between gap-3 transition">
                <div class="min-w-0">
                    <p class="text-[11px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-wider truncate">Peristiwa Kritis</p>
                    <h3 class="text-2xl font-black font-mono text-rose-600 dark:text-rose-400 mt-1">{{ number_format($stats['critical_count']) }}</h3>
                    <p class="text-[11px] text-rose-700/80 dark:text-rose-400/80 mt-0.5 truncate">Blokir fraud, cabut SK</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-rose-50 dark:bg-rose-950/50 border border-rose-100 dark:border-rose-800/60 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
                    <i class="fas fa-shield-exclamation text-base"></i>
                </div>
            </a>
        </div>

        {{-- Collapsible 7-Day Trend Chart --}}
        @include('admin_kota.partials._audit-trend-chart')

        {{-- Quick Preset Tabs + Multi-Filter Console --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-xs overflow-hidden">
            {{-- Preset Tabs --}}
            <div class="px-4 pt-3 pb-2 border-b border-gray-100 dark:border-gray-700/80 flex items-center gap-1.5 overflow-x-auto">
                @foreach($presets as $presetKey => $presetMeta)
                    @php
                        $isActivePreset = ($filters['preset'] === $presetKey);
                        $presetQuery = array_merge(request()->except(['page', 'preset']), $presetKey === 'all' ? [] : ['preset' => $presetKey]);
                    @endphp
                    <a href="{{ route('admin.audit_trail', $presetQuery) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold whitespace-nowrap transition {{ $isActivePreset
                           ? 'bg-teal-600 text-white shadow-xs'
                           : 'text-slate-600 dark:text-gray-300 hover:bg-slate-100 dark:hover:bg-gray-700/70' }}">
                        <i class="{{ $presetMeta['icon'] }} text-[11px] {{ $isActivePreset ? 'text-teal-100' : 'text-slate-400 dark:text-gray-500' }}"></i>
                        <span>{{ $presetMeta['label'] }}</span>
                    </a>
                @endforeach
            </div>

            {{-- Active Investigation Pivot Chips --}}
            @if(!empty($activePivots))
                <div class="px-4 py-2.5 bg-teal-50/70 dark:bg-teal-950/30 border-b border-teal-100 dark:border-teal-900/50 flex flex-wrap items-center gap-2">
                    <span class="text-[11px] font-black uppercase tracking-wider text-teal-700 dark:text-teal-300 flex items-center gap-1.5">
                        <i class="fas fa-crosshairs text-[10px]"></i> Investigasi Aktif:
                    </span>
                    @foreach($activePivots as $pivot)
                        <span class="inline-flex items-center gap-1.5 pl-2.5 pr-1.5 py-1 rounded-lg bg-white dark:bg-gray-900 border border-teal-200 dark:border-teal-800 text-xs font-semibold text-slate-700 dark:text-gray-200 shadow-2xs">
                            <span class="text-[10px] font-black uppercase text-teal-600 dark:text-teal-400">{{ $pivot['label'] }}:</span>
                            <span>{{ $pivot['value'] }}</span>
                            <a href="{{ $pivot['remove_url'] }}"
                               class="w-4 h-4 rounded-md hover:bg-rose-100 dark:hover:bg-rose-900/50 text-slate-400 hover:text-rose-600 flex items-center justify-center transition"
                               title="Hapus filter {{ $pivot['label'] }}">
                                <i class="fas fa-times text-[9px]"></i>
                            </a>
                        </span>
                    @endforeach
                </div>
            @endif

            {{-- Filter Form --}}
            <form method="GET" action="{{ route('admin.audit_trail') }}" class="p-4 space-y-3">
                @if($filters['preset'] !== 'all')
                    <input type="hidden" name="preset" value="{{ $filters['preset'] }}">
                @endif
                @if($filters['user_id'])
                    <input type="hidden" name="user_id" value="{{ $filters['user_id'] }}">
                @endif
                @if($filters['ip'])
                    <input type="hidden" name="ip" value="{{ $filters['ip'] }}">
                @endif
                @if($filters['auditable_id'])
                    <input type="hidden" name="auditable_id" value="{{ $filters['auditable_id'] }}">
                @endif

                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    <div class="md:col-span-4">
                        <label for="audit-search" class="block text-[11px] font-bold text-slate-600 dark:text-gray-300 mb-1">Pencarian Cepat</label>
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-gray-500 text-xs"></i>
                            <input id="audit-search"
                                   type="text"
                                   name="search"
                                   value="{{ $filters['search'] }}"
                                   placeholder="Nama, email, IP, aksi, ringkasan, ID..."
                                   class="w-full pl-8 pr-3 py-2 text-xs rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-slate-800 dark:text-gray-100 placeholder-slate-400 dark:placeholder-gray-500 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label for="audit-category" class="block text-[11px] font-bold text-slate-600 dark:text-gray-300 mb-1">Kategori</label>
                        <select id="audit-category" name="category"
                                class="w-full py-2 px-3 text-xs rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-slate-800 dark:text-gray-100 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $catKey => $catMeta)
                                <option value="{{ $catKey }}" @selected($filters['category'] === $catKey)>{{ $catMeta['label'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="audit-severity" class="block text-[11px] font-bold text-slate-600 dark:text-gray-300 mb-1">Keparahan</label>
                        <select id="audit-severity" name="severity"
                                class="w-full py-2 px-3 text-xs rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-slate-800 dark:text-gray-100 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                            <option value="">Semua Level</option>
                            @foreach($severities as $sevKey => $sevMeta)
                                <option value="{{ $sevKey }}" @selected($filters['severity'] === $sevKey)>{{ $sevMeta['label'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="audit-date-from" class="block text-[11px] font-bold text-slate-600 dark:text-gray-300 mb-1">Dari Tanggal</label>
                        <input id="audit-date-from" type="date" name="date_from" value="{{ $filters['date_from'] }}"
                               class="w-full py-2 px-3 text-xs rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-slate-800 dark:text-gray-100 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                    </div>

                    <div class="md:col-span-2">
                        <label for="audit-date-to" class="block text-[11px] font-bold text-slate-600 dark:text-gray-300 mb-1">Sampai Tanggal</label>
                        <input id="audit-date-to" type="date" name="date_to" value="{{ $filters['date_to'] }}"
                               class="w-full py-2 px-3 text-xs rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-slate-800 dark:text-gray-100 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                    </div>
                </div>

                {{-- Advanced Filters --}}
                <div x-show="advancedOpen" x-transition.opacity class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 gap-3 pt-2 border-t border-gray-100 dark:border-gray-700/80">
                    <div class="md:col-span-4">
                        <label for="audit-action" class="block text-[11px] font-bold text-slate-600 dark:text-gray-300 mb-1">Aksi Spesifik</label>
                        <select id="audit-action" name="action"
                                class="w-full py-2 px-3 text-xs rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-slate-800 dark:text-gray-100 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                            <option value="">Semua Aksi</option>
                            @foreach($actions as $actKey => $actLabel)
                                <option value="{{ $actKey }}" @selected($filters['action'] === $actKey)>{{ $actLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-3">
                        <label for="audit-model" class="block text-[11px] font-bold text-slate-600 dark:text-gray-300 mb-1">Objek / Model</label>
                        <select id="audit-model" name="model_type"
                                class="w-full py-2 px-3 text-xs rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-slate-800 dark:text-gray-100 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                            <option value="">Semua Objek</option>
                            @foreach($models as $modKey => $modLabel)
                                <option value="{{ $modKey }}" @selected($filters['model_type'] === $modKey)>{{ $modLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="audit-role" class="block text-[11px] font-bold text-slate-600 dark:text-gray-300 mb-1">Peran Aktor</label>
                        <select id="audit-role" name="role"
                                class="w-full py-2 px-3 text-xs rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-slate-800 dark:text-gray-100 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                            <option value="">Semua Peran</option>
                            @foreach($roles as $roleKey => $roleLabel)
                                <option value="{{ $roleKey }}" @selected($filters['role'] === $roleKey)>{{ $roleLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="audit-sort" class="block text-[11px] font-bold text-slate-600 dark:text-gray-300 mb-1">Urutkan</label>
                        <select id="audit-sort" name="sort"
                                class="w-full py-2 px-3 text-xs rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-slate-800 dark:text-gray-100 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                            <option value="latest" @selected($filters['sort'] === 'latest')>Terbaru</option>
                            <option value="oldest" @selected($filters['sort'] === 'oldest')>Terlama</option>
                            <option value="severity" @selected($filters['sort'] === 'severity')>Keparahan Tertinggi</option>
                        </select>
                    </div>

                    <div class="md:col-span-1">
                        <label for="audit-per-page" class="block text-[11px] font-bold text-slate-600 dark:text-gray-300 mb-1">Baris</label>
                        <select id="audit-per-page" name="per_page"
                                class="w-full py-2 px-2.5 text-xs rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-slate-800 dark:text-gray-100 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                            @foreach([15, 20, 50, 100] as $size)
                                <option value="{{ $size }}" @selected($filters['per_page'] === $size)>{{ $size }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Filter Actions --}}
                <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                    <button type="button"
                            @click="advancedOpen = !advancedOpen"
                            class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition">
                        <i class="fas fa-sliders text-[11px]"></i>
                        <span x-text="advancedOpen ? 'Sembunyikan Filter Lanjutan' : 'Filter Lanjutan (Aksi, Model, Peran)'"></span>
                    </button>

                    <div class="flex items-center gap-2">
                        @if($hasActiveFilters)
                            <a href="{{ route('admin.audit_trail') }}"
                               class="px-3.5 py-2 rounded-xl bg-slate-100 dark:bg-gray-700 hover:bg-slate-200 dark:hover:bg-gray-600 text-slate-700 dark:text-gray-200 text-xs font-bold transition">
                                <i class="fas fa-rotate-left mr-1.5 text-[10px]"></i> Reset
                            </a>
                        @endif
                        <button type="submit"
                                class="action-btn px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold uppercase tracking-wider shadow-xs">
                            <i class="fas fa-filter mr-1.5 text-[10px]"></i> Terapkan Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Audit Log Table & Mobile Cards --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xs border border-gray-100 dark:border-gray-700 overflow-hidden">
            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto" role="region" tabindex="0" aria-labelledby="audit-table-heading">
                <span id="audit-table-heading" class="sr-only">Daftar Riwayat Audit Trail Sistem</span>
                <table class="w-full text-left border-collapse">
                    <caption class="sr-only">Tabel riwayat aktivitas keamanan dan perubahan data SIMAGANG</caption>
                    <thead class="bg-slate-50/90 dark:bg-gray-900/80 border-b border-gray-200 dark:border-gray-700 sticky top-0 z-10">
                        <tr>
                            <th scope="col" class="py-3.5 px-4 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-gray-400 w-44">Waktu &amp; IP</th>
                            <th scope="col" class="py-3.5 px-4 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-gray-400 w-56">Aktor &amp; Peran</th>
                            <th scope="col" class="py-3.5 px-4 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-gray-400">Aktivitas &amp; Ringkasan</th>
                            <th scope="col" class="py-3.5 px-4 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-gray-400 w-40">Objek Target</th>
                            <th scope="col" class="py-3.5 px-4 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-gray-400 text-right w-28">Inspeksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700/70 text-xs">
                        @forelse($auditLogs as $log)
                            @php
                                $payload = $inspectorPayloads[$log->id] ?? null;
                                $sevKey = $log->severity ?: ($payload['severity'] ?? 'info');
                                $sevInfo = $severities[$sevKey] ?? $severities['info'];
                                $hasDiff = !empty($payload['changes']);
                                $roleLabel = $log->user
                                    ? ucwords(str_replace('_', ' ', (string) ($log->user->getPrimaryPortalRole() ?? $log->user->role ?? 'user')))
                                    : null;
                            @endphp
                            <tr class="table-row hover:bg-slate-50/80 dark:hover:bg-gray-900/50 group">
                                {{-- Waktu & IP --}}
                                <td class="py-3.5 px-4 align-top whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full shrink-0 {{ $sevInfo['dot'] }}" title="Severity: {{ $sevInfo['label'] }}"></span>
                                        <span class="font-mono font-bold text-slate-900 dark:text-gray-100">{{ $log->created_at?->format('d/m/Y H:i:s') }}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-400 dark:text-gray-500 pl-4 mt-0.5">
                                        {{ $log->created_at?->locale('id')->diffForHumans() }}
                                    </div>
                                    @if($log->ip_address)
                                        <div class="pl-4 mt-1">
                                            <a href="{{ route('admin.audit_trail', ['ip' => $log->ip_address]) }}"
                                               class="inline-flex items-center gap-1 font-mono text-[10px] text-slate-500 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition"
                                               title="Filter semua log dari IP {{ $log->ip_address }}">
                                                <i class="fas fa-network-wired text-[9px] opacity-70"></i>
                                                {{ $log->ip_address }}
                                            </a>
                                        </div>
                                    @endif
                                </td>

                                {{-- Aktor --}}
                                <td class="py-3.5 px-4 align-top">
                                    @if($log->user)
                                        <div class="flex items-start gap-2.5 min-w-0">
                                            <div class="w-8 h-8 rounded-xl bg-teal-50 dark:bg-teal-950/50 border border-teal-100 dark:border-teal-800/60 text-teal-700 dark:text-teal-300 font-black text-xs flex items-center justify-center shrink-0 mt-0.5">
                                                {{ strtoupper(substr($log->user->name, 0, 1)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <a href="{{ route('admin.audit_trail', ['user_id' => $log->user->id]) }}"
                                                   class="font-bold text-slate-900 dark:text-gray-100 hover:text-teal-600 dark:hover:text-teal-400 truncate block transition"
                                                   title="Filter semua aktivitas {{ $log->user->name }}">
                                                    {{ $log->user->name }}
                                                </a>
                                                <div class="text-[11px] text-slate-500 dark:text-gray-400 truncate mt-0.5">
                                                    {{ $log->user->email }} ({{ $roleLabel }})
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="flex items-center gap-2 text-slate-400 dark:text-gray-500 italic">
                                            <div class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 flex items-center justify-center shrink-0">
                                                <i class="fas fa-robot text-[11px]"></i>
                                            </div>
                                            <span>System / Unauthenticated</span>
                                        </div>
                                    @endif
                                </td>

                                {{-- Aktivitas & Ringkasan --}}
                                <td class="py-3.5 px-4 align-top">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        @include('admin_kota.partials._audit-action-badge', ['action' => $log->action])
                                        @if($sevKey !== 'info')
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider border {{ $sevInfo['badge'] }}">
                                                {{ $sevInfo['label'] }}
                                            </span>
                                        @endif
                                        @if($hasDiff)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-teal-50 dark:bg-teal-950/50 text-teal-700 dark:text-teal-300 border border-teal-200/80 dark:border-teal-800/70">
                                                <i class="fas fa-code-compare text-[9px]"></i> Diff
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-600 dark:text-gray-300 mt-1.5 leading-snug line-clamp-2">
                                        {{ $payload['summary'] ?? $log->action }}
                                    </p>
                                </td>

                                {{-- Objek Target --}}
                                <td class="py-3.5 px-4 align-top">
                                    @if($log->auditable_type)
                                        <a href="{{ route('admin.audit_trail', array_filter(['model_type' => $log->auditable_type, 'auditable_id' => $log->auditable_id])) }}"
                                           class="inline-flex flex-col px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-gray-900 border border-gray-200/80 dark:border-gray-700 hover:border-teal-400 dark:hover:border-teal-600 transition group/obj"
                                           title="Lihat riwayat objek ini">
                                            <span class="font-bold text-slate-800 dark:text-gray-200 group-hover/obj:text-teal-600 dark:group-hover/obj:text-teal-400">
                                                {{ $log->modelLabel() }}
                                            </span>
                                            <span class="text-[10px] font-mono text-slate-400 dark:text-gray-500">
                                                {{ class_basename($log->auditable_type) }}{{ $log->auditable_id !== null ? ' #'.$log->auditable_id : '' }}
                                            </span>
                                        </a>
                                    @else
                                        <span class="text-slate-400 dark:text-gray-500 text-[11px] font-medium">Sistem Global</span>
                                    @endif
                                </td>

                                {{-- Inspeksi --}}
                                <td class="py-3.5 px-4 align-top text-right whitespace-nowrap">
                                    <button type="button"
                                            @click="openInspector({{ $log->id }})"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 hover:border-teal-500 dark:hover:border-teal-500 text-slate-700 dark:text-gray-200 hover:text-teal-600 dark:hover:text-teal-400 font-bold text-xs shadow-2xs transition">
                                        <i class="fas fa-magnifying-glass text-[10px]"></i>
                                        <span>Inspeksi</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-14 text-center">
                                    <div class="flex flex-col items-center justify-center gap-2.5">
                                        <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 flex items-center justify-center">
                                            <i class="fas fa-shield-halved text-2xl text-slate-300 dark:text-gray-600"></i>
                                        </div>
                                        <p class="text-sm font-black text-slate-700 dark:text-gray-200">Tidak ada log audit yang cocok</p>
                                        <p class="text-xs text-slate-500 dark:text-gray-400 max-w-sm">
                                            Coba ubah rentang tanggal, preset, atau reset filter untuk melihat seluruh aktivitas sistem.
                                        </p>
                                        @if($hasActiveFilters)
                                            <a href="{{ route('admin.audit_trail') }}"
                                               class="mt-1 px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold transition">
                                                Reset Semua Filter
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card View (< md) --}}
            <div class="md:hidden divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($auditLogs as $log)
                    @php
                        $payload = $inspectorPayloads[$log->id] ?? null;
                        $sevKey = $log->severity ?: ($payload['severity'] ?? 'info');
                        $sevInfo = $severities[$sevKey] ?? $severities['info'];
                        $roleLabel = $log->user
                            ? ucwords(str_replace('_', ' ', (string) ($log->user->getPrimaryPortalRole() ?? $log->user->role ?? 'user')))
                            : null;
                    @endphp
                    <div class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full {{ $sevInfo['dot'] }}"></span>
                                    <span class="font-mono text-xs font-bold text-slate-900 dark:text-gray-100">{{ $log->created_at?->format('d/m/Y H:i:s') }}</span>
                                </div>
                                <div class="text-[11px] text-slate-400 dark:text-gray-500 mt-0.5 pl-3.5">
                                    {{ $log->ip_address ?: '-' }} • {{ $log->created_at?->locale('id')->diffForHumans() }}
                                </div>
                            </div>
                            @include('admin_kota.partials._audit-action-badge', ['action' => $log->action, 'compact' => true])
                        </div>

                        <p class="text-xs text-slate-700 dark:text-gray-300 leading-relaxed">
                            {{ $payload['summary'] ?? $log->action }}
                        </p>

                        <div class="p-3 rounded-xl bg-slate-50 dark:bg-gray-900/80 border border-gray-100 dark:border-gray-700/80 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                @if($log->user)
                                    <div class="text-xs font-bold text-slate-900 dark:text-gray-100 truncate">{{ $log->user->name }}</div>
                                    <div class="text-[11px] text-slate-500 dark:text-gray-400 truncate">{{ $log->user->email }} ({{ $roleLabel }})</div>
                                @else
                                    <div class="text-xs italic text-slate-400 dark:text-gray-500">System / Unauthenticated</div>
                                @endif
                            </div>
                            <button type="button"
                                    @click="openInspector({{ $log->id }})"
                                    class="shrink-0 px-3 py-1.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold transition">
                                Inspeksi
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center text-slate-500 dark:text-gray-400">
                        <i class="fas fa-shield-halved text-3xl text-slate-300 dark:text-gray-600 mb-3 block"></i>
                        <p class="text-sm font-bold">Belum ada log aktivitas yang cocok.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($auditLogs->hasPages())
                <div class="px-5 py-3.5 border-t border-gray-100 dark:border-gray-700 bg-slate-50/70 dark:bg-gray-900/60">
                    {{ $auditLogs->links() }}
                </div>
            @endif
        </div>

        {{-- Slide-Over Inspector Drawer --}}
        @include('admin_kota.partials._audit-inspector-drawer')
    </div>
</x-app-layout>
