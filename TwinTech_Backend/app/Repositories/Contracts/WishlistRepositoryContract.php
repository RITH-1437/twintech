<?php

namespace App\Repositories\Contracts;

use App\Models\Wishlist;

interface WishlistRepositoryContract extends BaseRepositoryContract
{
    public function findByCustomer(int $customerId, array $relations = []);

    public function productExists(int $customerId, int $productId): bool;

    public function removeProduct(int $customerId, int $productId): int;
}
