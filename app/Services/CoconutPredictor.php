<?php

namespace App\Services;

class CoconutPredictor
{
    public static function predict(float $temperature, float $humidity, float $soilMoisture, int $rainStatus): array
    {
        $input = [$temperature, $humidity, $soilMoisture, (float) $rainStatus];

        $pumpA = self::toBool(self::predict_pump_a($input));
        $mistB = self::toBool(self::predict_mist_b($input));
        $fanC  = self::toBool(self::predict_fan_c($input));
        $lampD = self::toBool(self::predict_lamp_d($input));
        $roofE = self::toBool(self::predict_roof_e($input));

        return [
            'ml_regime' => self::classifyRegime($rainStatus, $pumpA, $mistB, $fanC, $lampD),
            'pump_a'    => $pumpA,
            'mist_b'    => $mistB,
            'fan_c'     => $fanC,
            'lamp_d'    => $lampD,
            'roof_e'    => $roofE,
        ];
    }

    private static function toBool(array $scores): bool
    {
        return $scores[1] > $scores[0];
    }

    private static function classifyRegime(int $rainStatus, bool $pumpA, bool $mistB, bool $fanC, bool $lampD): string
    {
        if ($rainStatus === 1) {
            return $pumpA ? 'Rain Override + Irrigation' : 'Rain Protection';
        }
        if ($mistB && $fanC) {
            return $pumpA ? 'Heat Stress + Dry Soil' : 'Heat & Low-Humidity Cooling';
        }
        if ($fanC) {
            return $pumpA ? 'High Temp + Dry Soil' : 'Thermal Exhaust';
        }
        if ($lampD) {
            return $pumpA ? 'Cold Stress + Dry Soil' : 'Cold Warming';
        }
        if ($pumpA) {
            return 'Soil Irrigation';
        }

        return 'Optimal';
    }

    private static function predict_pump_a(array $input) {
    $var0 = array();
    if ($input[2] <= 40.0) {
        $var0 = array(0.0, 1.0);
    } else {
        $var0 = array(1.0, 0.0);
    }
    return $var0;
}

    private static function predict_mist_b(array $input) {
    $var0 = array();
    if ($input[0] <= 32.0) {
        $var0 = array(1.0, 0.0);
    } else {
        if ($input[1] <= 60.0) {
            $var0 = array(0.0, 1.0);
        } else {
            $var0 = array(1.0, 0.0);
        }
    }
    return $var0;
}

    private static function predict_fan_c(array $input) {
    $var0 = array();
    if ($input[0] <= 32.0) {
        $var0 = array(1.0, 0.0);
    } else {
        $var0 = array(0.0, 1.0);
    }
    return $var0;
}

    private static function predict_lamp_d(array $input) {
    $var0 = array();
    if ($input[0] <= 25.5) {
        $var0 = array(0.0, 1.0);
    } else {
        $var0 = array(1.0, 0.0);
    }
    return $var0;
}

    private static function predict_roof_e(array $input) {
    $var0 = array();
    if ($input[3] <= 0.5) {
        $var0 = array(0.0, 1.0);
    } else {
        $var0 = array(1.0, 0.0);
    }
    return $var0;
}

}
