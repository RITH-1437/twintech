<?php

namespace App\Repositories\Contracts;

use App\Models\Warehouse;

interface WarehouseRepositoryContract extends BaseRepositoryContract
{
    public function findByCode(string $code): ?Warehouse;
}
