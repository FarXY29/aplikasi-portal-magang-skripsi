{{-- Right-Hand Slide-Over Inspector Drawer --}}
<div x-show="drawerOpen"
     x-cloak
     class="fixed inset-0 z-50 overflow-hidden"
     role="dialog"
     aria-modal="true"
     aria-labelledby="audit-drawer-title">

    {{-- Backdrop --}}
    <div x-show="drawerOpen"
         x-transition:enter="ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="closeInspector()"
         class="fixed inset-0 bg-slate-900/60 dark:bg-black/70 backdrop-blur-[2px]"></div>

    {{-- Drawer Panel --}}
    <div class="fixed inset-y-0 right-0 flex max-w-full pl-8 sm:pl-14 pointer-events-none">
        <div x-show="drawerOpen"
             x-transition:enter="transform transition ease-out duration-250"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transform transition ease-in duration-200"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full"
             class="pointer-events-auto w-screen max-w-xl bg-white dark:bg-gray-900 shadow-2xl border-l border-gray-200 dark:border-gray-800 flex flex-col h-full">

            {{-- Severity Accent Bar --}}
            <div class="h-1.5 w-full shrink-0"
                 :class="{
                     'bg-rose-500': selectedLog?.severity === 'critical',
                     'bg-amber-500': selectedLog?.severity === 'warning',
                     'bg-teal-500': !selectedLog || selectedLog?.severity === 'info'
                 }"></div>

            {{-- Header --}}
            <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-800 flex items-start justify-between gap-3 shrink-0 bg-slate-50/70 dark:bg-gray-900">
                <div class="min-w-0 space-y-1.5">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider border"
                              :class="selectedLog?.severity_badge_class"
                              x-text="selectedLog?.severity_label"></span>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 dark:bg-gray-800 text-slate-600 dark:text-gray-300 border border-slate-200 dark:border-gray-700">
                            <i :class="selectedLog?.category_icon" class="text-[9px]"></i>
                            <span x-text="selectedLog?.category_label"></span>
                        </span>
                        <span class="text-[10px] font-mono font-bold text-slate-400 dark:text-gray-500"
                              x-text="selectedLog ? ('#' + selectedLog.id) : ''"></span>
                    </div>
                    <h2 id="audit-drawer-title" class="text-base font-black text-slate-900 dark:text-gray-100 leading-snug"
                        x-text="selectedLog?.action_label || 'Detail Peristiwa Audit'"></h2>
                    <p class="text-xs text-slate-600 dark:text-gray-400 leading-relaxed"
                       x-text="selectedLog?.summary"></p>
                    <div class="flex items-center gap-2 text-[11px] text-slate-500 dark:text-gray-400 pt-0.5">
                        <span class="font-mono font-semibold" x-text="selectedLog?.created_at"></span>
                        <span>•</span>
                        <span x-text="selectedLog?.created_relative"></span>
                        <span>•</span>
                        <code class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-gray-800 text-[10px] font-mono text-slate-600 dark:text-gray-300" x-text="selectedLog?.action"></code>
                    </div>
                </div>
                <button type="button"
                        @click="closeInspector()"
                        class="p-2 rounded-xl text-slate-400 hover:text-slate-700 dark:hover:text-gray-200 hover:bg-slate-200/70 dark:hover:bg-gray-800 transition shrink-0"
                        aria-label="Tutup panel inspeksi">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>

            {{-- Scrollable Body --}}
            <div class="flex-1 overflow-y-auto p-5 space-y-5">

                {{-- Actor & Target Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    {{-- Actor --}}
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-gray-800/70 border border-gray-100 dark:border-gray-700/80 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-gray-500">Aktor</span>
                            <template x-if="selectedLog?.actor?.pivot_url">
                                <a :href="selectedLog.actor.pivot_url"
                                   class="text-[10px] font-bold text-teal-600 dark:text-teal-400 hover:underline flex items-center gap-1">
                                    <i class="fas fa-filter text-[9px]"></i> Filter Aktor
                                </a>
                            </template>
                        </div>
                        <template x-if="selectedLog?.actor">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-950/60 border border-teal-200/70 dark:border-teal-800/60 text-teal-700 dark:text-teal-300 font-black text-xs flex items-center justify-center shrink-0"
                                     x-text="selectedLog.actor.initial"></div>
                                <div class="min-w-0">
                                    <div class="text-xs font-bold text-slate-900 dark:text-gray-100 truncate" x-text="selectedLog.actor.name"></div>
                                    <div class="text-[11px] text-slate-500 dark:text-gray-400 truncate" x-text="selectedLog.actor.email"></div>
                                    <div class="text-[10px] font-semibold text-teal-700 dark:text-teal-400 mt-0.5" x-text="selectedLog.actor.role"></div>
                                </div>
                            </div>
                        </template>
                        <template x-if="!selectedLog?.actor">
                            <div class="text-xs font-semibold text-slate-500 dark:text-gray-400 italic py-1">
                                <i class="fas fa-robot mr-1.5 text-slate-400"></i> System / Unauthenticated
                            </div>
                        </template>
                    </div>

                    {{-- Target Object --}}
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-gray-800/70 border border-gray-100 dark:border-gray-700/80 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-gray-500">Objek Target</span>
                            <template x-if="selectedLog?.target?.pivot_url">
                                <a :href="selectedLog.target.pivot_url"
                                   class="text-[10px] font-bold text-teal-600 dark:text-teal-400 hover:underline flex items-center gap-1">
                                    <i class="fas fa-clock-rotate-left text-[9px]"></i> Riwayat Objek
                                </a>
                            </template>
                        </div>
                        <template x-if="selectedLog?.target">
                            <div class="space-y-1">
                                <div class="text-xs font-bold text-slate-900 dark:text-gray-100" x-text="selectedLog.target.label"></div>
                                <div class="text-[11px] font-mono text-slate-500 dark:text-gray-400">
                                    <span x-text="selectedLog.target.short_type"></span>
                                    <span x-show="selectedLog.target.id !== null" x-text="' #' + selectedLog.target.id"></span>
                                </div>
                            </div>
                        </template>
                        <template x-if="!selectedLog?.target">
                            <div class="text-xs font-semibold text-slate-500 dark:text-gray-400 italic py-1">
                                <i class="fas fa-globe mr-1.5 text-slate-400"></i> Operasi Global / Sistem
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Network & Client Context --}}
                <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-gray-800/70 border border-gray-100 dark:border-gray-700/80 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-gray-500">Jaringan &amp; Perangkat</span>
                        <template x-if="selectedLog?.ip_pivot_url">
                            <a :href="selectedLog.ip_pivot_url"
                               class="text-[10px] font-bold text-teal-600 dark:text-teal-400 hover:underline flex items-center gap-1">
                                <i class="fas fa-network-wired text-[9px]"></i> Filter IP Ini
                            </a>
                        </template>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div>
                            <div class="text-[10px] font-semibold text-slate-400 dark:text-gray-500">IP Address</div>
                            <div class="font-mono font-bold text-slate-800 dark:text-gray-200 mt-0.5" x-text="selectedLog?.ip_address || '-'"></div>
                        </div>
                        <div>
                            <div class="text-[10px] font-semibold text-slate-400 dark:text-gray-500">Perangkat</div>
                            <div class="font-semibold text-slate-800 dark:text-gray-200 mt-0.5 flex items-center gap-1.5">
                                <i :class="selectedLog?.device?.icon" class="text-teal-600 dark:text-teal-400 text-[11px]"></i>
                                <span x-text="selectedLog?.device ? (selectedLog.device.browser + ' • ' + selectedLog.device.os) : '-'"></span>
                            </div>
                        </div>
                    </div>
                    <div class="pt-2 border-t border-gray-200/70 dark:border-gray-700/70">
                        <div class="text-[10px] font-semibold text-slate-400 dark:text-gray-500 mb-0.5">User-Agent</div>
                        <p class="text-[11px] font-mono text-slate-500 dark:text-gray-400 break-all leading-relaxed" x-text="selectedLog?.device?.raw || '-'"></p>
                    </div>
                </div>

                {{-- Visual Before -> After Diff Table --}}
                <template x-if="selectedLog?.changes && selectedLog.changes.length > 0">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-black uppercase tracking-wider text-slate-700 dark:text-gray-200 flex items-center gap-1.5">
                                <i class="fas fa-code-compare text-teal-600 dark:text-teal-400"></i>
                                Perubahan Data (Before → After)
                            </h3>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-teal-50 dark:bg-teal-950/50 text-teal-700 dark:text-teal-300"
                                  x-text="selectedLog.changes.length + ' kolom'"></span>
                        </div>
                        <div class="rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead class="bg-slate-50 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                                    <tr>
                                        <th class="py-2 px-3 text-[10px] font-black uppercase text-slate-500 dark:text-gray-400">Field</th>
                                        <th class="py-2 px-3 text-[10px] font-black uppercase text-rose-600 dark:text-rose-400">Sebelum</th>
                                        <th class="py-2 px-3 text-[10px] font-black uppercase text-emerald-600 dark:text-emerald-400">Sesudah</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800 bg-white dark:bg-gray-900">
                                    <template x-for="change in selectedLog.changes" :key="change.field">
                                        <tr>
                                            <td class="py-2.5 px-3 font-bold text-slate-700 dark:text-gray-200 align-top">
                                                <div x-text="change.label"></div>
                                                <div class="text-[10px] font-mono text-slate-400" x-text="change.field"></div>
                                            </td>
                                            <td class="py-2.5 px-3 align-top">
                                                <span class="inline-block px-2 py-0.5 rounded-md bg-rose-50 dark:bg-rose-950/50 text-rose-700 dark:text-rose-300 font-mono text-[11px] break-all"
                                                      x-text="change.old"></span>
                                            </td>
                                            <td class="py-2.5 px-3 align-top">
                                                <span class="inline-block px-2 py-0.5 rounded-md bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 font-mono text-[11px] break-all"
                                                      x-text="change.new"></span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </template>

                {{-- Structured Metadata Key-Value Details --}}
                <template x-if="selectedLog?.details && selectedLog.details.length > 0">
                    <div class="space-y-2">
                        <h3 class="text-xs font-black uppercase tracking-wider text-slate-700 dark:text-gray-200 flex items-center gap-1.5">
                            <i class="fas fa-list-ul text-teal-600 dark:text-teal-400"></i>
                            Detail Konteks Tambahan
                        </h3>
                        <div class="rounded-2xl border border-gray-200 dark:border-gray-700 divide-y divide-gray-100 dark:divide-gray-800 bg-white dark:bg-gray-900 overflow-hidden">
                            <template x-for="item in selectedLog.details" :key="item.key">
                                <div class="px-3.5 py-2.5 flex flex-col sm:flex-row sm:items-start justify-between gap-1 sm:gap-4 text-xs">
                                    <span class="font-bold text-slate-500 dark:text-gray-400 shrink-0" x-text="item.label"></span>
                                    <span class="font-mono text-slate-800 dark:text-gray-200 sm:text-right break-all" x-text="item.value"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- Empty Metadata Notice --}}
                <template x-if="(!selectedLog?.changes || selectedLog.changes.length === 0) && (!selectedLog?.details || selectedLog.details.length === 0)">
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-gray-800/50 border border-dashed border-gray-200 dark:border-gray-700 text-center text-xs text-slate-500 dark:text-gray-400">
                        Tidak ada metadata tambahan untuk peristiwa ini.
                    </div>
                </template>

                {{-- Collapsible Raw JSON --}}
                <div class="rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="px-3.5 py-2.5 bg-slate-50 dark:bg-gray-800/80 flex items-center justify-between gap-2">
                        <button type="button"
                                @click="showRawJson = !showRawJson"
                                class="flex items-center gap-2 text-xs font-bold text-slate-600 dark:text-gray-300 hover:text-teal-600 dark:hover:text-teal-400">
                            <i class="fas fa-code text-[11px]"></i>
                            <span>Payload JSON Mentah</span>
                            <i class="fas fa-chevron-down text-[10px] transition-transform" :class="showRawJson ? 'rotate-180' : ''"></i>
                        </button>
                        <button type="button"
                                @click="copyJson()"
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-slate-600 dark:text-gray-300 hover:border-teal-500 hover:text-teal-600 dark:hover:text-teal-400 transition">
                            <i class="fas" :class="copied ? 'fa-check text-emerald-500' : 'fa-copy'"></i>
                            <span x-text="copied ? 'Tersalin!' : 'Salin JSON'"></span>
                        </button>
                    </div>
                    <div x-show="showRawJson" x-transition.opacity class="p-3.5 bg-slate-950 text-slate-100">
                        <pre class="text-[11px] leading-relaxed whitespace-pre-wrap break-words overflow-auto max-h-72 font-mono"
                             role="region"
                             aria-label="Payload JSON mentah audit"
                             x-text="selectedLog ? JSON.stringify(selectedLog.raw_metadata || {}, null, 2) : '{}'"></pre>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="px-5 py-3.5 border-t border-gray-100 dark:border-gray-800 bg-slate-50 dark:bg-gray-900/90 flex items-center justify-between gap-3 shrink-0">
                <span class="text-[11px] text-slate-400 dark:text-gray-500">
                    <i class="fas fa-lock mr-1"></i> Catatan bersifat append-only (tidak dapat diubah)
                </span>
                <button type="button"
                        @click="closeInspector()"
                        class="px-4 py-2 rounded-xl bg-slate-800 dark:bg-gray-700 hover:bg-slate-700 dark:hover:bg-gray-600 text-white text-xs font-bold transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
