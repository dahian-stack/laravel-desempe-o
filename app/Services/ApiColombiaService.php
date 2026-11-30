<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\ConnectionException;
use RuntimeException;

class ApiColombiaService
{
    /**
     * Obtener los departamentos de Colombia.
     */
    public function obtenerDepartamentos(): array
    {
        return Cache::remember('api_colombia_departamentos', now()->addHours(24), function () {

            try {
                $respuesta = Http::acceptJson()
                    ->timeout(10)
                    ->retry(3, 500)
                    ->get(config('services.api_colombia.url'));

                $respuesta->throw();

                return $respuesta->json();

            } catch (\Throwable $e) {

                Log::error('Error al consultar la API Colombia', [
                    'servicio' => 'API Colombia',
                    'endpoint' => '/api/v1/Department',
                    'error' => $e->getMessage(),
                ]);

                throw new RuntimeException(
                    'No fue posible consultar los departamentos de Colombia en este momento.'
                );
            }
        });
    }
}
