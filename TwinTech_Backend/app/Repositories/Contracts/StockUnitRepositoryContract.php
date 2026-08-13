<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface StockUnitRepositoryContract extends BaseRepositoryContract
{
    public function findByInventoryItem(int $inventoryItemId): Collection;

    public function findBySerial(string $serial): ?object;

    public function findByState(string $state): Collection;

    public function updateState(int $id, string $state): ?object;
}
