<?php

namespace App\Repositories\Eloquent;

use App\Models\ProductImage;
use App\Repositories\Contracts\ProductImageRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class ProductImageRepository extends BaseRepository implements ProductImageRepositoryContract
{
    protected function modelClass(): string
    {
        return ProductImage::class;
    }

    public function findByProductId(int $productId): Collection
    {
        return $this->model->newQuery()
            ->where('product_id', $productId)
            ->orderBy('position')
            ->orderBy('id')
            ->get();
    }

    public function forProduct(int $productId): Collection
    {
        return $this->findByProductId($productId);
    }

    public function unsetPrimaryForProduct(int $productId): void
    {
        $this->model->newQuery()
            ->where('product_id', $productId)
            ->where('is_primary', true)
            ->update(['is_primary' => false]);
    }
}
