<?php

namespace App\Repositories\Contracts;

use App\Models\Cart;

interface CartRepositoryContract extends BaseRepositoryContract
{
    public function findActiveCartForCustomer(int $customerId): ?Cart;

    public function findByCustomer(int $customerId, array $relations = []);

    public function expireOldCarts(int $days = 30): int;
}
