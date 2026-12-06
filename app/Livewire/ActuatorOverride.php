<?php

namespace App\Livewire;

use Livewire\Component;

class ActuatorOverride extends Component
{
    public string $controlMode = 'auto_ml';

    public array $states = [
        'pump_a' => false,
        'mist_b' => false,
        'fan_c'  => false,
        'lamp_d' => false,
        'roof_e' => true, // true = OPEN, false = CLOSED
    ];

    public function toggleMode(): void
    {
        $this->controlMode = $this->controlMode === 'auto_ml' ? 'manual' : 'auto_ml';
    }

    public function toggleActuator(string $key): void
    {
        if (array_key_exists($key, $this->states)) {
            $this->controlMode = 'manual';
            $this->states[$key] = !$this->states[$key];
        }
    }

    public function render()
    {
        return view('livewire.actuator-override');
    }
}