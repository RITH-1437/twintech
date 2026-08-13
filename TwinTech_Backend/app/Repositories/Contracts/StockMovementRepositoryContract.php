<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface StockMovementRepositoryContract extends BaseRepositoryContract
{
    public function findByInventoryItem(int $inventoryItemId): Collection;

    public function findByReason(string $reason): Collection;

    public function findByActor(int $actorId): Collection;

    public function findRecent(int $limit = 50): Collection;
}
