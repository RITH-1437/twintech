<?php

namespace App\Services;

use App\DTO\Request\Warranty\CreateWarrantyRequestDTO;
use App\DTO\Request\Warranty\UpdateWarrantyRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\Warranty;
use App\Repositories\Contracts\CustomerRepositoryContract;
use App\Repositories\Contracts\WarrantyRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class WarrantyService extends BaseService
{
    protected WarrantyRepositoryContract $repository;

    public function __construct(
        WarrantyRepositoryContract $repository,
        protected CustomerRepositoryContract $customerRepository,
    ) {
        $this->repository = $repository;
    }

    public function all(array $filters = []): Collection
    {
        return $this->repository->filter($filters, ['customer.profile', 'stockUnit', 'orderItem.product', 'claims']);
    }

    public function show(int $id): Warranty
    {
        $warranty = $this->repository->find($id, ['*'], ['customer.profile', 'stockUnit', 'orderItem.product', 'claims']);

        if ($warranty === null) {
            throw new NotFoundException('Warranty not found');
        }

        return $warranty;
    }

    public function getCustomerWarranties(int $customerId): Collection
    {
        return $this->repository->findByCustomer($customerId, ['customer.profile', 'stockUnit', 'orderItem.product', 'claims']);
    }

    public function create(CreateWarrantyRequestDTO $dto): Warranty
    {
        $this->assertCustomerExists($dto->customerId);

        return $this->repository->create($dto->toArray());
    }

    public function update(int $id, UpdateWarrantyRequestDTO $dto): Warranty
    {
        $warranty = $this->show($id);

        if ($warranty->status === 'voided') {
            throw new \Exception('Voided warranties cannot be updated');
        }

        $this->repository->update($id, $dto->toArray());

        return $this->show($id);
    }

    public function void(int $id): Warranty
    {
        $warranty = $this->show($id);

        if ($warranty->status === 'voided') {
            throw new \Exception('Warranty has already been voided');
        }

        $this->repository->updateStatus($id, 'voided');

        return $this->show($id);
    }

    public function checkValidity(string $serial): Warranty
    {
        $warranty = $this->repository->findBySerial($serial, ['customer.profile', 'stockUnit', 'orderItem.product', 'claims']);

        if ($warranty === null) {
            throw new NotFoundException('No warranty found for this serial number');
        }

        return $warranty;
    }

    protected function assertCustomerExists(int $customerId): void
    {
        if ($this->customerRepository->find($customerId) === null) {
            throw new NotFoundException('Customer not found');
        }
    }
}