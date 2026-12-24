<?php

namespace App\Livewire;

use App\Models\Device;
use App\Models\SensorLog;
use Livewire\Component;

class RecentTelemetryTable extends Component
{
    public bool $standalone = false;

    public function render()
    {
        $device = Device::first();

        $recentLogs = $device
            ? SensorLog::where('device_id', $device->id)->latest()->take(10)->get()
            : collect();

        return view('livewire.recent-telemetry-table', [
            'recentLogs' => $recentLogs,
        ]);
    }
}
