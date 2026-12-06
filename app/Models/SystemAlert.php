<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemAlert extends Model
{
    protected $table = 'system_alerts';

    protected $fillable = [
        'device_id',
        'sensor_log_id',
        'condition_type',
        'message',
        'is_resolved',
    ];

    protected function casts(): array
    {
        return [
            'device_id'     => 'integer',
            'sensor_log_id' => 'integer',
            'is_resolved'   => 'boolean',
        ];
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class, 'device_id');
    }

    public function sensorLog(): BelongsTo
    {
        return $this->belongsTo(SensorLog::class, 'sensor_log_id');
    }

    public function scopeUnresolved(Builder $query): Builder
    {
        return $query->where('is_resolved', false);
    }
}