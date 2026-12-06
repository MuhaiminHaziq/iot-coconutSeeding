<?php

namespace App\Livewire;

use App\Models\Device;
use App\Models\SensorLog;
use Livewire\Component;

class NurseryMonitor extends Component
{
    public function render()
    {
        $device = Device::first();

        $latestLog = $device
            ? SensorLog::where('device_id', $device->id)->latest()->first()
            : null;

        $recentLogs = $device
            ? SensorLog::where('device_id', $device->id)->latest()->take(10)->get()
            : collect();

        $chartLogs = $recentLogs->reverse()->values();

        $chartData = [
            'labels'   => $chartLogs->map(fn ($log) => $log->created_at?->format('H:i:s') ?? '')->toArray(),
            'moisture' => $chartLogs->pluck('soil_moisture')->toArray(),
            'temp'     => $chartLogs->pluck('temperature')->toArray(),
            'humidity' => $chartLogs->pluck('humidity')->toArray(),
        ];

        $isOnline = $device && $device->last_seen_at && $device->last_seen_at->gt(now()->subMinutes(2));

        $this->dispatch('chart-updated', chartData: $chartData);

        return view('livewire.nursery-monitor', [
            'device'     => $device,
            'latestLog'  => $latestLog,
            'recentLogs' => $recentLogs,
            'chartData'  => $chartData,
            'isOnline'   => $isOnline,
        ]);
    }
}