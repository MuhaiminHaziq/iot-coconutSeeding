<?php

namespace App\Livewire;

use App\Models\Device;
use App\Models\SystemAlert;
use Livewire\Component;

class AlertLogTable extends Component
{
    public bool $standalone = false;

    public function resolveAlert(int $alertId): void
    {
        SystemAlert::where('id', $alertId)->update(['is_resolved' => true]);
    }

    public function render()
    {
        $device = Device::first();

        $alerts = $device
            ? SystemAlert::where('device_id', $device->id)->latest()->take(10)->get()
            : collect();

        return view('livewire.alert-log-table', [
            'alerts' => $alerts,
        ]);
    }
}