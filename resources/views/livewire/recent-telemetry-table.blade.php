<div wire:poll.5s @class(['transition-colors duration-300', 'bg-white/85 dark:bg-[#0c1d14]/80 backdrop-blur-2xl rounded-[24px] border border-stone-200/90 dark:border-[#e8d8be]/[0.09] shadow-[0_12px_36px_-12px_rgba(68,51,34,0.08)] dark:shadow-[inset_0_1px_0_0_rgba(232,216,190,0.07),0_20px_50px_-15px_rgba(0,0,0,0.65)] p-6' => !$standalone])>
    @unless ($standalone)
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-semibold text-stone-900 dark:text-stone-50">Recent Telemetry &amp; ML Outputs</h3>
                <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Historical sensor packets and Decision Tree classifications</p>
            </div>
        </div>
    @endunless

    <div class="overflow-x-auto rounded-2xl border border-stone-200/90 dark:border-[#e8d8be]/[0.08] bg-[#faf7f0]/80 dark:bg-[#07140d]/65">
        <table class="w-full min-w-max whitespace-nowrap text-left border-collapse">
            <thead>
                <tr class="border-b border-stone-200/90 dark:border-[#e8d8be]/[0.09] bg-[#f3ede0]/80 dark:bg-[#e8d8be]/[0.03] text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">
                    <th class="sticky left-0 z-10 py-2.5 px-3 bg-[#f3ede0] dark:bg-[#0c1d14] border-r border-stone-200/90 dark:border-[#e8d8be]/[0.09]">Time</th>
                    <th class="py-2.5 px-3">Soil</th>
                    <th class="py-2.5 px-3">Temp</th>
                    <th class="py-2.5 px-3">Humidity</th>
                    <th class="py-2.5 px-3">Rain</th>
                    <th class="py-2.5 px-3">ML Regime</th>
                    <th class="py-2.5 px-3">Actuators (A/B/C/D/E)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200/70 dark:divide-[#e8d8be]/[0.06] text-xs sm:text-sm">
                @if ($recentLogs->isEmpty())
                    <tr>
                        <td colspan="7" class="py-8 px-3 text-center text-sm text-stone-500">
                            No sensor readings recorded yet. Waiting for ESP32 telemetry...
                        </td>
                    </tr>
                @else
                    @foreach ($recentLogs as $log)
                        <tr class="group hover:bg-stone-200/40 dark:hover:bg-[#e8d8be]/[0.03] transition">
                            <td class="sticky left-0 z-10 py-2 px-3 bg-[#faf7f0] dark:bg-[#07140d] border-r border-stone-200/70 dark:border-[#e8d8be]/[0.08] group-hover:bg-stone-100 dark:group-hover:bg-[#0b1f14] text-stone-500 dark:text-stone-400 tabular-nums">{{ $log->created_at->format('H:i:s') }}</td>
                            <td class="py-2 px-3 font-semibold text-stone-900 dark:text-stone-100 tabular-nums">{{ number_format($log->soil_moisture, 1) }}%</td>
                            <td class="py-2 px-3 font-semibold text-stone-900 dark:text-stone-100 tabular-nums">{{ number_format($log->temperature, 1) }}°C</td>
                            <td class="py-2 px-3 font-semibold text-stone-900 dark:text-stone-100 tabular-nums">{{ number_format($log->humidity, 1) }}%</td>
                            <td class="py-2 px-3 text-stone-700 dark:text-stone-300">{{ $log->rain_status === 1 ? 'Rain' : 'Clear' }}</td>
                            <td class="py-2 px-3">
                                <span class="inline-block whitespace-nowrap px-2 py-0.5 rounded-lg text-[11px] font-medium bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 dark:border-emerald-400/25">
                                    {{ $log->ml_regime }}
                                </span>
                            </td>
                            <td class="py-2 px-3 font-mono text-xs text-stone-600 dark:text-stone-400">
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
