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

            Route::apiResource('personal', \App\Http\Controllers\Api\V1\PersonalController::class
            )->names([
                'index' => 'api.v1.personal.index', 
                'store' => 'api.v1.personal.store', 
                'show' => 'api.v1.personal.show',
                'update' => 'api.v1.personal.update', 
                'destroy' => 'api.v1.personal.destroy',
            ]);
            

            Route::apiResource(
                'equipos-tecnicos', \App\Http\Controllers\Api\V1\EquipoTecnicoController::class
            )->names([
                'index' => 'api.v1.equipos-tecnicos.index', 
                'store' => 'api.v1.equipos-tecnicos.store', 
                'show' => 'api.v1.equipos-tecnicos.show',
                'update' => 'api.v1.equipos-tecnicos.update', 
                'destroy' => 'api.v1.equipos-tecnicos.destroy'
            ]);
            
            Route::apiResource(
            'localizaciones', \App\Http\Controllers\Api\V1\LocalizacionController::class
            )->names([
                'index' => 'api.v1.localizaciones.index', 
                'store' => 'api.v1.localizaciones.store', 
                'show' => 'api.v1.localizaciones.show',
                'update' => 'api.v1.localizaciones.update', 
                'destroy' => 'api.v1.localizaciones.destroy',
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

        });

    });

});
// Registrar la API v2 sin modificar las rutas ni contratos de v1.
require __DIR__ . '/api/v2.php';
