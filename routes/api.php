<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProduccionController;
use App\Http\Controllers\Api\V1\MisProduccionesController;
use App\Http\Controllers\Api\V1\PlanRodajeController;
use App\Http\Controllers\Api\V1\ClienteController;
use App\Http\Controllers\Api\V1\DepartamentoController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\EscenaController;
use App\Http\Controllers\Api\V1\ReporteController;

Route::prefix('v1')->group(function () {

    // Ruta de bienvenida (pública)
    Route::get('/', function () {
        return response()->json([
            'success' => true,
            'message' => 'API MEDIAPRO funcionando correctamente',
            'version' => '1.0.0',
            'endpoints' => [
                'departamentos' => '/api/v1/departamentos',
                'login' => '/api/v1/login',
                'producciones' => '/api/v1/producciones',
                'clientes' => '/api/v1/clientes',
                'planes_rodaje' => '/api/v1/planes-rodaje',
                'reporte_excel' => '/api/v1/reportes/producciones/excel',
                'reporte_pdf' => '/api/v1/reportes/producciones/pdf',
            ],
        ]);
    })->name('api.v1.index');

    // Autenticación (única ruta pública, con límite estricto)
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    // Registro de nuevos clientes (pública, con límite estricto)
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1');

    // Todo lo demás requiere token
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        // API pública integrada (API Colombia), ahora protegida con token
        Route::get('/departamentos', [DepartamentoController::class, 'index'])
            ->name('api.v1.departamentos.index');

        // Rutas solo para clientes
        Route::middleware('role:cliente')->group(function () {

            Route::get('/mis-producciones', [
                MisProduccionesController::class, 'index'
            ]);

            Route::get('/mis-producciones/{id}', [
                MisProduccionesController::class, 'show'
            ]);

        });

        // Rutas solo para administradores
        Route::middleware('role:admin')->group(function () {

            Route::apiResource(
                'planes-rodaje',
                PlanRodajeController::class
            )->names([
                'index' => 'api.v1.planes-rodaje.index',
                'store' => 'api.v1.planes-rodaje.store',
                'show' => 'api.v1.planes-rodaje.show',
                'update' => 'api.v1.planes-rodaje.update',
                'destroy' => 'api.v1.planes-rodaje.destroy',
            ]);

            Route::apiResource(
                'producciones',
                ProduccionController::class
            )->names([
                'index' => 'api.v1.producciones.index',
                'store' => 'api.v1.producciones.store',
                'show' => 'api.v1.producciones.show',
                'update' => 'api.v1.producciones.update',
                'destroy' => 'api.v1.producciones.destroy',
            ]);

            Route::apiResource(
                'escenas',
                EscenaController::class
            )->names([
                'index' => 'api.v1.escenas.index',
                'store' => 'api.v1.escenas.store',
                'show' => 'api.v1.escenas.show',
                'update' => 'api.v1.escenas.update',
                'destroy' => 'api.v1.escenas.destroy',
            ]);


            // Antes estaba fuera de este grupo
            Route::apiResource(
                'clientes',
                ClienteController::class
            )->names([
                'index' => 'api.v1.clientes.index',
                'store' => 'api.v1.clientes.store',
                'show' => 'api.v1.clientes.show',
                'update' => 'api.v1.clientes.update',
                'destroy' => 'api.v1.clientes.destroy',
            ]);

            Route::get('/dashboard/resumen', [DashboardController::class, 'resumen'])
                ->name('api.v1.dashboard.resumen');

            // Reportes exportables con filtros (Excel y PDF)
            Route::get('/reportes/producciones/excel', [ReporteController::class, 'excel'])
                ->name('api.v1.reportes.producciones.excel');

            Route::get('/reportes/producciones/pdf', [ReporteController::class, 'pdf'])
                ->name('api.v1.reportes.producciones.pdf');

        });

    });

});

// API v2: se registra aparte y no modifica ninguna ruta de la v1.
require __DIR__ . '/v2.php';
