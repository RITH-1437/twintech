<?php

namespace App\Repositories\Contracts;

use App\Models\ProductImage;
use Illuminate\Database\Eloquent\Collection;

interface ProductImageRepositoryContract extends BaseRepositoryContract
{
    public function findByProductId(int $productId): Collection;

    public function forProduct(int $productId): Collection;

    public function unsetPrimaryForProduct(int $productId): void;
}
