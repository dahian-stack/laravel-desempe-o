<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreClienteRequest;
use App\Http\Requests\Api\V1\UpdateClienteRequest;
use App\Http\Resources\Api\V1\ClienteResource;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Listar clientes con filtros y paginación.
     */
    public function index(Request $request)
    {
        $query = Cliente::query();

        // Buscar por nombre.
        if ($request->filled('buscar')) {
            $query->where(
                'Nombre',
                'like',
                '%' . $request->buscar . '%'
            );
        }

        // Filtrar por tipo.
        if ($request->filled('Tipo')) {
            $query->where('Tipo', $request->Tipo);
        }

        // Filtrar por contacto.
        if ($request->filled('Contacto')) {
            $query->where(
                'Contacto',
                'like',
                '%' . $request->Contacto . '%'
            );
        }

        // Contar producciones relacionadas.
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

        return new ClienteResource($cliente);
    }

    /**
     * Actualizar un cliente.
     */
    public function update(UpdateClienteRequest $request, string $id)
    {
        $cliente = Cliente::findOrFail($id);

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

        $cliente->delete();

        return response()->json([
            'message' => 'Cliente eliminado correctamente.',
        ], 200);
    }
}