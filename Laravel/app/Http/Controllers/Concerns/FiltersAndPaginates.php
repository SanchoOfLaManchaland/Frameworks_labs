<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

trait FiltersAndPaginates
{
    protected function filterAndPaginate(
        Request $request,
        Builder $query,
        array $like = [],
        array $exact = [],
        array $dates = [],
    ): JsonResponse {
        foreach ($like as $field) {
            if ($request->filled($field)) {
                $query->where($field, 'like', '%' . $request->query($field) . '%');
            }
        }

        foreach ($exact as $field) {
            if ($request->filled($field)) {
                $query->where($field, $request->query($field));
            }
        }

        foreach ($dates as $field) {
            if ($request->filled($field)) {
                $query->whereDate($field, $request->query($field));
            }
        }

        $perPage = max(1, min((int) $request->query('itemsPerPage', 10), 100));
        $paginator = $query->orderBy('id')->paginate($perPage);

        return response()->json([
            'data' => $paginator->items(),
            'meta' => [
                'page' => $paginator->currentPage(),
                'itemsPerPage' => $paginator->perPage(),
                'total' => $paginator->total(),
                'totalPages' => $paginator->lastPage(),
            ],
        ]);
    }
}
