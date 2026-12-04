<?php

declare(strict_types=1);

namespace App\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseRepository implements BaseRepositoryInterface
{
    protected Model $model;

    public function __construct()
    {
        $this->model = app($this->model());
    }

    abstract protected function model(): string;

    protected function query(): Builder
    {
        return $this->model->newQuery();
    }

    public function getAll(array $filters = []): Collection|LengthAwarePaginator
    {
        $query = $this->query();

        if (method_exists($this->model, 'scopeFilterBy')) {
            $query->filterBy($filters);
        }

        if (method_exists($this->model, 'scopeSearch')) {
            $query->search(
                $filters['search'] ?? null,
                $this->searchableColumns() ?? []
            );
        }

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate(min(max($perPage, 1), 100));
    }

    public function findById(int $id): ?Model
    {
        return $this->query()->find($id);
    }

    public function create(array $data): Model
    {
        return $this->query()->create($data);
    }

    public function update(int $id, array $data): Model
    {
        $model = $this->findByIdOrFail($id);
        $model->update($data);
        return $model->fresh();
    }

    public function delete(int $id): bool
    {
        return $this->query()->findOrFail($id)->delete();
    }

    public function restore(int $id): bool
    {
        return $this->query()->onlyTrashed()->findOrFail($id)->restore();
    }

    public function forceDelete(int $id): bool
    {
        return $this->query()->onlyTrashed()->findOrFail($id)->forceDelete();
    }

    protected function findByIdOrFail(int $id): Model
    {
        return $this->query()->findOrFail($id);
    }

    protected function searchableColumns(): array
    {
        return [];
    }
}
