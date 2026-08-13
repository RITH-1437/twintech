<?php

namespace App\DTO\Response\Coupon;

use App\Models\Coupon;

class CouponResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $code,
        public readonly string $discountType,
        public readonly float $value,
        public readonly ?int $usageCap,
        public readonly int $usedCount,
        public readonly ?string $expiresAt,
        public readonly string $status,
        public readonly string $createdAt,
        public readonly string $updatedAt,
    ) {}

    public static function fromModel(Coupon $coupon): self
    {
        return new self(
            id: $coupon->id,
            code: $coupon->code,
            discountType: $coupon->discount_type,
            value: $coupon->value,
            usageCap: $coupon->usage_cap,
            usedCount: $coupon->used_count,
            expiresAt: $coupon->expires_at?->toIso8601String(),
            status: $coupon->status ?? 'active',
            createdAt: $coupon->created_at?->toIso8601String() ?? '',
            updatedAt: $coupon->updated_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'discount_type' => $this->discountType,
            'value' => $this->value,
            'usage_cap' => $this->usageCap,
            'used_count' => $this->usedCount,
            'expires_at' => $this->expiresAt,
            'status' => $this->status,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}