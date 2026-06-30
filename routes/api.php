<?php

use Illuminate\Http\Request; // <-- ASEGÚRATE DE AGREGAR ESTA LÍNEA
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Ruta pública para hacer login
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Ruta de prueba para verificar que el token funciona
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});