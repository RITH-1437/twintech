<?php

namespace App\Repositories\Eloquent;

use App\Models\StockUnit;
use App\Repositories\Contracts\StockUnitRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class StockUnitRepository extends BaseRepository implements StockUnitRepositoryContract
{
    protected function modelClass(): string
    {
        return StockUnit::class;
    }

    public function findByInventoryItem(int $inventoryItemId): Collection
    {
        return $this->model->newQuery()
            ->where('inventory_item_id', $inventoryItemId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findBySerial(string $serial): ?object
    {
        return $this->model->newQuery()
            ->where('serial', $serial)
            ->with(['inventoryItem.product', 'inventoryItem.warehouse'])
            ->first();
    }

    public function findByState(string $state): Collection
    {
        return $this->model->newQuery()
            ->where('state', $state)
            ->with(['inventoryItem.product', 'inventoryItem.warehouse'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function updateState(int $id, string $state): ?object
    {
        $unit = $this->find($id);

        if ($unit === null) {
            return null;
        }

        $unit->state = $state;
        $unit->save();

        return $unit->fresh();
    }
}
