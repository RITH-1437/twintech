<?php

namespace App\DTO\Request\Coupon;

use Illuminate\Http\Request;

class UpdateCouponRequestDTO
{
    public function __construct(
        public readonly ?string $discountType = null,
        public readonly ?float $value = null,
        public readonly ?int $usageCap = null,
        public readonly ?string $expiresAt = null,
        public readonly ?string $status = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            discountType: $request->input('discount_type'),
            value: $request->filled('value') ? (float) $request->input('value') : null,
            usageCap: $request->filled('usage_cap') ? (int) $request->input('usage_cap') : null,
            expiresAt: $request->input('expires_at'),
            status: $request->input('status'),
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'discount_type' => $this->discountType,
            'value' => $this->value,
            'usage_cap' => $this->usageCap,
            'expires_at' => $this->expiresAt,
            'status' => $this->status,
        ], fn ($value) => $value !== null);
    }
}