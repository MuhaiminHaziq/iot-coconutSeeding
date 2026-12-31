<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\SensorLog;
use App\Models\SystemAlert;
use App\Services\CoconutPredictor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TelemetryController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        if ($request->header('X-API-Key') !== env('ESP32_API_KEY')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'device_id'            => 'nullable|integer|exists:devices,id',
            'temperature'          => 'required|numeric|between:-10,80',
            'humidity'             => 'required|numeric|between:0,100',
            'soil_moisture'        => 'required|numeric|between:0,100',
            'rain_status'          => 'required|integer|in:0,1',
            'wifi_ssid'            => 'nullable|string|max:64',
            'wifi_rssi'            => 'nullable|integer|between:-120,0',
            'wifi_networks'        => 'nullable|array|max:20',
            'wifi_networks.*.ssid' => 'required_with:wifi_networks|string|max:64',
            'wifi_networks.*.rssi' => 'nullable|integer|between:-120,0',
            'wifi_networks.*.open' => 'nullable|boolean',
            'wifi_apply_status'    => 'nullable|string|in:applied,failed',
        ]);

        // 1. Locate device (defaults to first registered device if device_id is omitted)
        $device = isset($validated['device_id'])
            ? Device::find($validated['device_id'])
            : Device::first();

        if (! $device) {
            return response()->json([
                'status'  => 'error',
                'message' => 'No device record found in the devices table.',
            ], 422);
        }

        // 2. Update heartbeat and optional Wi-Fi status/scan data
        $deviceUpdate = [
            'last_seen_at' => now(),
        ];

        if (array_key_exists('wifi_ssid', $validated) && $validated['wifi_ssid'] !== null && $validated['wifi_ssid'] !== '') {
            $deviceUpdate['wifi_ssid'] = $validated['wifi_ssid'];
        }
        if (array_key_exists('wifi_rssi', $validated) && $validated['wifi_rssi'] !== null) {
            $deviceUpdate['wifi_rssi'] = (int) $validated['wifi_rssi'];
        }
        if (array_key_exists('wifi_networks', $validated) && is_array($validated['wifi_networks'])) {
            $deviceUpdate['wifi_scan_results'] = array_values($validated['wifi_networks']);
        }
        if (! empty($validated['wifi_apply_status'])) {
            $deviceUpdate['wifi_update_status']    = $validated['wifi_apply_status'];
            $deviceUpdate['pending_wifi_ssid']     = null;
            $deviceUpdate['pending_wifi_password'] = null;
        }

        $device->update($deviceUpdate);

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

        // 7. Return clean 0/1 commands back to the ESP32 (+ optional queued Wi-Fi switch)
        $responsePayload = [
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
        ];

        if ($device->wifi_update_status === 'pending' && ! empty($device->pending_wifi_ssid)) {
            $pendingPassword = '';
            try {
                $pendingPassword = (string) ($device->pending_wifi_password ?? '');
            } catch (\Throwable) {
                $pendingPassword = '';
            }

            $responsePayload['wifi_command'] = [
                'ssid'     => $device->pending_wifi_ssid,
                'password' => $pendingPassword,
            ];
        }

        return response()->json($responsePayload, 201);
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
                if (! $existingAlert) {
                    SystemAlert::create([
                        'device_id'      => $deviceId,
                        'sensor_log_id'  => $sensorLogId,
                        'condition_type' => $type,
                        'message'        => $state['message'],
                        'is_resolved'    => false,
                    ]);
                }
            } elseif ($existingAlert) {
                $existingAlert->update([
                    'is_resolved' => true,
                ]);
            }
        }
    }
}