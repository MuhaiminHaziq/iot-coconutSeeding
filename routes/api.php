<?php

use App\Http\Controllers\Api\TelemetryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TelemetryController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/telemetry', [TelemetryController::class, 'store']);
Route::post('/sensor-data', [TelemetryController::class, 'store']);
Route::post('/esp32/sync', [TelemetryController::class, 'sync']);
