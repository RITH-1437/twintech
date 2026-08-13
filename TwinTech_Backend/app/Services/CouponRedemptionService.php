<?php

namespace App\Services;

use App\Exceptions\NotFoundException;
use App\Models\CouponRedemption;
use App\Repositories\Contracts\CouponRedemptionRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class CouponRedemptionService extends BaseService
{
    protected CouponRedemptionRepositoryContract $repository;

    public function __construct(CouponRedemptionRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function all(): Collection
    {
        return $this->repository->all(['*'], ['coupon', 'customer', 'order']);
    }

    public function show(int $id): CouponRedemption
    {
        $redemption = $this->repository->find($id, ['*'], ['coupon', 'customer', 'order']);

        if ($redemption === null) {
            throw new NotFoundException('Coupon redemption not found');
        }

        return $redemption;
    }

    public function getByCoupon(int $couponId): Collection
    {
        return $this->repository->findByCoupon($couponId, ['customer', 'order']);
    }

    public function getByCustomer(int $customerId): Collection
    {
        return $this->repository->findByCustomer($customerId, ['coupon', 'order']);
    }

    public function getByOrder(int $orderId): Collection
    {
        return $this->repository->findByOrder($orderId, ['coupon']);
    }
}
