<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Searchable
{
    public function scopeSearch(Builder $query, ?string $search, array $columns = []): Builder
    {
        if (blank($search)) {
            return $query;
        }

        $columns = $columns ?: $this->searchable ?? [];

        if (empty($columns)) {
            return $query;
        }

        $query->where(function (Builder $q) use ($search, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'like', "%{$search}%");
            }
        });

        return $query;
    }

    public function scopeFilterBy(Builder $query, array $filters): Builder
    {
        foreach ($filters as $key => $value) {
            if (blank($value)) {
                continue;
            }

            if (method_exists($this, 'scope' . ucfirst($key))) {
                $query->{$key}($value);
            } elseif (in_array($key, $this->filterable ?? [])) {
                if (is_array($value)) {
                    $query->whereIn($key, $value);
                } else {
                    $query->where($key, $value);
                }
            }
        }

        return $query;
    }
}
