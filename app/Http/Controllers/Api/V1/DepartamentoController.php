<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ApiColombiaService;
use Illuminate\Http\JsonResponse;
use RuntimeException;

class DepartamentoController extends Controller
{
    protected ApiColombiaService $apiColombiaService;

    public function __construct(ApiColombiaService $apiColombiaService)
    {
        $this->apiColombiaService = $apiColombiaService;
    }

    /**
     * Listar los departamentos de Colombia.
     */
    public function index(): JsonResponse
    {
        try {
            $departamentos = $this->apiColombiaService->obtenerDepartamentos();

            return response()->json([
                'success' => true,
                'message' => 'Departamentos consultados correctamente.',
                'data' => $departamentos,
            ], 200);

        } catch (RuntimeException $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 503);
        }
    }
}