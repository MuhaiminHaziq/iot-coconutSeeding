<div wire:poll.5s class="bg-[#0b162c]/80 backdrop-blur-2xl rounded-[24px] border border-white/[0.08] shadow-[inset_0_1px_0_0_rgba(255,255,255,0.06),0_20px_50px_-15px_rgba(0,0,0,0.65)] p-6">
    @php
        $device    = $device ?? null;
        $latestLog = $latestLog ?? null;
        $isManual  = ($device?->control_mode ?? 'auto_ml') === 'manual';
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h3 class="text-base font-semibold text-white">Actuator Control &amp; Manual Override</h3>
            <p class="text-xs text-slate-400 mt-0.5">
                Switch between Decision Tree ML automation and manual relay control
            </p>
        </div>

        {{-- Apple Segmented Control --}}
        <div class="inline-flex rounded-2xl border border-white/[0.08] p-1 bg-[#070f20]/90 self-start sm:self-center">
            <button type="button"
                    wire:click="setControlMode('auto_ml')"
                    class="px-4 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 cursor-pointer {{ !$isManual ? 'bg-blue-600 text-white shadow-[0_4px_16px_rgba(37,99,235,0.5)]' : 'text-slate-400 hover:text-white' }}">
                Auto (ML Engine)
            </button>
            <button type="button"
                    wire:click="setControlMode('manual')"
                    class="px-4 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 cursor-pointer {{ $isManual ? 'bg-amber-500 text-slate-950 shadow-[0_4px_16px_rgba(245,158,11,0.45)]' : 'text-slate-400 hover:text-white' }}">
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
            <div class="rounded-2xl border p-4 flex flex-col justify-between transition-all duration-200 {{ $item['active'] ? 'border-sky-400/30 bg-gradient-to-b from-blue-500/15 to-blue-950/20 shadow-[0_8px_24px_-8px_rgba(56,189,248,0.25)]' : 'border-white/[0.07] bg-[#070f20]/75' }}">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ $item['code'] }}</span>
                        <span class="w-2 h-2 rounded-full {{ $item['active'] ? 'bg-sky-400 shadow-[0_0_8px_rgba(56,189,248,0.9)]' : 'bg-slate-600' }}"></span>
                    </div>
                    <h4 class="text-sm font-semibold text-white mt-1.5">{{ $item['name'] }}</h4>
                </div>

                <div class="mt-5 flex items-center justify-between pt-3 border-t border-white/[0.06]">
                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-lg border {{ $item['active'] ? 'bg-sky-400/15 text-sky-300 border-sky-400/25' : 'bg-white/[0.04] text-slate-400 border-white/[0.08]' }}">
                        {{ $item['active'] ? $item['onText'] : $item['offText'] }}
                    </span>

                    <button type="button"
                            wire:click="toggleActuator('{{ $item['key'] }}')"
                            @disabled(!$isManual)
                            class="px-3 py-1 rounded-xl text-xs font-semibold transition {{ $isManual ? 'bg-blue-600 text-white hover:bg-blue-500 active:scale-95 shadow-sm cursor-pointer' : 'bg-white/[0.04] text-slate-600 cursor-not-allowed' }}">
                        Toggle
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>