<?php

namespace App\Repositories\Eloquent;

use App\Models\CartItem;
use App\Repositories\Contracts\CartItemRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class CartItemRepository extends BaseRepository implements CartItemRepositoryContract
{
    protected function modelClass(): string
    {
        return CartItem::class;
    }

    public function findByCart(int $cartId, array $relations = []): Collection
    {
        return $this->model
            ->where('cart_id', $cartId)
            ->with($relations)
            ->get();
    }

    public function clearCart(int $cartId): int
    {
        return $this->model
            ->where('cart_id', $cartId)
            ->delete();
    }

    public function updateQuantity(int $id, int $quantity): bool
    {
        return $this->model
            ->where('id', $id)
            ->update(['qty' => $quantity]);
    }

    public function findByCartAndProduct(int $cartId, int $productId): ?CartItem
    {
        return $this->model
            ->where('cart_id', $cartId)
            ->where('product_id', $productId)
            ->first();
    }
}
