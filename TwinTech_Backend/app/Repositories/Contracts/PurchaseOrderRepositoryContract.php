<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface PurchaseOrderRepositoryContract extends BaseRepositoryContract
{
    public function findBySupplier(int $supplierId): Collection;

    public function findByStatus(string $status): Collection;

    public function findByPoNumber(string $poNumber): ?object;

    public function updateStatus(int $id, string $status): ?object;

    public function calculateTotal(int $id): float;
}
