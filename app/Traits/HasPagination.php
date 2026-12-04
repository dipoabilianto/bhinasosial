<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Pagination\LengthAwarePaginator;

trait HasPagination
{
    public function paginateFromRequest(array $options = []): LengthAwarePaginator
    {
        $perPage = request()->integer('per_page', $options['per_page'] ?? 15);
        $perPage = min(max($perPage, 1), 100);

        return $this->paginate($perPage);
    }
}
