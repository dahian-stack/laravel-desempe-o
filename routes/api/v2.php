<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V2\ProduccionController;

/*
|--------------------------------------------------------------------------
| API v2
|--------------------------------------------------------------------------
| Cambios de contrato frente a la v1 (la v1 sigue funcionando igual):
|  - La paginación viaja en el objeto "pagination" (page, per_page, total,
|    last_page, has_more) en lugar de "meta" y "links" de Laravel.
|  - Cada producción trae campos calculados: presupuesto.porcentaje_usado,
|    fechas.dias_restantes y el arreglo "alertas".
|  - Parámetros nuevos: per_page (1 a 100) y sort (id, titulo, presupuesto,
|    fecha_inicio, fecha_fin, con "-" para descendente).
|  - Fechas en formato ISO-8601 y sello "meta.generated_at".
*/

Route::prefix('v2')->group(function () {

    Route::get('/', function () {
        return response()->json([
            'version' => '2.0',
            'message' => 'API MEDIAPRO v2 funcionando correctamente',
            'changes_from_v1' => [
                'La paginación se devuelve en el objeto pagination.',
                'Los recursos incluyen presupuesto.porcentaje_usado, fechas.dias_restantes y alertas.',
                'Se agregan los parámetros per_page y sort.',
                'Las fechas se devuelven en formato ISO-8601.',
            ],
            'endpoints' => [
                'producciones' => '/api/v2/producciones',
                'produccion' => '/api/v2/producciones/{id}',
            ],
        ]);
    })->name('api.v2.index');

    Route::middleware('auth:sanctum')->group(function () {

        Route::middleware('role:admin')->group(function () {

            Route::get('/producciones', [ProduccionController::class, 'index'])
                ->name('api.v2.producciones.index');

            Route::get('/producciones/{id}', [ProduccionController::class, 'show'])
                ->name('api.v2.producciones.show');

        });

    });

});
