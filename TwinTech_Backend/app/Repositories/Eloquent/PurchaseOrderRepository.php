<?php

namespace App\Repositories\Eloquent;

use App\Models\PurchaseOrder;
use App\Repositories\Contracts\PurchaseOrderRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class PurchaseOrderRepository extends BaseRepository implements PurchaseOrderRepositoryContract
{
    protected function modelClass(): string
    {
        return PurchaseOrder::class;
    }

    public function findBySupplier(int $supplierId): Collection
    {
        return $this->model->newQuery()
            ->where('supplier_id', $supplierId)
            ->with(['supplier', 'raisedBy', 'lines.product'])
            ->orderBy('raised_at', 'desc')
            ->get();
    }

    public function findByStatus(string $status): Collection
    {
        return $this->model->newQuery()
            ->where('status', $status)
            ->with(['supplier', 'raisedBy'])
            ->orderBy('raised_at', 'desc')
            ->get();
    }

    public function findByPoNumber(string $poNumber): ?object
    {
        return $this->model->newQuery()
            ->where('po_number', $poNumber)
            ->with(['supplier', 'raisedBy', 'lines.product'])
            ->first();
    }

    public function updateStatus(int $id, string $status): ?object
    {
        $po = $this->find($id);

        if ($po === null) {
            return null;
        }

        $po->status = $status;
        $po->save();

        return $po->fresh();
    }

    public function calculateTotal(int $id): float
    {
        $po = $this->find($id, ['*'], ['lines']);

        if ($po === null) {
            return 0.0;
        }

        $total = $po->lines->sum(function ($line) {
            return $line->qty * $line->unit_cost;
        });

        return (float) $total;
    }
}
