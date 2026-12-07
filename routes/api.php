<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PreferenceController;
use App\Http\Controllers\Api\TrajetController;
use App\Http\Controllers\Api\VilleController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::get('/villes', [VilleController::class, 'index']);
Route::get('/preferences', [PreferenceController::class, 'index']);
Route::get('/trajets', [TrajetController::class, 'index']);
Route::get('/trajets/{trajet}', [TrajetController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/trajets', [TrajetController::class, 'store']);
    Route::put('/trajets/{trajet}', [TrajetController::class, 'update']);
    Route::patch('/trajets/{trajet}', [TrajetController::class, 'update']);
    Route::delete('/trajets/{trajet}', [TrajetController::class, 'destroy']);
});
