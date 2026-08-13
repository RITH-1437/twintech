<?php

namespace App\Repositories\Contracts;

use App\Models\CartItem;

interface CartItemRepositoryContract extends BaseRepositoryContract
{
    public function findByCart(int $cartId, array $relations = []);

    public function clearCart(int $cartId): int;

    public function updateQuantity(int $id, int $quantity): bool;

    public function findByCartAndProduct(int $cartId, int $productId): ?CartItem;
}
