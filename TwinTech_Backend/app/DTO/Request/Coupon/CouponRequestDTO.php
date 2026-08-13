<?php

namespace App\DTO\Request\Coupon;

use Illuminate\Http\Request;

class CouponRequestDTO
{
    public function __construct(
        public readonly string $code,
        public readonly string $discountType,
        public readonly float $value,
        public readonly ?int $usageCap = null,
        public readonly ?string $expiresAt = null,
        public readonly string $status = 'active',
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            code: $request->input('code'),
            discountType: $request->input('discount_type'),
            value: (float) $request->input('value'),
            usageCap: $request->filled('usage_cap') ? (int) $request->input('usage_cap') : null,
            expiresAt: $request->input('expires_at'),
            status: $request->input('status', 'active'),
        );
    }

    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'discount_type' => $this->discountType,
            'value' => $this->value,
            'usage_cap' => $this->usageCap,
            'expires_at' => $this->expiresAt,
            'status' => $this->status,
            'used_count' => 0,
        ];
    }
}