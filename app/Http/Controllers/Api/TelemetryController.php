<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\SensorLog;
use App\Models\SystemAlert;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class TelemetryController extends Controller
{
    public function sync(Request $request): JsonResponse
    {
        if ($request->header('X-API-Key') !== env('ESP32_API_KEY')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'device_id'     => 'required|integer|exists:devices,id',
            'rain_status'   => 'required|integer|in:0,1',
            'soil_moisture' => 'required|numeric',
            'temperature'   => 'required|numeric',
            'humidity'      => 'required|numeric',
            'ml_regime'     => 'nullable|string|max:100',
            'pump_a'        => 'required|boolean',
            'mist_b'        => 'required|boolean',
            'fan_c'         => 'required|boolean',
            'lamp_d'        => 'required|boolean',
            'roof_e'        => 'required|boolean',
            'alert_type'    => 'nullable|string|max:100',
            'alert_message' => 'nullable|string|max:255',
        ]);

        // Ensure ml_regime never inserts NULL into the NOT NULL column
        $validated['ml_regime'] = $validated['ml_regime'] ?? 'Normal';

        // 1. Save sensor readings + current actuator states
        $log = SensorLog::create(Arr::only($validated, [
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
        ]));

        // 2. Update heartbeat so NurseryMonitor's $isOnline turns true
        $device = Device::findOrFail($validated['device_id']);
        $device->update(['last_seen_at' => now()]);

        // 3. Log a SystemAlert if the ESP32 reports one (or add threshold checks here)
        if (! empty($validated['alert_type']) && ! empty($validated['alert_message'])) {
            SystemAlert::create([
                'device_id'      => $device->id,
                'sensor_log_id'  => $log->id,
                'condition_type' => $validated['alert_type'],
                'message'        => $validated['alert_message'],
                'is_resolved'    => false,
            ]);
        }

        // 4. Send dashboard control mode & manual overrides back to ESP32
        return response()->json([
            'status'        => 'ok',
            'control_mode'  => $device->control_mode,
            'manual_pump_a' => $device->manual_pump_a,
            'manual_mist_b' => $device->manual_mist_b,
            'manual_fan_c'  => $device->manual_fan_c,
            'manual_lamp_d' => $device->manual_lamp_d,
            'manual_roof_e' => $device->manual_roof_e,
        ], 201);
    }
}