<div class="bg-white rounded-xl shadow-sm border p-5 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h3 class="text-base font-semibold text-gray-800">Actuator Control & Demo Override</h3>
            <p class="text-xs text-gray-500">Click any toggle below to test the interactive dashboard switches.</p>
        </div>
        <button wire:click="toggleMode"
            class="px-4 py-2 rounded-lg text-sm font-semibold text-white transition {{ $controlMode === 'auto_ml' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-orange-600 hover:bg-orange-700' }}">
            Mode: {{ $controlMode === 'auto_ml' ? 'AUTO (ML ACTIVE)' : 'MANUAL OVERRIDE' }}
        </button>
    </div>

    @php
        $actuators = [
            ['label' => 'A: Soil Irrigation Pump', 'key' => 'pump_a', 'on' => 'ON', 'off' => 'OFF'],
            ['label' => 'B: Mist Sprinkler',       'key' => 'mist_b', 'on' => 'ON', 'off' => 'OFF'],
            ['label' => 'C: Ventilation Fan',      'key' => 'fan_c',  'on' => 'ON', 'off' => 'OFF'],
            ['label' => 'D: Heat Lamp',            'key' => 'lamp_d', 'on' => 'ON', 'off' => 'OFF'],
            ['label' => 'E: Servo Roof Doors',     'key' => 'roof_e', 'on' => 'OPEN', 'off' => 'CLOSED'],
        ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        @foreach($actuators as $item)
            @php $isActive = $states[$item['key']]; @endphp
            <div class="border rounded-lg p-4 flex flex-col justify-between transition {{ $isActive ? 'bg-emerald-50 border-emerald-300' : 'bg-gray-50 border-gray-200' }}">
                <span class="text-xs font-semibold text-gray-700">{{ $item['label'] }}</span>
                <div class="mt-4 flex items-center justify-between">
                    <span class="text-sm font-bold {{ $isActive ? 'text-emerald-700' : 'text-gray-500' }}">
                        {{ $isActive ? $item['on'] : $item['off'] }}
                    </span>
                    <button wire:click="toggleActuator('{{ $item['key'] }}')"
                        class="px-3 py-1 text-xs font-medium rounded bg-gray-800 text-white hover:bg-gray-700 transition">
                        Toggle
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>