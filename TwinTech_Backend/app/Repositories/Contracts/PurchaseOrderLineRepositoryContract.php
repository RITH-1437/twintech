<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface PurchaseOrderLineRepositoryContract extends BaseRepositoryContract
{
    public function findByPurchaseOrder(int $purchaseOrderId): Collection;

    public function updateQtyReceived(int $id, int $qty): ?object;
}
