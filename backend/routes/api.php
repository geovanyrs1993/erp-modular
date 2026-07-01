<?php

use App\Core\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// --- Autenticacion (publicas) ---
Route::post('/login', [AuthController::class, 'login']);

// --- Rutas autenticadas ---
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    require __DIR__.'/api/inventario.php';
    require __DIR__.'/api/facturacion.php';
    require __DIR__.'/api/finanzas.php';
    require __DIR__.'/api/rrhh.php';
});
