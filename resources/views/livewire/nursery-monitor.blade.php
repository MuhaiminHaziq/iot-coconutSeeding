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

        $soilBadge = !$latestLog ? ['Awaiting Telemetry', 'bg-slate-400/10 text-slate-400 border-slate-400/20']
            : ($soil < 40 ? ['Dry Soil', 'bg-amber-400/15 text-amber-300 border-amber-400/25']
            : ($soil > 75 ? ['Saturated', 'bg-sky-400/15 text-sky-300 border-sky-400/25'] : ['Optimal', 'bg-emerald-400/15 text-emerald-300 border-emerald-400/25']));

        $tempBadge = !$latestLog ? ['Awaiting Telemetry', 'bg-slate-400/10 text-slate-400 border-slate-400/20']
            : ($temp < 24 ? ['Below Optimal', 'bg-sky-400/15 text-sky-300 border-sky-400/25']
            : ($temp > 32 ? ['High Heat', 'bg-rose-400/15 text-rose-300 border-rose-400/25'] : ['Optimal', 'bg-emerald-400/15 text-emerald-300 border-emerald-400/25']));

        $humBadge = !$latestLog ? ['Awaiting Telemetry', 'bg-slate-400/10 text-slate-400 border-slate-400/20']
            : ($hum < 55 ? ['Low Humidity', 'bg-amber-400/15 text-amber-300 border-amber-400/25']
            : ($hum > 85 ? ['High Humidity', 'bg-sky-400/15 text-sky-300 border-sky-400/25'] : ['Optimal', 'bg-emerald-400/15 text-emerald-300 border-emerald-400/25']));

        $roofOpen = $latestLog ? $latestLog->roof_e : ($device?->manual_roof_e ?? true);
    @endphp

    {{-- Unit Status Header Card --}}
    <div class="bg-[#0b162c]/80 backdrop-blur-2xl rounded-[24px] border border-white/[0.08] shadow-[inset_0_1px_0_0_rgba(255,255,255,0.06),0_20px_50px_-15px_rgba(0,0,0,0.65)] p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-start sm:items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-b from-blue-500/20 to-blue-600/5 border border-blue-400/20 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-sky-400" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25z" />
                </svg>
            </div>

            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-lg sm:text-xl font-semibold tracking-tight text-white">
                        {{ $device?->name ?? 'Nursery Unit 01' }}
                    </h2>

                    @if ($isOnline)
                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-medium bg-emerald-400/15 text-emerald-300 border border-emerald-400/25">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            ESP32 Online
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-medium bg-slate-400/10 text-slate-400 border border-white/[0.08]">
                            <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>
                            ESP32 Offline
                        </span>
                    @endif
                </div>

                <p class="text-xs sm:text-sm text-slate-400 mt-1">
                    {{ $device?->location ?? 'SGG CN16 Farm, Selangor' }}
                    @if ($device?->last_seen_at)
                        <span class="text-slate-500">&bull; Synced {{ $device->last_seen_at->diffForHumans() }}</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="flex items-center gap-3 self-start md:self-center">
            <div class="px-4 py-2 rounded-2xl bg-[#070f20]/90 border border-white/[0.08] flex items-center gap-2">
                <span class="text-[11px] uppercase tracking-wider font-medium text-slate-500">ML Regime</span>
                <span class="text-xs font-semibold {{ $latestLog ? 'text-sky-300' : 'text-slate-300' }}">
                    {{ $latestLog?->ml_regime ?? 'Standby' }}
                </span>
            </div>
        </div>
    </div>

    {{-- 4 Sensor KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        {{-- Soil Moisture --}}
        <div class="group bg-[#0b162c]/80 hover:bg-[#0e1c36]/85 backdrop-blur-2xl rounded-[24px] border border-white/[0.08] hover:border-sky-400/25 shadow-[inset_0_1px_0_0_rgba(255,255,255,0.06),0_18px_40px_-15px_rgba(0,0,0,0.6)] p-6 transition-all duration-300">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium tracking-wide text-slate-400">Soil Moisture</p>
                <span class="w-8 h-8 rounded-xl bg-sky-500/10 border border-sky-400/20 flex items-center justify-center text-sky-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a7.5 7.5 0 007.5-7.5c0-4.142-7.5-11.25-7.5-11.25S4.5 9.358 4.5 13.5A7.5 7.5 0 0012 21z" />
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight tabular-nums text-white mt-3">
                {{ number_format($soil, 1) }}<span class="text-lg font-normal text-slate-400 ml-0.5">%</span>
            </p>
            <span class="inline-block mt-3.5 px-2.5 py-0.5 rounded-lg border text-[11px] font-medium {{ $soilBadge[1] }}">
                {{ $soilBadge[0] }}
            </span>
        </div>

        {{-- Ambient Temperature --}}
        <div class="group bg-[#0b162c]/80 hover:bg-[#0e1c36]/85 backdrop-blur-2xl rounded-[24px] border border-white/[0.08] hover:border-amber-400/25 shadow-[inset_0_1px_0_0_rgba(255,255,255,0.06),0_18px_40px_-15px_rgba(0,0,0,0.6)] p-6 transition-all duration-300">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium tracking-wide text-slate-400">Ambient Temperature</p>
                <span class="w-8 h-8 rounded-xl bg-amber-500/10 border border-amber-400/20 flex items-center justify-center text-amber-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v10.5m0 0a3 3 0 100 6 3 3 0 000-6zm0-10.5a1.5 1.5 0 00-1.5 1.5v9.126a4.5 4.5 0 103 0V4.5A1.5 1.5 0 0012 3z" />
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight tabular-nums text-white mt-3">
                {{ number_format($temp, 1) }}<span class="text-lg font-normal text-slate-400 ml-0.5">°C</span>
            </p>
            <span class="inline-block mt-3.5 px-2.5 py-0.5 rounded-lg border text-[11px] font-medium {{ $tempBadge[1] }}">
                {{ $tempBadge[0] }}
            </span>
        </div>

        {{-- Air Humidity --}}
        <div class="group bg-[#0b162c]/80 hover:bg-[#0e1c36]/85 backdrop-blur-2xl rounded-[24px] border border-white/[0.08] hover:border-teal-400/25 shadow-[inset_0_1px_0_0_rgba(255,255,255,0.06),0_18px_40px_-15px_rgba(0,0,0,0.6)] p-6 transition-all duration-300">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium tracking-wide text-slate-400">Air Humidity</p>
                <span class="w-8 h-8 rounded-xl bg-teal-500/10 border border-teal-400/20 flex items-center justify-center text-teal-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight tabular-nums text-white mt-3">
                {{ number_format($hum, 1) }}<span class="text-lg font-normal text-slate-400 ml-0.5">%</span>
            </p>
            <span class="inline-block mt-3.5 px-2.5 py-0.5 rounded-lg border text-[11px] font-medium {{ $humBadge[1] }}">
                {{ $humBadge[0] }}
            </span>
        </div>

        {{-- Rain Status --}}
        <div class="group bg-[#0b162c]/80 hover:bg-[#0e1c36]/85 backdrop-blur-2xl rounded-[24px] border border-white/[0.08] hover:border-indigo-400/25 shadow-[inset_0_1px_0_0_rgba(255,255,255,0.06),0_18px_40px_-15px_rgba(0,0,0,0.6)] p-6 transition-all duration-300">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium tracking-wide text-slate-400">Rain Status</p>
                <span class="w-8 h-8 rounded-xl bg-indigo-500/10 border border-indigo-400/20 flex items-center justify-center text-indigo-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z" />
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight text-white mt-3">
                @if (!$latestLog)
                    --
                @else
                    {{ $latestLog->rain_status === 1 ? 'Rain' : 'Clear' }}
                @endif
            </p>
            <span class="inline-block mt-3.5 px-2.5 py-0.5 rounded-lg border border-white/[0.08] bg-white/[0.05] text-[11px] font-medium text-slate-300">
                Roof {{ $roofOpen ? 'Open' : 'Closed' }}
            </span>
        </div>
    </div>

    {{-- Microclimate Trend Chart --}}
    <div class="bg-[#0b162c]/80 backdrop-blur-2xl rounded-[24px] border border-white/[0.08] shadow-[inset_0_1px_0_0_rgba(255,255,255,0.06),0_20px_50px_-15px_rgba(0,0,0,0.65)] p-6"
         wire:ignore
         x-data="{
            chart: null,
            hasData: {{ count($chartData['labels']) > 0 ? 'true' : 'false' }},
            initChart(data) {
                const ctx = this.$refs.canvas.getContext('2d');
                this.chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [
                            {
                                label: 'Soil Moisture (%)',
                                data: data.moisture,
                                borderColor: '#38bdf8',
                                backgroundColor: 'rgba(56, 189, 248, 0.12)',
                                borderWidth: 2,
                                pointRadius: 3,
                                fill: true,
                                tension: 0.4
                            },
                            {
                                label: 'Temperature (°C)',
                                data: data.temp,
                                borderColor: '#fbbf24',
                                backgroundColor: 'rgba(251, 191, 36, 0.10)',
                                borderWidth: 2,
                                pointRadius: 3,
                                fill: true,
                                tension: 0.4
                            },
                            {
                                label: 'Humidity (%)',
                                data: data.humidity,
                                borderColor: '#34d399',
                                backgroundColor: 'rgba(52, 211, 153, 0.10)',
                                borderWidth: 2,
                                pointRadius: 3,
                                fill: true,
                                tension: 0.4
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                labels: {
                                    color: '#cbd5e1',
                                    usePointStyle: true,
                                    boxWidth: 6,
                                    font: { size: 12 }
                                }
                            }
                        },
                        scales: {
                            x: {
                                ticks: { color: '#64748b', font: { size: 11 } },
                                grid: { color: 'rgba(255, 255, 255, 0.05)' }
                            },
                            y: {
                                beginAtZero: true,
                                max: 100,
                                ticks: { color: '#64748b', font: { size: 11 } },
                                grid: { color: 'rgba(255, 255, 255, 0.05)' }
                            }
                        }
                    }
                });
            },
            updateChart(data) {
                this.hasData = data.labels && data.labels.length > 0;
                if (!this.chart) return;
                this.chart.data.labels = data.labels;
                this.chart.data.datasets[0].data = data.moisture;
                this.chart.data.datasets[1].data = data.temp;
                this.chart.data.datasets[2].data = data.humidity;
                this.chart.update();
            }
         }"
         x-init="initChart(@js($chartData))"
         x-on:chart-updated.window="updateChart($event.detail.chartData)">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-semibold text-white">Microclimate Trend</h3>
                <p class="text-xs text-slate-400 mt-0.5">Real-time environmental telemetry stream</p>
            </div>
            <span class="text-[11px] font-medium text-slate-400 bg-white/[0.05] border border-white/[0.08] px-3 py-1 rounded-full">
                Last 10 Readings
            </span>
        </div>

        <div class="relative h-64">
            <canvas x-ref="canvas"></canvas>

            <div x-show="!hasData"
                 class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                <div class="px-4 py-2 rounded-full bg-[#070f20]/90 border border-white/[0.08] text-xs text-slate-400">
                    Awaiting incoming telemetry from ESP32 to plot trend lines
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Telemetry Table --}}
    <div class="bg-[#0b162c]/80 backdrop-blur-2xl rounded-[24px] border border-white/[0.08] shadow-[inset_0_1px_0_0_rgba(255,255,255,0.06),0_20px_50px_-15px_rgba(0,0,0,0.65)] p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-semibold text-white">Recent Telemetry &amp; ML Outputs</h3>
                <p class="text-xs text-slate-400 mt-0.5">Historical sensor packets and Decision Tree classifications</p>
            </div>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-white/[0.07] bg-[#070f20]/60">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-white/[0.08] bg-white/[0.03] text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                        <th class="py-3.5 px-4">Time</th>
                        <th class="py-3.5 px-4">Soil</th>
                        <th class="py-3.5 px-4">Temp</th>
                        <th class="py-3.5 px-4">Humidity</th>
                        <th class="py-3.5 px-4">Rain</th>
                        <th class="py-3.5 px-4">ML Regime</th>
                        <th class="py-3.5 px-4">Actuators (A/B/C/D/E)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.06] text-sm">
                    @if ($recentLogs->isEmpty())
                        <tr>
                            <td colspan="7" class="py-10 px-4 text-center text-sm text-slate-500">
                                No sensor readings recorded yet. Waiting for ESP32 telemetry...
                            </td>
                        </tr>
                    @else
                        @foreach ($recentLogs as $log)
                            <tr class="hover:bg-white/[0.03] transition">
                                <td class="py-3.5 px-4 text-slate-400 tabular-nums">{{ $log->created_at->format('H:i:s') }}</td>
                                <td class="py-3.5 px-4 font-semibold text-white tabular-nums">{{ number_format($log->soil_moisture, 1) }}%</td>
                                <td class="py-3.5 px-4 font-semibold text-white tabular-nums">{{ number_format($log->temperature, 1) }}°C</td>
                                <td class="py-3.5 px-4 font-semibold text-white tabular-nums">{{ number_format($log->humidity, 1) }}%</td>
                                <td class="py-3.5 px-4 text-slate-300">{{ $log->rain_status === 1 ? 'Rain' : 'Clear' }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-0.5 rounded-lg text-xs font-medium bg-blue-500/15 text-sky-300 border border-blue-400/25">
                                        {{ $log->ml_regime }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-xs text-slate-400">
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