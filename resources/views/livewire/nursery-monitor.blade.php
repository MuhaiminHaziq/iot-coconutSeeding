<div wire:poll.5s class="space-y-6">
    @php
        $device     = $device ?? null;
        $latestLog  = $latestLog ?? null;
        $recentLogs = $recentLogs ?? collect();
        $isOnline   = $isOnline ?? false;
        $chartData  = $chartData ?? ['labels' => [], 'moisture' => [], 'temp' => [], 'humidity' => []];

        $soil = $latestLog?->soil_moisture ?? 0.0;
        $temp = $latestLog?->temperature ?? 0.0;
        $hum  = $latestLog?->humidity ?? 0.0;

        $soilBadge = !$latestLog ? ['Awaiting Telemetry', 'bg-stone-500/10 text-stone-600 dark:text-stone-400 border-stone-400/25']
            : ($soil < 40 ? ['Dry Soil', 'bg-amber-500/15 text-amber-700 dark:text-amber-300 border-amber-500/30 dark:border-amber-400/25']
            : ($soil > 75 ? ['Saturated', 'bg-teal-500/15 text-teal-700 dark:text-teal-300 border-teal-500/30 dark:border-teal-400/25'] : ['Optimal', 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border-emerald-500/30 dark:border-emerald-400/25']));

        $tempBadge = !$latestLog ? ['Awaiting Telemetry', 'bg-stone-500/10 text-stone-600 dark:text-stone-400 border-stone-400/25']
            : ($temp < 24 ? ['Below Optimal', 'bg-teal-500/15 text-teal-700 dark:text-teal-300 border-teal-500/30 dark:border-teal-400/25']
            : ($temp > 32 ? ['High Heat', 'bg-rose-500/15 text-rose-700 dark:text-rose-300 border-rose-500/30 dark:border-rose-400/25'] : ['Optimal', 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border-emerald-500/30 dark:border-emerald-400/25']));

        $humBadge = !$latestLog ? ['Awaiting Telemetry', 'bg-stone-500/10 text-stone-600 dark:text-stone-400 border-stone-400/25']
            : ($hum < 55 ? ['Low Humidity', 'bg-amber-500/15 text-amber-700 dark:text-amber-300 border-amber-500/30 dark:border-amber-400/25']
            : ($hum > 85 ? ['High Humidity', 'bg-teal-500/15 text-teal-700 dark:text-teal-300 border-teal-500/30 dark:border-teal-400/25'] : ['Optimal', 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border-emerald-500/30 dark:border-emerald-400/25']));

        $roofOpen = $latestLog ? $latestLog->roof_e : ($device?->manual_roof_e ?? true);
    @endphp

    {{-- Unit Status Header Card --}}
    <div class="bg-white/85 dark:bg-[#0c1d14]/80 backdrop-blur-2xl rounded-[24px] border border-stone-200/90 dark:border-[#e8d8be]/[0.09] shadow-[0_12px_36px_-12px_rgba(68,51,34,0.08)] dark:shadow-[inset_0_1px_0_0_rgba(232,216,190,0.07),0_20px_50px_-15px_rgba(0,0,0,0.65)] p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 transition-colors duration-300">
        <div class="flex items-start sm:items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-b from-emerald-500/20 to-amber-600/10 border border-emerald-500/30 dark:border-emerald-400/25 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-emerald-700 dark:text-emerald-300" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21V10m-4 11h8M12 10c0-3.5-2.5-6-6.5-6.5M12 10c0-3.5 2.5-6 6.5-6.5M12 10c-2.5-1.5-5.5-1-8 1.5M12 10c2.5-1.5 5.5-1 8 1.5" />
                    <circle cx="10.2" cy="12.2" r="1.35" fill="currentColor" stroke="none" />
                    <circle cx="13.8" cy="12.2" r="1.35" fill="currentColor" stroke="none" />
                </svg>
            </div>

            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-lg sm:text-xl font-semibold tracking-tight text-stone-900 dark:text-stone-50">
                        {{ $device?->name ?? 'Nursery Unit 01' }}
                    </h2>

                    @if ($isOnline)
                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-medium bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 dark:border-emerald-400/25">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400 animate-pulse"></span>
                            ESP32 Online
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-medium bg-stone-500/10 text-stone-600 dark:text-stone-400 border border-stone-300 dark:border-[#e8d8be]/[0.1]">
                            <span class="w-1.5 h-1.5 rounded-full bg-stone-400 dark:bg-stone-500"></span>
                            ESP32 Offline
                        </span>
                    @endif
                </div>

                <p class="text-xs sm:text-sm text-stone-500 dark:text-stone-400 mt-1">
                    {{ $device?->location ?? 'SGG CN16 Farm, Selangor' }}
                    @if ($device?->last_seen_at)
                        <span class="text-stone-400 dark:text-stone-500">&bull; Synced {{ $device->last_seen_at->diffForHumans() }}</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="flex items-center gap-3 self-start md:self-center">
            <div class="px-4 py-2 rounded-2xl bg-[#f3ede0] dark:bg-[#07140d]/90 border border-stone-200/90 dark:border-[#e8d8be]/[0.1] flex items-center gap-2">
                <span class="text-[11px] uppercase tracking-wider font-medium text-stone-500">ML Regime</span>
                <span class="text-xs font-semibold {{ $latestLog ? 'text-amber-700 dark:text-amber-300' : 'text-stone-600 dark:text-stone-300' }}">
                    {{ $latestLog?->ml_regime ?? 'Standby' }}
                </span>
            </div>
        </div>
    </div>

    {{-- 4 Sensor KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        {{-- Soil Moisture --}}
        <div class="group bg-white/85 hover:bg-white dark:bg-[#0c1d14]/80 dark:hover:bg-[#10251a]/85 backdrop-blur-2xl rounded-[24px] border border-stone-200/90 hover:border-teal-500/40 dark:border-[#e8d8be]/[0.09] dark:hover:border-teal-400/30 shadow-[0_12px_32px_-12px_rgba(68,51,34,0.08)] dark:shadow-[inset_0_1px_0_0_rgba(232,216,190,0.07),0_18px_40px_-15px_rgba(0,0,0,0.6)] p-6 transition-all duration-300">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium tracking-wide text-stone-500 dark:text-stone-400">Soil Moisture</p>
                <span class="w-8 h-8 rounded-xl bg-teal-500/12 border border-teal-500/25 dark:border-teal-400/25 flex items-center justify-center text-teal-700 dark:text-teal-300">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a7.5 7.5 0 007.5-7.5c0-4.142-7.5-11.25-7.5-11.25S4.5 9.358 4.5 13.5A7.5 7.5 0 0012 21z" />
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight tabular-nums text-stone-900 dark:text-stone-50 mt-3">
                {{ number_format($soil, 1) }}<span class="text-lg font-normal text-stone-400 ml-0.5">%</span>
            </p>
            <span class="inline-block mt-3.5 px-2.5 py-0.5 rounded-lg border text-[11px] font-medium {{ $soilBadge[1] }}">
                {{ $soilBadge[0] }}
            </span>
        </div>

        {{-- Ambient Temperature --}}
        <div class="group bg-white/85 hover:bg-white dark:bg-[#0c1d14]/80 dark:hover:bg-[#10251a]/85 backdrop-blur-2xl rounded-[24px] border border-stone-200/90 hover:border-amber-500/40 dark:border-[#e8d8be]/[0.09] dark:hover:border-amber-400/30 shadow-[0_12px_32px_-12px_rgba(68,51,34,0.08)] dark:shadow-[inset_0_1px_0_0_rgba(232,216,190,0.07),0_18px_40px_-15px_rgba(0,0,0,0.6)] p-6 transition-all duration-300">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium tracking-wide text-stone-500 dark:text-stone-400">Ambient Temperature</p>
                <span class="w-8 h-8 rounded-xl bg-amber-500/12 border border-amber-500/25 dark:border-amber-400/25 flex items-center justify-center text-amber-700 dark:text-amber-300">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v10.5m0 0a3 3 0 100 6 3 3 0 000-6zm0-10.5a1.5 1.5 0 00-1.5 1.5v9.126a4.5 4.5 0 103 0V4.5A1.5 1.5 0 0012 3z" />
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight tabular-nums text-stone-900 dark:text-stone-50 mt-3">
                {{ number_format($temp, 1) }}<span class="text-lg font-normal text-stone-400 ml-0.5">°C</span>
            </p>
            <span class="inline-block mt-3.5 px-2.5 py-0.5 rounded-lg border text-[11px] font-medium {{ $tempBadge[1] }}">
                {{ $tempBadge[0] }}
            </span>
        </div>

        {{-- Air Humidity --}}
        <div class="group bg-white/85 hover:bg-white dark:bg-[#0c1d14]/80 dark:hover:bg-[#10251a]/85 backdrop-blur-2xl rounded-[24px] border border-stone-200/90 hover:border-emerald-500/40 dark:border-[#e8d8be]/[0.09] dark:hover:border-emerald-400/30 shadow-[0_12px_32px_-12px_rgba(68,51,34,0.08)] dark:shadow-[inset_0_1px_0_0_rgba(232,216,190,0.07),0_18px_40px_-15px_rgba(0,0,0,0.6)] p-6 transition-all duration-300">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium tracking-wide text-stone-500 dark:text-stone-400">Air Humidity</p>
                <span class="w-8 h-8 rounded-xl bg-emerald-500/12 border border-emerald-500/25 dark:border-emerald-400/25 flex items-center justify-center text-emerald-700 dark:text-emerald-300">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight tabular-nums text-stone-900 dark:text-stone-50 mt-3">
                {{ number_format($hum, 1) }}<span class="text-lg font-normal text-stone-400 ml-0.5">%</span>
            </p>
            <span class="inline-block mt-3.5 px-2.5 py-0.5 rounded-lg border text-[11px] font-medium {{ $humBadge[1] }}">
                {{ $humBadge[0] }}
            </span>
        </div>

        {{-- Rain Status --}}
        <div class="group bg-white/85 hover:bg-white dark:bg-[#0c1d14]/80 dark:hover:bg-[#10251a]/85 backdrop-blur-2xl rounded-[24px] border border-stone-200/90 hover:border-lime-600/40 dark:border-[#e8d8be]/[0.09] dark:hover:border-lime-400/30 shadow-[0_12px_32px_-12px_rgba(68,51,34,0.08)] dark:shadow-[inset_0_1px_0_0_rgba(232,216,190,0.07),0_18px_40px_-15px_rgba(0,0,0,0.6)] p-6 transition-all duration-300">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium tracking-wide text-stone-500 dark:text-stone-400">Rain Status</p>
                <span class="w-8 h-8 rounded-xl bg-lime-500/12 border border-lime-600/25 dark:border-lime-400/25 flex items-center justify-center text-lime-700 dark:text-lime-300">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z" />
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight text-stone-900 dark:text-stone-50 mt-3">
                @if (!$latestLog)
                    --
                @else
                    {{ $latestLog->rain_status === 1 ? 'Rain' : 'Clear' }}
                @endif
            </p>
            <span class="inline-block mt-3.5 px-2.5 py-0.5 rounded-lg border border-stone-200 dark:border-[#e8d8be]/[0.1] bg-[#f3ede0] dark:bg-[#e8d8be]/[0.05] text-[11px] font-medium text-stone-700 dark:text-stone-300">
                Roof {{ $roofOpen ? 'Open' : 'Closed' }}
            </span>
        </div>
    </div>

    {{-- Microclimate Trend Area Chart --}}
    <div class="bg-white/85 dark:bg-[#0c1d14]/80 backdrop-blur-2xl rounded-[24px] border border-stone-200/90 dark:border-[#e8d8be]/[0.09] shadow-[0_12px_36px_-12px_rgba(68,51,34,0.08)] dark:shadow-[inset_0_1px_0_0_rgba(232,216,190,0.07),0_20px_50px_-15px_rgba(0,0,0,0.65)] overflow-hidden transition-colors duration-300"
         wire:ignore
         x-data="{
            hasData: {{ count($chartData['labels']) > 0 ? 'true' : 'false' }},
            activeMetric: 'all',
            getThemePalette(isDark) {
                return isDark ? {
                    legend: '#a8a29e',
                    tick: '#78716c',
                    grid: 'rgba(232, 216, 190, 0.06)',
                    crosshair: 'rgba(232, 216, 190, 0.22)',
                    tooltipBg: 'rgba(7, 20, 13, 0.95)',
                    tooltipTitle: '#fafaf9',
                    tooltipBody: '#d6d3d1',
                    tooltipBorder: 'rgba(232, 216, 190, 0.15)',
                    pointBorder: '#0c1d14'
                } : {
                    legend: '#57534e',
                    tick: '#78716c',
                    grid: 'rgba(68, 51, 34, 0.07)',
                    crosshair: 'rgba(68, 51, 34, 0.2)',
                    tooltipBg: 'rgba(255, 253, 249, 0.96)',
                    tooltipTitle: '#1c1917',
                    tooltipBody: '#44403c',
                    tooltipBorder: 'rgba(214, 211, 209, 0.9)',
                    pointBorder: '#ffffff'
                };
            },
            initChart(data) {
                const canvas = this.$refs.canvas;
                const ctx = canvas.getContext('2d');
                const isDark = document.documentElement.classList.contains('dark');
                const palette = this.getThemePalette(isDark);
                this.$el._crosshairColor = palette.crosshair;

                const makeAreaGradient = (topColor, midColor, bottomColor) => (context) => {
                    const { ctx: c, chartArea } = context.chart;
                    if (!chartArea) return midColor;
                    const g = c.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                    g.addColorStop(0, topColor);
                    g.addColorStop(0.65, midColor);
                    g.addColorStop(1, bottomColor);
                    return g;
                };

                const hostEl = this.$el;
                const verticalCrosshairPlugin = {
                    id: 'verticalCrosshair',
                    afterDatasetsDraw(chart) {
                        const active = chart.tooltip?.getActiveElements?.();
                        if (!active || !active.length) return;
                        const { ctx: c, chartArea } = chart;
                        const x = active[0].element.x;
                        c.save();
                        c.beginPath();
                        c.moveTo(x, chartArea.top);
                        c.lineTo(x, chartArea.bottom);
                        c.lineWidth = 1;
                        c.strokeStyle = hostEl._crosshairColor || 'rgba(232, 216, 190, 0.22)';
                        c.stroke();
                        c.restore();
                    }
                };

                this.$el._chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [
                            {
                                key: 'moisture',
                                label: 'Soil Moisture',
                                unit: '%',
                                data: data.moisture,
                                borderColor: '#14b8a6',
                                backgroundColor: makeAreaGradient(
                                    'rgba(20, 184, 166, 0.38)',
                                    'rgba(20, 184, 166, 0.12)',
                                    'rgba(20, 184, 166, 0.0)'
                                ),
                                borderWidth: 2,
                                fill: true,
                                tension: 0.45,
                                cubicInterpolationMode: 'monotone',
                                pointRadius: 0,
                                pointHoverRadius: 5,
                                pointHoverBackgroundColor: '#14b8a6',
                                pointHoverBorderColor: palette.pointBorder,
                                pointHoverBorderWidth: 2
                            },
                            {
                                key: 'humidity',
                                label: 'Air Humidity',
                                unit: '%',
                                data: data.humidity,
                                borderColor: '#10b981',
                                backgroundColor: makeAreaGradient(
                                    'rgba(16, 185, 129, 0.36)',
                                    'rgba(16, 185, 129, 0.11)',
                                    'rgba(16, 185, 129, 0.0)'
                                ),
                                borderWidth: 2,
                                fill: true,
                                tension: 0.45,
                                cubicInterpolationMode: 'monotone',
                                pointRadius: 0,
                                pointHoverRadius: 5,
                                pointHoverBackgroundColor: '#10b981',
                                pointHoverBorderColor: palette.pointBorder,
                                pointHoverBorderWidth: 2
                            },
                            {
                                key: 'temp',
                                label: 'Temperature',
                                unit: '°C',
                                data: data.temp,
                                borderColor: '#d97706',
                                backgroundColor: makeAreaGradient(
                                    'rgba(245, 158, 11, 0.32)',
                                    'rgba(217, 119, 6, 0.09)',
                                    'rgba(217, 119, 6, 0.0)'
                                ),
                                borderWidth: 2,
                                fill: true,
                                tension: 0.45,
                                cubicInterpolationMode: 'monotone',
                                pointRadius: 0,
                                pointHoverRadius: 5,
                                pointHoverBackgroundColor: '#f59e0b',
                                pointHoverBorderColor: palette.pointBorder,
                                pointHoverBorderWidth: 2
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: palette.legend,
                                    usePointStyle: true,
                                    pointStyle: 'rectRounded',
                                    boxWidth: 9,
                                    boxHeight: 9,
                                    padding: 20,
                                    font: { size: 12, weight: '500' }
                                }
                            },
                            tooltip: {
                                backgroundColor: palette.tooltipBg,
                                titleColor: palette.tooltipTitle,
                                bodyColor: palette.tooltipBody,
                                borderColor: palette.tooltipBorder,
                                borderWidth: 1,
                                padding: 12,
                                cornerRadius: 12,
                                usePointStyle: true,
                                boxPadding: 6,
                                titleMarginBottom: 8,
                                callbacks: {
                                    label: (context) => {
                                        const val = context.parsed.y;
                                        const unit = context.dataset.unit || '';
                                        return ' ' + context.dataset.label + ': ' + Number(val).toFixed(1) + unit;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                border: { display: false },
                                grid: { display: false },
                                ticks: {
                                    color: palette.tick,
                                    font: { size: 11 },
                                    maxRotation: 0,
                                    autoSkip: true,
                                    maxTicksLimit: 8,
                                    padding: 8
                                }
                            },
                            y: {
                                beginAtZero: true,
                                max: 100,
                                border: { display: false },
                                grid: {
                                    color: palette.grid,
                                    drawTicks: false
                                },
                                ticks: {
                                    color: palette.tick,
                                    font: { size: 11 },
                                    stepSize: 25,
                                    padding: 10
                                }
                            }
                        }
                    },
                    plugins: [verticalCrosshairPlugin]
                });
            },
            updateTheme(isDark) {
                const chart = this.$el._chart;
                if (!chart) return;
                const palette = this.getThemePalette(isDark);
                this.$el._crosshairColor = palette.crosshair;

                chart.options.plugins.legend.labels.color = palette.legend;
                chart.options.plugins.tooltip.backgroundColor = palette.tooltipBg;
                chart.options.plugins.tooltip.titleColor = palette.tooltipTitle;
                chart.options.plugins.tooltip.bodyColor = palette.tooltipBody;
                chart.options.plugins.tooltip.borderColor = palette.tooltipBorder;
                chart.options.scales.x.ticks.color = palette.tick;
                chart.options.scales.y.ticks.color = palette.tick;
                chart.options.scales.y.grid.color = palette.grid;

                chart.data.datasets.forEach((ds) => {
                    ds.pointHoverBorderColor = palette.pointBorder;
                });

                chart.update('none');
            },
            applyFilter() {
                const chart = this.$el._chart;
                if (!chart) return;
                chart.data.datasets.forEach((ds) => {
                    ds.hidden = this.activeMetric !== 'all' && ds.key !== this.activeMetric;
                });
                chart.update();
            },
            updateChart(data) {
                if (!data) return;
                this.hasData = data.labels && data.labels.length > 0;
                const chart = this.$el._chart;
                if (!chart) return;
                chart.data.labels = data.labels;
                chart.data.datasets[0].data = data.moisture;
                chart.data.datasets[1].data = data.humidity;
                chart.data.datasets[2].data = data.temp;
                this.applyFilter();
            }
         }"
         x-init="initChart(@js($chartData))"
         x-on:chart-updated.window="updateChart($event.detail.chartData ?? $event.detail[0]?.chartData)"
         x-on:theme-changed.window="updateTheme($event.detail.isDark)">

        {{-- Header Bar with Interactive Filter --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-6 py-5 border-b border-stone-200/80 dark:border-[#e8d8be]/[0.09]">
            <div>
                <h3 class="text-base font-semibold text-stone-900 dark:text-stone-50">Microclimate Trend</h3>
                <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Showing real-time nursery telemetry (Last 10 Readings)</p>
            </div>

            <div class="flex items-center gap-2 self-start sm:self-center">
                <select x-model="activeMetric"
                        @change="applyFilter()"
                        aria-label="Filter telemetry metric"
                        class="text-xs font-medium text-stone-700 dark:text-stone-200 bg-[#f3ede0] hover:bg-[#ebe3d2] dark:bg-[#07140d]/90 dark:hover:bg-[#0b1f14] border border-stone-300/80 dark:border-[#e8d8be]/[0.12] rounded-xl px-3.5 py-2 pr-8 focus:outline-none focus:border-emerald-500 dark:focus:border-emerald-400/50 focus:ring-2 focus:ring-emerald-500/20 transition cursor-pointer">
                    <option value="all">All Sensors</option>
                    <option value="moisture">Soil Moisture (%)</option>
                    <option value="humidity">Air Humidity (%)</option>
                    <option value="temp">Temperature (°C)</option>
                </select>
            </div>
        </div>

        {{-- Area Chart Canvas --}}
        <div class="p-6">
            <div class="relative h-72">
                <canvas x-ref="canvas"></canvas>

                <div x-show="!hasData"
                     class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                    <div class="px-4 py-2 rounded-full bg-[#f3ede0]/95 dark:bg-[#07140d]/90 border border-stone-300/80 dark:border-[#e8d8be]/[0.1] text-xs text-stone-600 dark:text-stone-400">
                        Awaiting incoming telemetry from ESP32 to plot area chart
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Telemetry Table --}}
    <div class="bg-white/85 dark:bg-[#0c1d14]/80 backdrop-blur-2xl rounded-[24px] border border-stone-200/90 dark:border-[#e8d8be]/[0.09] shadow-[0_12px_36px_-12px_rgba(68,51,34,0.08)] dark:shadow-[inset_0_1px_0_0_rgba(232,216,190,0.07),0_20px_50px_-15px_rgba(0,0,0,0.65)] p-6 transition-colors duration-300">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-semibold text-stone-900 dark:text-stone-50">Recent Telemetry &amp; ML Outputs</h3>
                <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Historical sensor packets and Decision Tree classifications</p>
            </div>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-stone-200/90 dark:border-[#e8d8be]/[0.08] bg-[#faf7f0]/80 dark:bg-[#07140d]/65">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-200/90 dark:border-[#e8d8be]/[0.09] bg-[#f3ede0]/80 dark:bg-[#e8d8be]/[0.03] text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">
                        <th class="py-3.5 px-4">Time</th>
                        <th class="py-3.5 px-4">Soil</th>
                        <th class="py-3.5 px-4">Temp</th>
                        <th class="py-3.5 px-4">Humidity</th>
                        <th class="py-3.5 px-4">Rain</th>
                        <th class="py-3.5 px-4">ML Regime</th>
                        <th class="py-3.5 px-4">Actuators (A/B/C/D/E)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/70 dark:divide-[#e8d8be]/[0.06] text-sm">
                    @if ($recentLogs->isEmpty())
                        <tr>
                            <td colspan="7" class="py-10 px-4 text-center text-sm text-stone-500">
                                No sensor readings recorded yet. Waiting for ESP32 telemetry...
                            </td>
                        </tr>
                    @else
                        @foreach ($recentLogs as $log)
                            <tr class="hover:bg-stone-200/40 dark:hover:bg-[#e8d8be]/[0.03] transition">
                                <td class="py-3.5 px-4 text-stone-500 dark:text-stone-400 tabular-nums">{{ $log->created_at->format('H:i:s') }}</td>
                                <td class="py-3.5 px-4 font-semibold text-stone-900 dark:text-stone-100 tabular-nums">{{ number_format($log->soil_moisture, 1) }}%</td>
                                <td class="py-3.5 px-4 font-semibold text-stone-900 dark:text-stone-100 tabular-nums">{{ number_format($log->temperature, 1) }}°C</td>
                                <td class="py-3.5 px-4 font-semibold text-stone-900 dark:text-stone-100 tabular-nums">{{ number_format($log->humidity, 1) }}%</td>
                                <td class="py-3.5 px-4 text-stone-700 dark:text-stone-300">{{ $log->rain_status === 1 ? 'Rain' : 'Clear' }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-0.5 rounded-lg text-xs font-medium bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 dark:border-emerald-400/25">
                                        {{ $log->ml_regime }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-xs text-stone-600 dark:text-stone-400">
                                    {{ (int) $log->pump_a }} /
                                    {{ (int) $log->mist_b }} /
                                    {{ (int) $log->fan_c }} /
                                    {{ (int) $log->lamp_d }} /
                                    {{ $log->roof_e ? 'Open' : 'Closed' }}
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>