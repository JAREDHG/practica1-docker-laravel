<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// 1. Ruta de Login protegida contra ataques de diccionario (5 intentos)
Route::middleware('throttle:login')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

// 2. Ruta de API general protegida (60 peticiones por min)
Route::middleware('throttle:api')->group(function () {
    Route::get('/productos', function() {
        return response()->json(['mensaje' => 'Lista de productos segura']);
    });
});

// 3. Ruta sensible súper estricta (3 intentos por hora)
Route::middleware('throttle:sensible')->post('/password/reset', function() {
    return response()->json(['mensaje' => 'Enlace de recuperación de contraseña simulado']);
});