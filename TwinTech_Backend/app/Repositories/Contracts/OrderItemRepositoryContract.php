<?php

namespace App\Repositories\Contracts;

interface OrderItemRepositoryContract extends BaseRepositoryContract
{
    public function findByOrder(int $orderId, array $relations = []);

    public function createFromCart(int $orderId, array $cartItems): array;
}
