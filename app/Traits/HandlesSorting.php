<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

trait HandlesSorting
{
    protected function applySorting(Builder $query, Request $request, array $allowedColumns, string $defaultColumn = 'created_at', string $defaultDir = 'desc'): Builder
    {
        $sortBy = $request->input('sort_by', $defaultColumn);
        $sortDir = strtolower($request->input('sort_dir', $defaultDir));

        if (!in_array($sortBy, $allowedColumns)) {
            $sortBy = $defaultColumn;
        }

        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = $defaultDir;
        }

        return $query->orderBy($sortBy, $sortDir);
    }

    protected function applySearch(Builder $query, ?string $search, array $columns): Builder
    {
        if (!$search) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($search, $columns) {
            foreach ($columns as $column) {
                if (str_contains($column, '.')) {
                    [$relation, $field] = explode('.', $column, 2);
                    $q->orWhereHas($relation, function (Builder $rq) use ($field, $search) {
                        $rq->where($field, 'like', "%{$search}%");
                    });
                } else {
                    $q->orWhere($column, 'like', "%{$search}%");
                }
            }
        });
    }

    protected function getSortUrl(Request $request, string $column): string
    {
        $currentSort = $request->input('sort_by');
        $currentDir = $request->input('sort_dir', 'desc');

        $newDir = ($currentSort === $column && $currentDir === 'asc') ? 'desc' : 'asc';

        return $request->fullUrlWithQuery([
            'sort_by' => $column,
            'sort_dir' => $newDir,
        ]);
    }

    protected function sortIcon(Request $request, string $column): string
    {
        if ($request->input('sort_by') !== $column) {
            return '↕';
        }

        return $request->input('sort_dir', 'desc') === 'asc' ? '↑' : '↓';
    }
}
