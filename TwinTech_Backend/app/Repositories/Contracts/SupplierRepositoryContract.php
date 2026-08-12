<?php

namespace App\Repositories\Contracts;

use App\Models\Supplier;

interface SupplierRepositoryContract extends BaseRepositoryContract
{
    public function findByCode(string $code): ?Supplier;
}
