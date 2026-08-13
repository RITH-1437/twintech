<?php

namespace App\Repositories\Eloquent;

use App\Models\PurchaseOrderLine;
use App\Repositories\Contracts\PurchaseOrderLineRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class PurchaseOrderLineRepository extends BaseRepository implements PurchaseOrderLineRepositoryContract
{
    protected function modelClass(): string
    {
        return PurchaseOrderLine::class;
    }

    public function findByPurchaseOrder(int $purchaseOrderId): Collection
    {
        return $this->model->newQuery()
            ->where('purchase_order_id', $purchaseOrderId)
            ->with(['product'])
            ->get();
    }

    public function updateQtyReceived(int $id, int $qty): ?object
    {
        $line = $this->find($id);

        if ($line === null) {
            return null;
        }

        $line->qty_received += $qty;
        $line->save();

        return $line->fresh();
    }
}
