<?php

namespace App\Services;

use App\DTO\Request\InventoryItem\AdjustStockRequestDTO;
use App\DTO\Request\InventoryItem\InventoryItemRequestDTO;
use App\DTO\Request\InventoryItem\UpdateInventoryItemRequestDTO;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Models\InventoryItem;
use App\Repositories\Contracts\InventoryItemRepositoryContract;
use App\Repositories\Contracts\ProductRepositoryContract;
use App\Repositories\Contracts\WarehouseRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class InventoryItemService extends BaseService
{
    protected InventoryItemRepositoryContract $repository;

    public function __construct(
        InventoryItemRepositoryContract $repository,
        protected ProductRepositoryContract $productRepository,
        protected WarehouseRepositoryContract $warehouseRepository,
    ) {
        $this->repository = $repository;
    }

    public function all(): Collection
    {
        return $this->repository->all(['product', 'warehouse']);
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, ['*'], ['product', 'warehouse']);
    }

    public function show(int $id): InventoryItem
    {
        $item = $this->repository->find($id, ['*'], ['product', 'warehouse']);

        if ($item === null) {
            throw new NotFoundException('Inventory item not found');
        }

        return $item;
    }

    public function forProduct(int $productId): Collection
    {
        $this->assertProductExists($productId);

        return $this->repository->findByProduct($productId);
    }

    public function forWarehouse(int $warehouseId): Collection
    {
        $this->assertWarehouseExists($warehouseId);

        return $this->repository->findByWarehouse($warehouseId);
    }

    public function create(InventoryItemRequestDTO $dto): InventoryItem
    {
        $this->assertProductExists($dto->productId);
        $this->assertWarehouseExists($dto->warehouseId);

        // Check if inventory item already exists for this product and warehouse
        $existing = $this->repository->findByProductAndWarehouse($dto->productId, $dto->warehouseId);
        if ($existing !== null) {
            throw new ValidationException(
                ['product_id' => ['Inventory item already exists for this product and warehouse']],
                'Inventory item already exists for this product and warehouse'
            );
        }

        return $this->repository->create($dto->toArray());
    }

    public function update(int $id, UpdateInventoryItemRequestDTO $dto): InventoryItem
    {
        $item = $this->repository->update($id, $dto->toArray());

        if ($item === null) {
            throw new NotFoundException('Inventory item not found');
        }

        return $item;
    }

    public function delete(int $id): void
    {
        $deleted = $this->repository->delete($id);

        if (! $deleted) {
            throw new NotFoundException('Inventory item not found');
        }
    }

    public function adjustStock(int $id, AdjustStockRequestDTO $dto): InventoryItem
    {
        $item = $this->repository->find($id);

        if ($item === null) {
            throw new NotFoundException('Inventory item not found');
        }

        // Validate that adjustment won't result in negative stock
        $newOnHand = $item->on_hand + $dto->delta;
        if ($newOnHand < 0) {
            throw new ValidationException(
                ['delta' => ['Adjustment would result in negative stock']],
                'Adjustment would result in negative stock'
            );
        }

        $updated = $this->repository->adjustStock($id, $dto->delta);

        if ($updated === null) {
            throw new NotFoundException('Inventory item not found');
        }

        return $updated;
    }

    public function reserve(int $id, int $quantity): InventoryItem
    {
        $item = $this->repository->find($id);

        if ($item === null) {
            throw new NotFoundException('Inventory item not found');
        }

        $available = $item->on_hand - $item->reserved;
        if ($available < $quantity) {
            throw new ValidationException(
                ['quantity' => ['Insufficient stock available']],
                'Insufficient stock available'
            );
        }

        $updated = $this->repository->reserve($id, $quantity);

        if ($updated === null) {
            throw new NotFoundException('Inventory item not found');
        }

        return $updated;
    }

    public function release(int $id, int $quantity): InventoryItem
    {
        $item = $this->repository->find($id);

        if ($item === null) {
            throw new NotFoundException('Inventory item not found');
        }

        $updated = $this->repository->release($id, $quantity);

        if ($updated === null) {
            throw new NotFoundException('Inventory item not found');
        }

        return $updated;
    }

    public function getLowStock(): Collection
    {
        return $this->repository->getLowStock();
    }

    public function getOutOfStock(): Collection
    {
        return $this->repository->getOutOfStock();
    }

    public function getMovementHistory(int $id): Collection
    {
        $item = $this->show($id);

        return $item->stockMovements()->with(['actor'])->orderBy('created_at', 'desc')->get();
    }

    protected function assertProductExists(int $productId): void
    {
        if ($this->productRepository->find($productId) === null) {
            throw new NotFoundException('Product not found');
        }
    }

    protected function assertWarehouseExists(int $warehouseId): void
    {
        if ($this->warehouseRepository->find($warehouseId) === null) {
            throw new NotFoundException('Warehouse not found');
        }
    }
}
