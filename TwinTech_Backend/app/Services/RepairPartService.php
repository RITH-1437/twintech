<?php

namespace App\Services;

use App\DTO\Request\RepairPart\CreateRepairPartRequestDTO;
use App\DTO\Request\RepairPart\UpdateRepairPartRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\RepairPart;
use App\Repositories\Contracts\ProductRepositoryContract;
use App\Repositories\Contracts\RepairJobRepositoryContract;
use App\Repositories\Contracts\RepairPartRepositoryContract;
use App\Repositories\Contracts\StockUnitRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class RepairPartService extends BaseService
{
    protected RepairPartRepositoryContract $repository;

    public function __construct(
        RepairPartRepositoryContract $repository,
        protected RepairJobRepositoryContract $repairJobRepository,
        protected ProductRepositoryContract $productRepository,
        protected StockUnitRepositoryContract $stockUnitRepository,
        protected StockMovementService $stockMovementService,
    ) {
        $this->repository = $repository;
    }

    public function forRepairJob(int $repairJobId): Collection
    {
        $this->assertRepairJobExists($repairJobId);

        return $this->repository->findByRepairJob($repairJobId, ['product', 'stockUnit']);
    }

    public function show(int $id): RepairPart
    {
        $part = $this->repository->find($id, ['*'], ['product', 'stockUnit']);

        if ($part === null) {
            throw new NotFoundException('Repair part not found');
        }

        return $part;
    }

    public function create(CreateRepairPartRequestDTO $dto): RepairPart
    {
        $this->assertRepairJobExists($dto->repairJobId);
        $this->assertProductExists($dto->productId);

        $part = $this->repository->create($dto->toArray());

        $this->deductInventory($dto->stockUnitId, $dto->qty, $dto->repairJobId);

        return $this->show($part->id);
    }

    public function update(int $id, UpdateRepairPartRequestDTO $dto): RepairPart
    {
        $part = $this->show($id);

        $data = $dto->toArray();

        if (isset($data['qty']) && $data['qty'] !== $part->qty) {
            $delta = $data['qty'] - $part->qty;
            $this->deductInventory($data['stock_unit_id'] ?? $part->stock_unit_id, $delta, $part->repair_job_id);
        }

        $this->repository->update($id, $data);

        return $this->show($id);
    }

    public function delete(int $id): void
    {
        $part = $this->show($id);

        $this->restoreInventory($part->stock_unit_id, $part->qty, $part->repair_job_id);

        $this->repository->delete($id);
    }

    protected function deductInventory(?int $stockUnitId, int $qty, int $repairJobId): void
    {
        if ($stockUnitId === null || $qty <= 0) {
            return;
        }

        $stockUnit = $this->stockUnitRepository->find($stockUnitId);

        if ($stockUnit === null) {
            throw new NotFoundException('Stock unit not found');
        }

        $this->stockMovementService->logMovement(
            inventoryItemId: $stockUnit->inventory_item_id,
            delta: -$qty,
            reason: 'repair_part',
            refType: 'repair_job',
            refId: $repairJobId,
        );
    }

    protected function restoreInventory(?int $stockUnitId, int $qty, int $repairJobId): void
    {
        if ($stockUnitId === null || $qty <= 0) {
            return;
        }

        $stockUnit = $this->stockUnitRepository->find($stockUnitId);

        if ($stockUnit === null) {
            return;
        }

        $this->stockMovementService->logMovement(
            inventoryItemId: $stockUnit->inventory_item_id,
            delta: $qty,
            reason: 'repair_part',
            refType: 'repair_job',
            refId: $repairJobId,
        );
    }

    protected function assertRepairJobExists(int $repairJobId): void
    {
        if ($this->repairJobRepository->find($repairJobId) === null) {
            throw new NotFoundException('Repair job not found');
        }
    }

    protected function assertProductExists(int $productId): void
    {
        if ($this->productRepository->find($productId) === null) {
            throw new NotFoundException('Product not found');
        }
    }
}