<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\SensorLog;
use App\Models\SystemAlert;

use App\Services\CoconutPredictor;


use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class TelemetryController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'device_id'     => 'nullable|integer|exists:devices,id',
            'temperature'   => 'required|numeric|between:-10,80',
            'humidity'      => 'required|numeric|between:0,100',
            'soil_moisture' => 'required|numeric|between:0,100',
            'rain_status'   => 'required|integer|in:0,1',
        ]);

        // 1. Locate device (defaults to first registered device if device_id is omitted)
        $device = isset($validated['device_id'])
            ? Device::find($validated['device_id'])
            : Device::first();

        if (!$device) {
            return response()->json([
                'status'  => 'error',
                'message' => 'No device record found in the devices table.',
            ], 422);
        }

        // 2. Update heartbeat so Device::isOnline() returns true on your dashboard
        $device->update([
            'last_seen_at' => now(),
        ]);

        $temperature  = (float) $validated['temperature'];
        $humidity     = (float) $validated['humidity'];
        $soilMoisture = (float) $validated['soil_moisture'];
        $rainStatus   = (int) $validated['rain_status'];

        // 3. Run trained Decision Tree ML model
        $mlPrediction = CoconutPredictor::predict(
            $temperature,
            $humidity,
            $soilMoisture,
            $rainStatus
        );

        // 4. Use ML decisions in Auto mode, or dashboard toggles in Manual mode
        if ($device->isManualMode()) {
            $activeActions = [
                'ml_regime' => 'Manual Override (' . $mlPrediction['ml_regime'] . ')',
                'pump_a'    => (bool) $device->manual_pump_a,
                'mist_b'    => (bool) $device->manual_mist_b,
                'fan_c'     => (bool) $device->manual_fan_c,
                'lamp_d'    => (bool) $device->manual_lamp_d,
                'roof_e'    => (bool) $device->manual_roof_e,
            ];
        } else {
            $activeActions = $mlPrediction;
        }

        // 5. Save telemetry & actuator states to TiDB Cloud
        $log = SensorLog::create([
            'device_id'     => $device->id,
            'rain_status'   => $rainStatus,
            'soil_moisture' => $soilMoisture,
            'temperature'   => $temperature,
            'humidity'      => $humidity,
            'ml_regime'     => $activeActions['ml_regime'],
            'pump_a'        => $activeActions['pump_a'],
            'mist_b'        => $activeActions['mist_b'],
            'fan_c'         => $activeActions['fan_c'],
            'lamp_d'        => $activeActions['lamp_d'],
            'roof_e'        => $activeActions['roof_e'],
        ]);

        // 6. Sync SystemAlerts (create new unresolved alerts & auto-resolve cleared ones)
        $this->syncAlerts($device->id, $log->id, $temperature, $humidity, $soilMoisture, $rainStatus);

        // 7. Return clean 0/1 commands back to the ESP32
        return response()->json([
            'status'       => 'success',
            'log_id'       => $log->id,
            'control_mode' => $device->control_mode,
            'ml_regime'    => $log->ml_regime,
            'decisions'    => [
                'pump_a' => $log->pump_a ? 1 : 0,
                'mist_b' => $log->mist_b ? 1 : 0,
                'fan_c'  => $log->fan_c ? 1 : 0,
                'lamp_d' => $log->lamp_d ? 1 : 0,
                'roof_e' => $log->roof_e ? 1 : 0,
            ],
        ], 201);
    }

    private function syncAlerts(
        int $deviceId,
        int $sensorLogId,
        float $temperature,
        float $humidity,
        float $soilMoisture,
        int $rainStatus
    ): void {
        $conditions = [
            'rain_detected' => [
                'active'  => $rainStatus === 1,
                'message' => 'Rain detected. Protective roof hatch (Servo E) closed.',
            ],
            'heat_stress' => [
                'active'  => $temperature > 32.0,
                'message' => "High chamber temperature ({$temperature}°C). Exhaust fan activated"
                    . ($humidity < 60.0 ? ' with cooling mist.' : '.'),
            ],
            'cold_stress' => [
                'active'  => $temperature < 25.0,
                'message' => "Low chamber temperature ({$temperature}°C). Red heater lamp indicator activated.",
            ],
            'dry_soil' => [
                'active'  => $soilMoisture < 35.0,
                'message' => "Low soil moisture ({$soilMoisture}%). Soil irrigation pump activated.",
            ],
        ];

        foreach ($conditions as $type => $state) {
            $existingAlert = SystemAlert::where('device_id', $deviceId)
                ->where('condition_type', $type)
                ->unresolved()
                ->first();

            if ($state['active']) {
                // Only insert a new alert if one isn't already active for this condition
                if (!$existingAlert) {
                    SystemAlert::create([
                        'device_id'      => $deviceId,
                        'sensor_log_id'  => $sensorLogId,
                        'condition_type' => $type,
                        'message'        => $state['message'],
                        'is_resolved'    => false,
                    ]);
                }
            } elseif ($existingAlert) {
                // Auto-resolve once sensor readings return to normal
                $existingAlert->update([
                    'is_resolved' => true,
                ]);
            }
        }
    }
}
=======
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
