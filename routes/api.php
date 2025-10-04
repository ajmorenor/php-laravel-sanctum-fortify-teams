<?php
/*
| API Routes
|--------------------------------------------------------------------------
|
| Aquí defines las rutas de la API. Estas rutas se cargan mediante el
| RouteServiceProvider y se asignan al grupo de middleware "api".
|
*/
use Illuminate\Support\Facades\Route;

// Rutas públicas (sin autenticación)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas con autenticación Sanctum
Route::middleware('auth:sanctum')->group(function () {
    // Obtener usuario autenticado
    Route::get('/user', function (Request $request) {
        return response()->json($request->user());
    });

    // Rutas para autenticación de dos factores (2FA)
    Route::get('/two-factor-qr-code', [AuthController::class, 'twoFactorQrCode']);
    Route::post('/two-factor-enable', [AuthController::class, 'enableTwoFactor']);
    Route::post('/two-factor-disable', [AuthController::class, 'disableTwoFactor']);

    // Rutas para gestión de equipos (teams)
    Route::apiResource('teams', TeamController::class)->only(['index', 'store', 'show']);

    // Logout (revocar token actual)
    Route::post('/logout', [AuthController::class, 'logout']);
});
