<div class="space-y-6">
    <!-- Device Status & UI Preview Switcher -->
    <div class="bg-white rounded-xl shadow-sm border p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-xl font-bold text-gray-800">Nursery Unit 01</h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                    ● ESP32 Online
                </span>
            </div>
            <p class="text-sm text-gray-500 mt-0.5">SGG CN16 Farm, Selangor</p>
        </div>

        <!-- Temporary UI Preview Buttons -->
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs text-gray-400 mr-1">Preview UI State:</span>
            <button wire:click="setScenario('normal')" class="px-3 py-1.5 text-xs rounded-lg border {{ $scenario === 'normal' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
                Normal
            </button>
            <button wire:click="setScenario('hot_dry')" class="px-3 py-1.5 text-xs rounded-lg border {{ $scenario === 'hot_dry' ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
                Hot & Dry
            </button>
            <button wire:click="setScenario('rain')" class="px-3 py-1.5 text-xs rounded-lg border {{ $scenario === 'rain' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
                Rain
            </button>
            <span class="ml-2 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                Regime: {{ $current['regime'] }}
            </span>
        </div>
    </div>

    <!-- 4 Live Sensor & ML Category Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border p-5">
            <p class="text-sm font-medium text-gray-500">Soil Moisture</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($current['soil']['value'], 1) }}%</p>
            <span class="inline-block mt-2 px-2.5 py-0.5 text-xs font-semibold rounded {{ $current['soil']['state'] === 'Optimal' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                {{ $current['soil']['state'] }}
            </span>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-5">
            <p class="text-sm font-medium text-gray-500">Ambient Temperature</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($current['temp']['value'], 1) }}°C</p>
            <span class="inline-block mt-2 px-2.5 py-0.5 text-xs font-semibold rounded {{ $current['temp']['state'] === 'Optimal' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                {{ $current['temp']['state'] }}
            </span>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-5">
            <p class="text-sm font-medium text-gray-500">Air Humidity</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($current['humidity']['value'], 1) }}%</p>
            <span class="inline-block mt-2 px-2.5 py-0.5 text-xs font-semibold rounded {{ $current['humidity']['state'] === 'Optimal' ? 'bg-emerald-100 text-emerald-800' : 'bg-cyan-100 text-cyan-800' }}">
                {{ $current['humidity']['state'] }}
            </span>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-5">
            <p class="text-sm font-medium text-gray-500">Rain Status</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">{{ $current['rain']['state'] }}</p>
            <span class="inline-block mt-2 px-2.5 py-0.5 text-xs font-semibold rounded {{ $current['rain']['status'] === 1 ? 'bg-indigo-100 text-indigo-800' : 'bg-gray-100 text-gray-700' }}">
                {{ $current['rain']['status'] === 1 ? 'Servo Roof Closed' : 'Roof Normal' }}
            </span>
        </div>
    </div>

    <!-- Microclimate Trend Chart -->
    <div class="bg-white rounded-xl shadow-sm border p-5" wire:ignore>
        <h3 class="text-base font-semibold text-gray-800 mb-3">Microclimate Trend (Dummy Data)</h3>
        <div class="h-64">
            <canvas id="microclimateChart"></canvas>
        </div>
    </div>

    <!-- Recent Telemetry Table -->
    <div class="bg-white rounded-xl shadow-sm border p-5 overflow-x-auto">
        <h3 class="text-base font-semibold text-gray-800 mb-3">Recent Telemetry & ML Outputs</h3>
        <table class="min-w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-3 py-2">Time</th>
                    <th class="px-3 py-2">Soil</th>
                    <th class="px-3 py-2">Temp</th>
                    <th class="px-3 py-2">Humidity</th>
                    <th class="px-3 py-2">Rain</th>
                    <th class="px-3 py-2">ML Regime</th>
                    <th class="px-3 py-2">Actuators (A/B/C/D/E)</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($recentLogs as $log)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2.5 text-gray-500">{{ $log['time'] }}</td>
                        <td class="px-3 py-2.5">{{ $log['soil'] }}%</td>
                        <td class="px-3 py-2.5">{{ $log['temp'] }}°C</td>
                        <td class="px-3 py-2.5">{{ $log['humidity'] }}%</td>
                        <td class="px-3 py-2.5">{{ $log['rain'] }}</td>
                        <td class="px-3 py-2.5 font-medium text-gray-800">{{ $log['regime'] }}</td>
                        <td class="px-3 py-2.5 font-mono text-xs text-gray-600">{{ $log['outputs'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>