<?php

namespace App\Repositories\Eloquent;

use App\Models\ProductSpec;
use App\Repositories\Contracts\ProductSpecRepositoryContract;

class ProductSpecRepository extends BaseRepository implements ProductSpecRepositoryContract
{
    protected function modelClass(): string
    {
        return ProductSpec::class;
    }

    public function findByProductId(int $productId): ?ProductSpec
    {
        return $this->model->newQuery()
            ->where('product_id', $productId)
            ->first();
    }
}
