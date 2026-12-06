<?php

namespace App\Livewire;

use Livewire\Component;

class AlertLogTable extends Component
{
    public array $alerts = [
        [
            'id' => 1,
            'type' => 'Hot & Dry',
            'time' => '5 mins ago',
            'message' => 'Temperature reached 34.2°C with 29% soil moisture. Mist sprinkler, irrigation pump, and fan activated.',
            'resolved' => false,
        ],
        [
            'id' => 2,
            'type' => 'Rain Detected',
            'time' => '32 mins ago',
            'message' => 'Rainfall detected by sensor. Servo roof closed and soil pump disabled.',
            'resolved' => true,
        ],
    ];

    public function resolve(int $index): void
    {
        if (isset($this->alerts[$index])) {
            $this->alerts[$index]['resolved'] = true;
        }
    }

    public function render()
    {
        return view('livewire.alert-log-table');
    }
}