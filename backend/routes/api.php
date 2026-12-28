<?php

use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\PerfilController;
use App\Http\Controllers\Api\V1\RegistroController;
use App\Http\Controllers\Api\V1\SessaoController;
use App\Http\Middleware\ApenasVisitante;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/health', HealthController::class);

    Route::post('/registro', RegistroController::class)
        ->middleware(['throttle:registro', ApenasVisitante::class]);
    Route::post('/entrar', [SessaoController::class, 'entrar'])
        ->middleware(['throttle:entrar', ApenasVisitante::class]);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/sair', [SessaoController::class, 'sair']);
        Route::get('/perfil', PerfilController::class);
    });
});
