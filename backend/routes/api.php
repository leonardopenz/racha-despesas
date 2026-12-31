<?php

use App\Http\Controllers\Api\V1\EventoController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\ParticipanteController;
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

        Route::get('/eventos', [EventoController::class, 'index']);
        Route::post('/eventos', [EventoController::class, 'store']);

        // A policy roda antes da validação e antes de procurar o participante.
        Route::prefix('eventos/{evento}')->whereNumber(['evento', 'participante'])->group(function () {
            Route::get('/', [EventoController::class, 'show'])->can('view', 'evento');
            Route::put('/', [EventoController::class, 'update'])->can('update', 'evento');
            Route::delete('/', [EventoController::class, 'destroy'])->can('delete', 'evento');
            Route::post('/participantes', [ParticipanteController::class, 'store'])->can('update', 'evento');
            Route::delete('/participantes/{participante}', [ParticipanteController::class, 'destroy'])
                ->can('update', 'evento');
        });
    });
});
