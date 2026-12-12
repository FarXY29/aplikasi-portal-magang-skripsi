@include('admin_kota.laporan.partials._chart-loader')

<div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-xs overflow-hidden"
     x-data="{
         chartOpen: localStorage.getItem('auditTrendOpen') !== 'false',
         toggleChart() {
             this.chartOpen = !this.chartOpen;
             localStorage.setItem('auditTrendOpen', this.chartOpen ? 'true' : 'false');
             if (this.chartOpen && window.initAuditTrendChart) {
                 this.$nextTick(() => window.initAuditTrendChart());
             }
         }
     }">
    <div class="px-5 py-3.5 flex items-center justify-between gap-3 border-b border-gray-100 dark:border-gray-700/80">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-8 h-8 rounded-xl bg-teal-50 dark:bg-teal-950/50 border border-teal-200/70 dark:border-teal-800/60 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0">
                <i class="fas fa-chart-column text-xs"></i>
            </div>
            <div class="min-w-0">
                <h2 class="text-xs sm:text-sm font-black text-slate-900 dark:text-gray-100 leading-tight truncate">
                    Tren Aktivitas &amp; Keparahan 7 Hari Terakhir
                </h2>
                <p class="text-[11px] font-medium text-slate-500 dark:text-gray-400">
                    Total <span class="font-mono font-bold text-slate-700 dark:text-gray-200">{{ number_format($trend['total_7d']) }}</span> peristiwa terekam dalam 7 hari terakhir
                </p>
            </div>
        </div>
        <button type="button"
                @click="toggleChart()"
                :aria-expanded="chartOpen.toString()"
                aria-controls="audit-trend-panel"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold bg-slate-100 dark:bg-gray-900 text-slate-600 dark:text-gray-300 hover:bg-slate-200 dark:hover:bg-gray-700 transition">
            <span x-text="chartOpen ? 'Sembunyikan' : 'Tampilkan Grafik'"></span>
            <i class="fas fa-chevron-down text-[10px] transition-transform duration-200" :class="chartOpen ? 'rotate-180' : ''"></i>
        </button>
    </div>

    <div id="audit-trend-panel" x-show="chartOpen" x-transition.opacity class="p-4 sm:p-5">
        <div class="h-44 sm:h-48 w-full relative">
            <canvas id="chart-audit-7d-trend"
                    data-trend="{{ json_encode($trend) }}"
                    aria-label="Grafik tren audit trail 7 hari terakhir"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    window.initAuditTrendChart = function () {
        if (!window.ReportCharts) return;
        const canvas = document.getElementById('chart-audit-7d-trend');
        if (!canvas || canvas.offsetParent === null) return;

        let trendData = { labels: [], info: [], warning: [], critical: [] };
        try {
            trendData = JSON.parse(canvas.dataset.trend || '{}');
        } catch (e) {
            return;
        }

        window.ReportCharts.render('chart-audit-7d-trend', function (p, isDark) {
            return {
                type: 'bar',
                data: {
                    labels: trendData.labels,
                    datasets: [
                        {
                            label: 'Info',
                            data: trendData.info,
                            backgroundColor: isDark ? 'rgba(20, 184, 166, 0.72)' : 'rgba(13, 148, 136, 0.78)',
                            borderRadius: 5,
                            maxBarThickness: 32,
                        },
                        {
                            label: 'Peringatan',
                            data: trendData.warning,
                            backgroundColor: isDark ? 'rgba(245, 158, 11, 0.82)' : 'rgba(245, 158, 11, 0.88)',
                            borderRadius: 5,
                            maxBarThickness: 32,
                        },
                        {
                            label: 'Kritis',
                            data: trendData.critical,
                            backgroundColor: isDark ? 'rgba(244, 63, 94, 0.85)' : 'rgba(225, 29, 72, 0.90)',
                            borderRadius: 5,
                            maxBarThickness: 32,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    scales: {
                        x: {
                            stacked: true,
                            grid: { display: false },
                            ticks: { color: p.ticks, font: { size: 11, weight: '600' } }
                        },
                        y: {
                            stacked: true,
                            beginAtZero: true,
                            grid: { color: p.grid },
                            ticks: {
                                color: p.ticks,
                                precision: 0,
                                font: { size: 10, weight: '600' }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: {
                                color: p.legend,
                                usePointStyle: true,
                                boxWidth: 8,
                                boxHeight: 8,
                                padding: 14,
                                font: { size: 11, weight: 'bold' }
                            }
                        },
                        tooltip: window.ReportCharts.tooltip(p)
                    }
                }
            };
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', window.initAuditTrendChart);
    } else {
        window.initAuditTrendChart();
    }
    document.addEventListener('turbo:load', window.initAuditTrendChart);
})();
</script>
@endpush
