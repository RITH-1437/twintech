<?php

namespace App\Repositories\Eloquent;

use App\Models\Cart;
use App\Repositories\Contracts\CartRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class CartRepository extends BaseRepository implements CartRepositoryContract
{
    protected function modelClass(): string
    {
        return Cart::class;
    }

    public function findActiveCartForCustomer(int $customerId): ?Cart
    {
        return $this->model
            ->where('customer_id', $customerId)
            ->where('status', 'open')
            ->with(['items.product'])
            ->first();
    }

    public function findByCustomer(int $customerId, array $relations = []): Collection
    {
        return $this->model
            ->where('customer_id', $customerId)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function expireOldCarts(int $days = 30): int
    {
        return $this->model
            ->where('status', 'open')
            ->where('updated_at', '<', now()->subDays($days))
            ->update(['status' => 'abandoned']);
    }
}
