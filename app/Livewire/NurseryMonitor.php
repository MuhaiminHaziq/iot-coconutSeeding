<?php

namespace App\Livewire;

use Livewire\Component;

class NurseryMonitor extends Component
{
    // Simulated sensor scenario switcher for UI testing
    public string $scenario = 'normal';

    public function setScenario(string $scenario): void
    {
        $this->scenario = $scenario;
    }

    public function render()
    {
        $scenarios = [
            'normal' => [
                'regime' => 'Normal',
                'soil' => ['value' => 58.4, 'state' => 'Optimal'],
                'temp' => ['value' => 28.6, 'state' => 'Optimal'],
                'humidity' => ['value' => 68.0, 'state' => 'Optimal'],
                'rain' => ['status' => 0, 'state' => 'Clear'],
            ],
            'hot_dry' => [
                'regime' => 'Hot & Dry',
                'soil' => ['value' => 26.2, 'state' => 'Dry'],
                'temp' => ['value' => 35.1, 'state' => 'Hot'],
                'humidity' => ['value' => 41.5, 'state' => 'Low'],
                'rain' => ['status' => 0, 'state' => 'Clear'],
            ],
            'rain' => [
                'regime' => 'Rain Detected',
                'soil' => ['value' => 79.0, 'state' => 'Wet'],
                'temp' => ['value' => 24.8, 'state' => 'Optimal'],
                'humidity' => ['value' => 88.0, 'state' => 'High'],
                'rain' => ['status' => 1, 'state' => 'Rain Detected'],
            ],
        ];

        $current = $scenarios[$this->scenario];

        $recentLogs = [
            ['time' => '17:50:10', 'soil' => 58.4, 'temp' => 28.6, 'humidity' => 68.0, 'rain' => 'Clear', 'regime' => 'Normal', 'outputs' => '0 / 0 / 0 / 0 / Open'],
            ['time' => '17:45:10', 'soil' => 31.0, 'temp' => 33.8, 'humidity' => 45.2, 'rain' => 'Clear', 'regime' => 'Hot & Dry', 'outputs' => '1 / 1 / 1 / 0 / Closed'],
            ['time' => '17:40:10', 'soil' => 32.5, 'temp' => 33.2, 'humidity' => 47.0, 'rain' => 'Clear', 'regime' => 'Hot & Dry', 'outputs' => '1 / 1 / 1 / 0 / Closed'],
            ['time' => '17:35:10', 'soil' => 76.2, 'temp' => 23.5, 'humidity' => 86.4, 'rain' => 'Rain',  'regime' => 'Over-Cooling', 'outputs' => '0 / 0 / 0 / 1 / Closed'],
        ];

        return view('livewire.nursery-monitor', compact('current', 'recentLogs'));
    }
}