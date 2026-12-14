<?php

namespace App\Http\Controllers\Api\Concerns;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

trait ManagesCatalogResource
{
    protected function catalogModel(): string
    {
        return static::MODEL;
    }

    protected function catalogKey(): string
    {
        return static::KEY;
    }

    protected function catalogRules(bool $partial = false): array
    {
        $rules = static::RULES;

        if ($partial) {
            foreach ($rules as $field => $rule) {
                $rules[$field] = preg_replace(
                    '/(^|\|)required(?=\||$)/',
                    '$1sometimes',
                    $rule
                );
            }
        }

        return $rules;
    }

    public function index(Request $request)
    {
        $model = $this->catalogModel();
        $query = $model::query();

        if ($request->filled('buscar')) {
            $term = (string) $request->input('buscar');
            $columns = static::SEARCH;

            $query->where(function ($q) use ($columns, $term) {
                foreach ($columns as $i => $column) {
                    if ($i === 0) {
                        $q->where($column, 'like', "%{$term}%");
                    } else {
                        $q->orWhere($column, 'like', "%{$term}%");
                    }
                }
            });
        }

        foreach (static::FILTERS as $field) {
            if ($request->filled($field)) {
                $query->where($field, $request->input($field));
            }
        }

        $perPage = min(
            max((int) $request->input('per_page', 10), 1),
            100
        );

        $page = $query
            ->orderBy($this->catalogKey(), 'desc')
            ->paginate($perPage)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'data' => $page->items(),
            'meta' => [
                'current_page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
                'per_page' => $page->perPage(),
                'total' => $page->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->catalogRules());

        $model = $this->catalogModel();
        $item = $model::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Registro creado correctamente.',
            'data' => $item,
        ], 201);
    }

    public function show(string $id)
    {
        $model = $this->catalogModel();
        $item = $model::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $item,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $model = $this->catalogModel();
        $item = $model::findOrFail($id);

        $data = $request->validate($this->catalogRules(true));

        $item->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Registro actualizado correctamente.',
            'data' => $item->fresh(),
        ]);
    }

    public function destroy(string $id)
    {
        $model = $this->catalogModel();
        $item = $model::findOrFail($id);

        try {
            $item->delete();
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede eliminar el registro porque está relacionado con otros datos.',
            ], 409);
        }

        return response()->json([
            'success' => true,
            'message' => 'Registro eliminado correctamente.',
        ]);
    }
}
