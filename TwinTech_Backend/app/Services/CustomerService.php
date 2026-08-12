<?php

namespace App\Services;

use App\DTO\Request\Customer\CustomerRequestDTO;
use App\DTO\Request\Customer\UpdateCustomerRequestDTO;
use App\DTO\Request\Customer\UpdateCustomerTierDTO;
use App\Exceptions\NotFoundException;
use App\Models\Customer;
use App\Repositories\Contracts\CustomerRepositoryContract;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerService extends BaseService
{
    protected CustomerRepositoryContract $repository;

    public function __construct(CustomerRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->newQuery()
            ->with('profile')
            ->paginate($perPage);
    }

    public function show(int $id): Customer
    {
        $customer = $this->repository->find($id, ['*'], ['profile']);

        if ($customer === null) {
            throw new NotFoundException('Customer not found');
        }

        return $customer;
    }

    public function create(CustomerRequestDTO $dto): Customer
    {
        return $this->repository->create($dto->toArray());
    }

    public function update(int $id, UpdateCustomerRequestDTO $dto): Customer
    {
        $customer = $this->repository->update($id, $dto->toArray());

        if ($customer === null) {
            throw new NotFoundException('Customer not found');
        }

        return $customer;
    }

    public function delete(int $id): void
    {
        $deleted = $this->repository->delete($id);

        if (! $deleted) {
            throw new NotFoundException('Customer not found');
        }
    }

    public function updateTier(int $id, UpdateCustomerTierDTO $dto): Customer
    {
        $customer = $this->repository->update($id, ['tier' => $dto->tier]);

        if ($customer === null) {
            throw new NotFoundException('Customer not found');
        }

        return $customer;
    }

    public function loyaltyPoints(int $id): array
    {
        $customer = $this->show($id);

        return [
            'customer_code' => $customer->customer_code,
            'tier' => $customer->tier,
            'lifetime_spend' => $customer->lifetime_spend,
            'orders_count' => $customer->orders_count,
        ];
    }
}
