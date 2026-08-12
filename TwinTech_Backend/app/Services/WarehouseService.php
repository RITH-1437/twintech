<?php

namespace App\Services;

use App\DTO\Request\Warehouse\UpdateWarehouseRequestDTO;
use App\DTO\Request\Warehouse\WarehouseRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\Warehouse;
use App\Repositories\Contracts\WarehouseRepositoryContract;
use Illuminate\Pagination\LengthAwarePaginator;

class WarehouseService extends BaseService
{
    protected WarehouseRepositoryContract $repository;

    public function __construct(WarehouseRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->newQuery()
            ->with('store')
            ->paginate($perPage);
    }

    public function show(int $id): Warehouse
    {
        $warehouse = $this->repository->find($id, ['*'], ['store']);

        if ($warehouse === null) {
            throw new NotFoundException('Warehouse not found');
        }

        return $warehouse;
    }

    public function create(WarehouseRequestDTO $dto): Warehouse
    {
        return $this->repository->create($dto->toArray());
    }

    public function update(int $id, UpdateWarehouseRequestDTO $dto): Warehouse
    {
        $warehouse = $this->repository->update($id, $dto->toArray());

        if ($warehouse === null) {
            throw new NotFoundException('Warehouse not found');
        }

        return $warehouse;
    }

    public function delete(int $id): void
    {
        $deleted = $this->repository->delete($id);

        if (! $deleted) {
            throw new NotFoundException('Warehouse not found');
        }
    }
}
