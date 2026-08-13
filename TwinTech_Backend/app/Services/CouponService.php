<?php

namespace App\Services;

use App\DTO\Request\Coupon\CouponRequestDTO;
use App\DTO\Request\Coupon\UpdateCouponRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\Coupon;
use App\Repositories\Contracts\CouponRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class CouponService extends BaseService
{
    protected CouponRepositoryContract $repository;

    public function __construct(CouponRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function all(): Collection
    {
        return $this->repository->all();
    }

    public function getActive(): Collection
    {
        return $this->repository->findActive();
    }

    public function show(int $id): Coupon
    {
        $coupon = $this->repository->find($id);

        if ($coupon === null) {
            throw new NotFoundException('Coupon not found');
        }

        return $coupon;
    }

    public function findByCode(string $code): ?Coupon
    {
        return $this->repository->findByCode($code);
    }

    public function create(CouponRequestDTO $dto): Coupon
    {
        // Check if code already exists
        if ($this->findByCode($dto->code) !== null) {
            throw new \Exception('Coupon code already exists');
        }

        return $this->repository->create($dto->toArray());
    }

    public function update(int $id, UpdateCouponRequestDTO $dto): Coupon
    {
        $this->assertCouponExists($id);

        $this->repository->update($id, $dto->toArray());

        return $this->show($id);
    }

    public function delete(int $id): void
    {
        $this->assertCouponExists($id);

        $this->repository->delete($id);
    }

    public function validateCoupon(string $code, float $orderAmount): array
    {
        $coupon = $this->repository->validateCoupon($code);

        if ($coupon === null) {
            return [
                'valid' => false,
                'message' => 'Invalid or expired coupon code',
            ];
        }

        // Calculate discount
        $discount = $this->calculateDiscount($coupon, $orderAmount);

        return [
            'valid' => true,
            'coupon_id' => $coupon->id,
            'code' => $coupon->code,
            'discount_type' => $coupon->discount_type,
            'value' => $coupon->value,
            'discount_amount' => $discount,
        ];
    }

    public function calculateDiscount(Coupon $coupon, float $amount): float
    {
        if ($coupon->discount_type === 'percent') {
            return ($amount * $coupon->value) / 100;
        }

        // fixed
        return min($coupon->value, $amount);
    }

    public function incrementUsage(int $id): bool
    {
        return $this->repository->incrementUsage($id);
    }

    protected function assertCouponExists(int $id): void
    {
        if ($this->repository->find($id) === null) {
            throw new NotFoundException('Coupon not found');
        }
    }
}
