<?php

namespace App\Repositories\Eloquent;

use App\Models\InventoryItem;
use App\Repositories\Contracts\InventoryItemRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class InventoryItemRepository extends BaseRepository implements InventoryItemRepositoryContract
{
    protected function modelClass(): string
    {
        return InventoryItem::class;
    }

    public function findByProduct(int $productId): Collection
    {
        return $this->model->newQuery()
            ->where('product_id', $productId)
            ->with(['warehouse'])
            ->get();
    }

    public function findByWarehouse(int $warehouseId): Collection
    {
        return $this->model->newQuery()
            ->where('warehouse_id', $warehouseId)
            ->with(['product'])
            ->get();
    }

    public function findByProductAndWarehouse(int $productId, int $warehouseId): ?object
    {
        return $this->model->newQuery()
            ->where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first();
    }

    public function getLowStock(): Collection
    {
        return $this->model->newQuery()
            ->whereRaw('on_hand - reserved <= reorder_point')
            ->where('on_hand', '>', 0)
            ->with(['product', 'warehouse'])
            ->orderBy('on_hand', 'asc')
            ->get();
    }

    public function getOutOfStock(): Collection
    {
        return $this->model->newQuery()
            ->whereRaw('on_hand - reserved <= 0')
            ->with(['product', 'warehouse'])
            ->get();
    }

    public function adjustStock(int $id, int $delta): ?object
    {
        $item = $this->find($id);

        if ($item === null) {
            return null;
        }

        $item->on_hand += $delta;
        $item->save();

        return $item->fresh();
    }

    public function reserve(int $id, int $quantity): ?object
    {
        $item = $this->find($id);

        if ($item === null) {
            return null;
        }

        $item->reserved += $quantity;
        $item->save();

        return $item->fresh();
    }

    public function release(int $id, int $quantity): ?object
    {
        $item = $this->find($id);

        if ($item === null) {
            return null;
        }

        $item->reserved = max(0, $item->reserved - $quantity);
        $item->save();

        return $item->fresh();
    }
}
