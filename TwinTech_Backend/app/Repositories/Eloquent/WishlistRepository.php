<?php

namespace App\Repositories\Eloquent;

use App\Models\Wishlist;
use App\Repositories\Contracts\WishlistRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class WishlistRepository extends BaseRepository implements WishlistRepositoryContract
{
    protected function modelClass(): string
    {
        return Wishlist::class;
    }

    public function findByCustomer(int $customerId, array $relations = []): Collection
    {
        return $this->model
            ->where('customer_id', $customerId)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function productExists(int $customerId, int $productId): bool
    {
        return $this->model
            ->where('customer_id', $customerId)
            ->where('product_id', $productId)
            ->exists();
    }

    public function removeProduct(int $customerId, int $productId): int
    {
        return $this->model
            ->where('customer_id', $customerId)
            ->where('product_id', $productId)
            ->delete();
    }
}
