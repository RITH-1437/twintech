<?php

namespace App\Repositories\Contracts;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

interface ProductRepositoryContract extends BaseRepositoryContract
{
    public function findBySlug(string $slug): ?Product;

    public function featured(int $limit = 20): Collection;

    public function findBySku(string $sku): ?Product;

    public function productCount(): int;
}
