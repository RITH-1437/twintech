<?php

namespace App\Services;

use App\DTO\Request\Supplier\SupplierRequestDTO;
use App\DTO\Request\Supplier\UpdateSupplierRequestDTO;
use App\DTO\Request\Supplier\UpdateSupplierStatusDTO;
use App\Exceptions\NotFoundException;
use App\Models\Supplier;
use App\Repositories\Contracts\SupplierRepositoryContract;
use Illuminate\Pagination\LengthAwarePaginator;

class SupplierService extends BaseService
{
    protected SupplierRepositoryContract $repository;

    public function __construct(SupplierRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->newQuery()
            ->paginate($perPage);
    }

    public function show(int $id): Supplier
    {
        $supplier = $this->repository->find($id);

        if ($supplier === null) {
            throw new NotFoundException('Supplier not found');
        }

        return $supplier;
    }

    public function create(SupplierRequestDTO $dto): Supplier
    {
        return $this->repository->create($dto->toArray());
    }

    public function update(int $id, UpdateSupplierRequestDTO $dto): Supplier
    {
        $supplier = $this->repository->update($id, $dto->toArray());

        if ($supplier === null) {
            throw new NotFoundException('Supplier not found');
        }

        return $supplier;
    }

    public function delete(int $id): void
    {
        $deleted = $this->repository->delete($id);

        if (! $deleted) {
            throw new NotFoundException('Supplier not found');
        }
    }

    public function updateStatus(int $id, UpdateSupplierStatusDTO $dto): Supplier
    {
        $supplier = $this->repository->update($id, ['status' => $dto->status]);

        if ($supplier === null) {
            throw new NotFoundException('Supplier not found');
        }

        return $supplier;
    }
}
