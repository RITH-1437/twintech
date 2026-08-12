<?php

namespace App\Services;

use App\DTO\Request\Store\StoreRequestDTO;
use App\DTO\Request\Store\UpdateStoreRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\Store;
use App\Repositories\Contracts\StoreRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class StoreService extends BaseService
{
    protected StoreRepositoryContract $repository;

    public function __construct(StoreRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function paginate(int $perPage = 20, bool $activeOnly = false): LengthAwarePaginator
    {
        $query = $this->repository->newQuery();

        if ($activeOnly) {
            $query->where('is_active', true);
        }

        return $query->paginate($perPage);
    }

    public function show(int $id): Store
    {
        $store = $this->repository->find($id);

        if ($store === null) {
            throw new NotFoundException('Store not found');
        }

        return $store;
    }

    public function create(StoreRequestDTO $dto): Store
    {
        return $this->repository->create($dto->toArray());
    }

    public function update(int $id, UpdateStoreRequestDTO $dto): Store
    {
        $store = $this->repository->update($id, $dto->toArray());

        if ($store === null) {
            throw new NotFoundException('Store not found');
        }

        return $store;
    }

    public function delete(int $id): void
    {
        $deleted = $this->repository->delete($id);

        if (! $deleted) {
            throw new NotFoundException('Store not found');
        }
    }

    public function employeesOf(int $id): Collection
    {
        $this->show($id);

        return $this->repository->employeesOf($id);
    }
}
