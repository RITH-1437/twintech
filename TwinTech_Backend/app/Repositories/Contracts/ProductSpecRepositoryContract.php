<?php

namespace App\Repositories\Contracts;

use App\Models\ProductSpec;

interface ProductSpecRepositoryContract extends BaseRepositoryContract
{
    public function findByProductId(int $productId): ?ProductSpec;
}
