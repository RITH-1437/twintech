<?php

namespace App\Repositories\Contracts;

interface CouponRedemptionRepositoryContract extends BaseRepositoryContract
{
    public function findByCoupon(int $couponId, array $relations = []);

    public function findByCustomer(int $customerId, array $relations = []);

    public function findByOrder(int $orderId, array $relations = []);

    public function existsForOrder(int $orderId): bool;
}
