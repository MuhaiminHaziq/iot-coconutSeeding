<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SensorLog extends Model
{
    protected $table = 'sensor_logs';

    protected $fillable = [
        'device_id',
        'rain_status',
        'soil_moisture',
        'temperature',
        'humidity',
        'ml_regime',
        'pump_a',
        'mist_b',
        'fan_c',
        'lamp_d',
        'roof_e',
    ];

    protected function casts(): array
    {
        return [
            'device_id'     => 'integer',
            'rain_status'   => 'integer',
            'soil_moisture' => 'float',
            'temperature'   => 'float',
            'humidity'      => 'float',
            'pump_a'        => 'boolean',
            'mist_b'        => 'boolean',
            'fan_c'         => 'boolean',
            'lamp_d'        => 'boolean',
            'roof_e'        => 'boolean',
        ];
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class, 'device_id');
    }

    public function systemAlerts(): HasMany
    {
        return $this->hasMany(SystemAlert::class, 'sensor_log_id');
    }

    public function isRaining(): bool
    {
        return $this->rain_status === 1;
    }
}