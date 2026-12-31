<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Device extends Model
{
    protected $table = 'devices';

    protected $fillable = [
        'updated_by',
        'name',
        'location',
        'control_mode',
        'manual_pump_a',
        'manual_mist_b',
        'manual_fan_c',
        'manual_lamp_d',
        'manual_roof_e',
        'last_seen_at',
        'wifi_ssid',
        'wifi_rssi',
        'wifi_scan_results',
        'pending_wifi_ssid',
        'pending_wifi_password',
        'wifi_update_status',
    ];

    protected $hidden = [
        'pending_wifi_password',
    ];

    protected function casts(): array
    {
        return [
            'manual_pump_a'         => 'boolean',
            'manual_mist_b'         => 'boolean',
            'manual_fan_c'          => 'boolean',
            'manual_lamp_d'         => 'boolean',
            'manual_roof_e'         => 'boolean',
            'last_seen_at'          => 'datetime',
            'wifi_rssi'             => 'integer',
            'wifi_scan_results'     => 'array',
            'pending_wifi_password' => 'encrypted',
        ];
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function sensorLogs(): HasMany
    {
        return $this->hasMany(SensorLog::class, 'device_id');
    }

    public function latestSensorLog(): HasOne
    {
        return $this->hasOne(SensorLog::class, 'device_id')->latestOfMany();
    }

    public function systemAlerts(): HasMany
    {
        return $this->hasMany(SystemAlert::class, 'device_id');
    }

    public function isOnline(): bool
    {
        return $this->last_seen_at !== null && $this->last_seen_at->gt(now()->subMinutes(2));
    }

    public function isManualMode(): bool
    {
        return $this->control_mode === 'manual';
    }
}