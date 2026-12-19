<div wire:poll.5s class="bg-white/85 dark:bg-[#0c1d14]/80 backdrop-blur-2xl rounded-[24px] border border-stone-200/90 dark:border-[#e8d8be]/[0.09] shadow-[0_12px_36px_-12px_rgba(68,51,34,0.08)] dark:shadow-[inset_0_1px_0_0_rgba(232,216,190,0.07),0_20px_50px_-15px_rgba(0,0,0,0.65)] p-6 transition-colors duration-300">
    @php
        $device    = $device ?? null;
        $latestLog = $latestLog ?? null;
        $isManual  = ($device?->control_mode ?? 'auto_ml') === 'manual';
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h3 class="text-base font-semibold text-stone-900 dark:text-stone-50">Actuator Control &amp; Manual Override</h3>
            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">
                Switch between Decision Tree ML automation and manual relay control
            </p>
        </div>

        {{-- Segmented Control --}}
        <div class="inline-flex rounded-2xl border border-stone-200/90 dark:border-[#e8d8be]/[0.1] p-1 bg-[#f3ede0] dark:bg-[#07140d]/90 self-start sm:self-center">
            <button type="button"
                    wire:click="setControlMode('auto_ml')"
                    class="px-4 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 cursor-pointer {{ !$isManual ? 'bg-emerald-600 text-white shadow-[0_4px_14px_rgba(16,185,129,0.4)]' : 'text-stone-600 hover:text-stone-900 dark:text-stone-400 dark:hover:text-stone-100' }}">
                Auto (ML Engine)
            </button>
            <button type="button"
                    wire:click="setControlMode('manual')"
                    class="px-4 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 cursor-pointer {{ $isManual ? 'bg-amber-500 text-stone-950 shadow-[0_4px_14px_rgba(245,158,11,0.4)]' : 'text-stone-600 hover:text-stone-900 dark:text-stone-400 dark:hover:text-stone-100' }}">
                Manual Override
            </button>
        </div>
    </div>

    @php
        $actuators = [
            [
                'key'    => 'manual_pump_a',
                'code'   => 'Output A',
                'name'   => 'Soil Irrigation Pump',
                'active' => $isManual ? ($device?->manual_pump_a ?? false) : ($latestLog?->pump_a ?? false),
                'onText' => 'ON',
                'offText'=> 'OFF',
            ],
            [
                'key'    => 'manual_mist_b',
                'code'   => 'Output B',
                'name'   => 'Mist Sprinkler Pump',
                'active' => $isManual ? ($device?->manual_mist_b ?? false) : ($latestLog?->mist_b ?? false),
                'onText' => 'ON',
                'offText'=> 'OFF',
            ],
            [
                'key'    => 'manual_fan_c',
                'code'   => 'Output C',
                'name'   => 'Ventilation Fan',
                'active' => $isManual ? ($device?->manual_fan_c ?? false) : ($latestLog?->fan_c ?? false),
                'onText' => 'ON',
                'offText'=> 'OFF',
            ],
            [
                'key'    => 'manual_lamp_d',
                'code'   => 'Output D',
                'name'   => 'Heat Lamp',
                'active' => $isManual ? ($device?->manual_lamp_d ?? false) : ($latestLog?->lamp_d ?? false),
                'onText' => 'ON',
                'offText'=> 'OFF',
            ],
            [
                'key'    => 'manual_roof_e',
                'code'   => 'Output E',
                'name'   => 'Servo Roof Doors',
                'active' => $isManual ? ($device?->manual_roof_e ?? true) : ($latestLog?->roof_e ?? ($device?->manual_roof_e ?? true)),
                'onText' => 'OPEN',
                'offText'=> 'CLOSED',
            ],
        ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        @foreach ($actuators as $item)
            <div class="rounded-2xl border p-4 flex flex-col justify-between transition-all duration-200 {{ $item['active'] ? 'border-emerald-500/45 bg-emerald-50/90 dark:border-emerald-400/35 dark:bg-gradient-to-b dark:from-emerald-500/15 dark:to-emerald-950/25 shadow-[0_8px_24px_-8px_rgba(16,185,129,0.25)]' : 'border-stone-200/90 bg-[#faf7f0]/80 dark:border-[#e8d8be]/[0.08] dark:bg-[#07140d]/80' }}">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-stone-400 dark:text-stone-500">{{ $item['code'] }}</span>
                        <span class="w-2 h-2 rounded-full {{ $item['active'] ? 'bg-emerald-500 dark:bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]' : 'bg-stone-300 dark:bg-stone-600' }}"></span>
                    </div>
                    <h4 class="text-sm font-semibold text-stone-900 dark:text-stone-100 mt-1.5">{{ $item['name'] }}</h4>
                </div>

                <div class="mt-5 flex items-center justify-between pt-3 border-t border-stone-200/80 dark:border-[#e8d8be]/[0.07]">
                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-lg border {{ $item['active'] ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border-emerald-500/30 dark:border-emerald-400/25' : 'bg-stone-200/60 text-stone-500 border-stone-300/80 dark:bg-[#e8d8be]/[0.04] dark:text-stone-400 dark:border-[#e8d8be]/[0.09]' }}">
                        {{ $item['active'] ? $item['onText'] : $item['offText'] }}
                    </span>

                    <button type="button"
                            wire:click="toggleActuator('{{ $item['key'] }}')"
                            @disabled(!$isManual)
                            class="px-3 py-1 rounded-xl text-xs font-semibold transition {{ $isManual ? 'bg-emerald-600 text-white hover:bg-emerald-500 active:scale-95 shadow-sm cursor-pointer' : 'bg-stone-200/70 text-stone-400 dark:bg-[#e8d8be]/[0.04] dark:text-stone-600 cursor-not-allowed' }}">
                        Toggle
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>