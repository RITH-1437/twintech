<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository extends BaseRepository implements ProductRepositoryContract
{
    protected function modelClass(): string
    {
        return Product::class;
    }

    public function findBySlug(string $slug): ?Product
    {
        return $this->model->newQuery()
            ->where('slug', $slug)
            ->first();
    }

    public function featured(int $limit = 20): Collection
    {
        return $this->model->newQuery()
            ->where('is_featured', true)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function findBySku(string $sku): ?Product
    {
        return $this->model->newQuery()
            ->where('sku', $sku)
            ->first();
    }

    public function productCount(): int
    {
        return $this->model->newQuery()->count();
    }
}
