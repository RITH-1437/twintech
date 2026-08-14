<?php

namespace App\Services;

use App\DTO\Request\WarrantyClaim\CreateWarrantyClaimRequestDTO;
use App\DTO\Request\WarrantyClaim\UpdateWarrantyClaimRequestDTO;
use App\DTO\Request\WarrantyClaim\WarrantyClaimResolutionRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\WarrantyClaim;
use App\Repositories\Contracts\WarrantyClaimRepositoryContract;
use App\Repositories\Contracts\WarrantyRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class WarrantyClaimService extends BaseService
{
    protected WarrantyClaimRepositoryContract $repository;

    public function __construct(
        WarrantyClaimRepositoryContract $repository,
        protected WarrantyRepositoryContract $warrantyRepository,
    ) {
        $this->repository = $repository;
    }

    public function all(array $filters = []): Collection
    {
        return $this->repository->filter($filters, ['warranty', 'customer.profile', 'repairJob', 'handler.profile']);
    }

    public function show(int $id): WarrantyClaim
    {
        $claim = $this->repository->find($id, ['*'], ['warranty', 'customer.profile', 'repairJob', 'handler.profile']);

        if ($claim === null) {
            throw new NotFoundException('Warranty claim not found');
        }

        return $claim;
    }

    public function showByClaimCode(string $claimCode): WarrantyClaim
    {
        $claim = $this->repository->findByClaimCode($claimCode, ['warranty', 'customer.profile', 'repairJob', 'handler.profile']);

        if ($claim === null) {
            throw new NotFoundException('Warranty claim not found');
        }

        return $claim;
    }

    public function getCustomerClaims(int $customerId): Collection
    {
        return $this->repository->findByCustomer($customerId, ['warranty', 'customer.profile', 'repairJob', 'handler.profile']);
    }

    public function create(CreateWarrantyClaimRequestDTO $dto): WarrantyClaim
    {
        $warranty = $this->warrantyRepository->find($dto->warrantyId);

        if ($warranty === null) {
            throw new NotFoundException('Warranty not found');
        }

        if ($warranty->customer_id !== $dto->customerId) {
            throw new \Exception('This warranty does not belong to the customer');
        }

        if (! $warranty->isActive()) {
            throw new \Exception('Warranty is not active and cannot be claimed');
        }

        $attributes = $dto->toArray();
        $attributes['claim_code'] = $this->generateClaimCode();
        $attributes['opened_at'] = now();
        $attributes['status'] = 'processing';

        return $this->repository->create($attributes);
    }

    public function update(int $id, UpdateWarrantyClaimRequestDTO $dto): WarrantyClaim
    {
        $claim = $this->show($id);

        if (in_array($claim->status, ['completed', 'expired'])) {
            throw new \Exception('Completed or expired claims cannot be updated');
        }

        $this->repository->update($id, $dto->toArray());

        return $this->show($id);
    }

    public function approve(int $id): WarrantyClaim
    {
        $claim = $this->show($id);

        if ($claim->status !== 'processing') {
            throw new \Exception('Only processing claims can be approved');
        }

        $this->repository->updateStatus($id, 'approved');

        return $this->show($id);
    }

    public function reject(int $id, WarrantyClaimResolutionRequestDTO $dto): WarrantyClaim
    {
        $claim = $this->show($id);

        if ($claim->status !== 'processing') {
            throw new \Exception('Only processing claims can be rejected');
        }

        $this->repository->update($id, $dto->toArray());
        $this->repository->updateStatus($id, 'rejected');

        return $this->show($id);
    }

    public function close(int $id, WarrantyClaimResolutionRequestDTO $dto): WarrantyClaim
    {
        $claim = $this->show($id);

        if (! in_array($claim->status, ['approved', 'rejected'])) {
            throw new \Exception('Only approved or rejected claims can be closed');
        }

        $this->repository->update($id, $dto->toArray());
        $this->repository->updateStatus($id, 'completed');

        return $this->show($id);
    }

    protected function generateClaimCode(): string
    {
        return 'WCL-' . strtoupper(Str::random(10));
    }
}