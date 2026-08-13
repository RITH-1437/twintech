<?php

namespace App\Repositories\Eloquent;

use App\Models\Coupon;
use App\Repositories\Contracts\CouponRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class CouponRepository extends BaseRepository implements CouponRepositoryContract
{
    protected function modelClass(): string
    {
        return Coupon::class;
    }

    public function findByCode(string $code): ?Coupon
    {
        return $this->model
            ->where('code', $code)
            ->first();
    }

    public function findActive(array $relations = []): Collection
    {
        return $this->model
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', now());
            })
            ->with($relations)
            ->get();
    }

    public function validateCoupon(string $code): ?Coupon
    {
        return $this->model
            ->where('code', $code)
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', now());
            })
            ->where(function ($query) {
                $query->whereNull('usage_cap')
                    ->orWhereColumn('used_count', '<', 'usage_cap');
            })
            ->first();
    }

    public function incrementUsage(int $id): bool
    {
        return $this->model
            ->where('id', $id)
            ->increment('used_count');
    }
}
