<?php

namespace App\DTO\Response\CouponRedemption;

use App\Models\CouponRedemption;

class CouponRedemptionResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $couponId,
        public readonly ?string $couponCode,
        public readonly int $orderId,
        public readonly ?string $orderNumber,
        public readonly int $customerId,
        public readonly ?string $customerName,
        public readonly float $amountOff,
        public readonly ?string $createdAt,
    ) {}

    public static function fromModel(CouponRedemption $redemption): self
    {
        return new self(
            id: $redemption->id,
            couponId: $redemption->coupon_id,
            couponCode: $redemption->coupon?->code ?? null,
            orderId: $redemption->order_id,
            orderNumber: $redemption->order?->order_number ?? null,
            customerId: $redemption->customer_id,
            customerName: $redemption->customer?->profile?->full_name ?? null,
            amountOff: $redemption->amount_off,
            createdAt: $redemption->created_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'coupon_id' => $this->couponId,
            'coupon_code' => $this->couponCode,
            'order_id' => $this->orderId,
            'order_number' => $this->orderNumber,
            'customer_id' => $this->customerId,
            'customer_name' => $this->customerName,
            'amount_off' => $this->amountOff,
            'created_at' => $this->createdAt,
        ];
    }
}