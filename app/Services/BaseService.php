<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

abstract class BaseService
{
    protected BaseRepositoryInterface $repository;

    public function __construct()
    {
        $this->repository = app($this->repository());
    }

    abstract protected function repository(): string;

    public function getAll(array $filters = []): mixed
    {
        return $this->repository->getAll($filters);
    }

    public function findById(int $id): ?Model
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): Model
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): Model
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    protected function transaction(callable $callback): mixed
    {
        return \DB::transaction($callback);
    }
}
