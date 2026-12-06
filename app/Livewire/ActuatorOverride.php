<?php

namespace App\Livewire;

use App\Models\Device;
use App\Models\SensorLog;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ActuatorOverride extends Component
{
    public function setControlMode(string $mode): void
    {
        $device = Device::first();
        if (! $device || ! in_array($mode, ['auto_ml', 'manual'], true)) {
            return;
        }

        if ($mode === 'manual' && $device->control_mode !== 'manual') {
            $latestLog = SensorLog::where('device_id', $device->id)->latest()->first();
            if ($latestLog) {
                $device->manual_pump_a = $latestLog->pump_a;
                $device->manual_mist_b = $latestLog->mist_b;
                $device->manual_fan_c  = $latestLog->fan_c;
                $device->manual_lamp_d = $latestLog->lamp_d;
                $device->manual_roof_e = $latestLog->roof_e;
            }
        }

        $device->control_mode = $mode;
        $device->updated_by = Auth::id();
        $device->save();
    }

    public function toggleActuator(string $column): void
    {
        $allowed = [
            'manual_pump_a',
            'manual_mist_b',
            'manual_fan_c',
            'manual_lamp_d',
            'manual_roof_e',
        ];

        $device = Device::first();
        if (! $device || $device->control_mode !== 'manual' || ! in_array($column, $allowed, true)) {
            return;
        }

        $device->{$column} = ! $device->{$column};
        $device->updated_by = Auth::id();
        $device->save();
    }

    public function render()
    {
        $device = Device::first();
        $latestLog = $device
            ? SensorLog::where('device_id', $device->id)->latest()->first()
            : null;

        return view('livewire.actuator-override', [
            'device'    => $device,
            'latestLog' => $latestLog,
        ]);
    }
}