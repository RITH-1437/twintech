<?php

namespace App\Repositories\Eloquent;

use App\Models\CouponRedemption;
use App\Repositories\Contracts\CouponRedemptionRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class CouponRedemptionRepository extends BaseRepository implements CouponRedemptionRepositoryContract
{
    protected function modelClass(): string
    {
        return CouponRedemption::class;
    }

    public function findByCoupon(int $couponId, array $relations = []): Collection
    {
        return $this->model
            ->where('coupon_id', $couponId)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByCustomer(int $customerId, array $relations = []): Collection
    {
        return $this->model
            ->where('customer_id', $customerId)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByOrder(int $orderId, array $relations = []): Collection
    {
        return $this->model
            ->where('order_id', $orderId)
            ->with($relations)
            ->get();
    }

    public function existsForOrder(int $orderId): bool
    {
        return $this->model
            ->where('order_id', $orderId)
            ->exists();
    }
}
