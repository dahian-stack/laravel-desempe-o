<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V2\StoreClienteRequest;
use App\Http\Requests\Api\V2\UpdateClienteRequest;
use App\Http\Resources\Api\V2\ClienteResource;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ClienteController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Cliente::class);

        $perPage = min(max($request->integer('per_page', 10), 1), 100);
        $query = Cliente::query()->withCount('producciones');

        if ($request->filled('buscar')) {
            $query->where('Nombre', 'like', '%' . $request->input('buscar') . '%');
        }

        foreach (['Tipo', 'Contacto'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, 'like', '%' . $request->input($filter) . '%');
            }
        }

        $page = $query->orderByDesc('ID_cliente')->paginate($perPage)->withQueryString();

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'data' => $page->getCollection()
                ->map(fn (Cliente $cliente) => (new ClienteResource($cliente))->resolve($request))
                ->values(),
            'pagination' => [
                'page' => $page->currentPage(),
                'pages' => $page->lastPage(),
                'per_page' => $page->perPage(),
                'total_items' => $page->total(),
                'has_more' => $page->hasMorePages(),
            ],
        ]);
    }

    public function store(StoreClienteRequest $request): JsonResponse
    {
        $this->authorize('create', Cliente::class);
        $cliente = Cliente::create($request->validated())->loadCount('producciones');

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'message' => 'Cliente creado correctamente.',
            'data' => (new ClienteResource($cliente))->resolve($request),
        ], 201);
    }

    public function show(string $id, Request $request): JsonResponse
    {
        $cliente = Cliente::with('producciones')->withCount('producciones')->findOrFail($id);
        $this->authorize('view', $cliente);

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'data' => (new ClienteResource($cliente))->resolve($request),
        ]);
    }

    public function update(UpdateClienteRequest $request, string $id): JsonResponse
    {
        $cliente = Cliente::findOrFail($id);
        $this->authorize('update', $cliente);
        $cliente->update($request->validated());
        $cliente->load('producciones')->loadCount('producciones');

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'message' => 'Cliente actualizado correctamente.',
            'data' => (new ClienteResource($cliente))->resolve($request),
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $cliente = Cliente::findOrFail($id);
        $this->authorize('delete', $cliente);
        $cliente->delete();

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'message' => 'Cliente eliminado correctamente.',
            'data' => null,
        ]);
    }
}
