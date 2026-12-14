<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\DepartamentoController;
use App\Http\Controllers\Api\V2\ClienteController;
use App\Http\Controllers\Api\V2\DashboardController;
use App\Http\Controllers\Api\V2\EscenaController;
use App\Http\Controllers\Api\V2\MisProduccionesController;
use App\Http\Controllers\Api\V2\PlanRodajeController;
use App\Http\Controllers\Api\V2\ProduccionController;
use App\Http\Controllers\Api\V2\ReporteController;
use App\Http\Controllers\Api\V2\PersonalController;
use App\Http\Controllers\Api\V2\EquipoTecnicoController;
use App\Http\Controllers\Api\V2\LocalizacionController;

/*
|--------------------------------------------------------------------------
| MEDIAPRO API V2
|--------------------------------------------------------------------------
| V1 permanece intacta. V2 usa un contrato consistente:
| success, version, data y pagination para listados.
| Se reutilizan autenticación Sanctum y consulta externa de departamentos,
| ya que su contrato no requiere cambios entre versiones.
*/

Route::prefix('v2')->name('api.v2.')->group(function () {

    Route::get('/', fn () => response()->json([
        'success' => true,
        'message' => 'API MEDIAPRO v2 funcionando correctamente.',
        'version' => '2.0.0',
        'contract' => 'success + data + pagination',
    ]))->name('index');

    // Autenticación
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1');

    Route::middleware('auth:sanctum')->group(function () {

        // Sesión y datos generales
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::get('/departamentos', [DepartamentoController::class, 'index']);

        // Funcionalidades del cliente
        Route::middleware('role:cliente')->group(function () {

            Route::get('/mis-producciones', [MisProduccionesController::class, 'index'])
                ->name('mis-producciones.index');

            Route::get('/mis-producciones/{id}', [MisProduccionesController::class, 'show'])
                ->name('mis-producciones.show');
        });

        // Funcionalidades del administrador
        Route::middleware('role:admin')->group(function () {

            // Clientes
            Route::apiResource('clientes', ClienteController::class);

            // Producciones
            Route::apiResource('producciones', ProduccionController::class);

            // Planes de rodaje
            Route::apiResource('planes-rodaje', PlanRodajeController::class);

            // Escenas
            Route::apiResource('escenas', EscenaController::class);

            // Personal
            Route::apiResource('personal', PersonalController::class);

            // Equipos técnicos
            Route::apiResource('equipos-tecnicos', EquipoTecnicoController::class);

            // Localizaciones
            Route::apiResource('localizaciones', LocalizacionController::class);

            // Dashboard
            Route::get('/dashboard/resumen', [DashboardController::class, 'resumen'])
                ->name('dashboard.resumen');

            // Reportes
            Route::get('/reportes/producciones/excel', [ReporteController::class, 'excel'])
                ->name('reportes.producciones.excel');

            Route::get('/reportes/producciones/pdf', [ReporteController::class, 'pdf'])
                ->name('reportes.producciones.pdf');
        });
    });
});
