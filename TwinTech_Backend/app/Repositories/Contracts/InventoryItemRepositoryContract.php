<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface InventoryItemRepositoryContract extends BaseRepositoryContract
{
    public function findByProduct(int $productId): Collection;

    public function findByWarehouse(int $warehouseId): Collection;

    public function findByProductAndWarehouse(int $productId, int $warehouseId): ?object;

    public function getLowStock(): Collection;

    public function getOutOfStock(): Collection;

    public function adjustStock(int $id, int $delta): ?object;

    public function reserve(int $id, int $quantity): ?object;

    public function release(int $id, int $quantity): ?object;
}
