<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreClienteRequest;
use App\Http\Requests\Api\V1\UpdateClienteRequest;
use App\Http\Resources\Api\V1\ClienteResource;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ClienteController extends Controller
{
    use AuthorizesRequests;

    /**
     * Listar clientes con filtros y paginación.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Cliente::class);

        $query = Cliente::query();

        if ($request->filled('buscar')) {
            $query->where(
                'Nombre',
                'like',
                '%' . $request->buscar . '%'
            );
        }

        if ($request->filled('Tipo')) {
            $query->where('Tipo', $request->Tipo);
        }

        if ($request->filled('Contacto')) {
            $query->where(
                'Contacto',
                'like',
                '%' . $request->Contacto . '%'
            );
        }

        $clientes = $query
            ->withCount('producciones')
            ->orderBy('ID_cliente', 'desc')
            ->paginate(10)
            ->withQueryString();

        return ClienteResource::collection($clientes);
    }

    /**
     * Registrar un cliente.
     */
    public function store(StoreClienteRequest $request)
    {
        $this->authorize('create', Cliente::class);

        $cliente = Cliente::create($request->validated());

        return (new ClienteResource($cliente))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Consultar un cliente específico.
     */
    public function show(string $id)
    {
        $cliente = Cliente::with('producciones')
            ->withCount('producciones')
            ->findOrFail($id);

        $this->authorize('view', $cliente);

        return new ClienteResource($cliente);
    }

    /**
     * Actualizar un cliente.
     */
    public function update(UpdateClienteRequest $request, string $id)
    {
        $cliente = Cliente::findOrFail($id);

        $this->authorize('update', $cliente);

        $cliente->update($request->validated());

        $cliente->load('producciones')
            ->loadCount('producciones');

        return new ClienteResource($cliente);
    }

    /**
     * Eliminar un cliente.
     */
    public function destroy(string $id)
    {
        $cliente = Cliente::findOrFail($id);

        $this->authorize('delete', $cliente);

        $cliente->delete();

        return response()->json([
            'message' => 'Cliente eliminado correctamente.',
        ], 200);
    }
}