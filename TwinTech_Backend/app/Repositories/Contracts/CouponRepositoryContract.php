<?php

namespace App\Repositories\Contracts;

use App\Models\Coupon;

interface CouponRepositoryContract extends BaseRepositoryContract
{
    public function findByCode(string $code): ?Coupon;

    public function findActive(array $relations = []);

    public function validateCoupon(string $code): ?Coupon;

    public function incrementUsage(int $id): bool;
}
