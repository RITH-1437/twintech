<?php

namespace App\Repositories\Eloquent;

use App\Models\StockMovement;
use App\Repositories\Contracts\StockMovementRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class StockMovementRepository extends BaseRepository implements StockMovementRepositoryContract
{
    protected function modelClass(): string
    {
        return StockMovement::class;
    }

    public function findByInventoryItem(int $inventoryItemId): Collection
    {
        return $this->model->newQuery()
            ->where('inventory_item_id', $inventoryItemId)
            ->with(['actor'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByReason(string $reason): Collection
    {
        return $this->model->newQuery()
            ->where('reason', $reason)
            ->with(['inventoryItem.product', 'actor'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByActor(int $actorId): Collection
    {
        return $this->model->newQuery()
            ->where('actor_id', $actorId)
            ->with(['inventoryItem.product'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findRecent(int $limit = 50): Collection
    {
        return $this->model->newQuery()
            ->with(['inventoryItem.product', 'inventoryItem.warehouse', 'actor'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
