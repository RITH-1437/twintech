<?php

namespace App\DTO\Request\Order;

use Illuminate\Http\Request;

class CheckoutRequestDTO
{
    public function __construct(
        public readonly int $customerId,
        public readonly ?int $storeId = null,
        public readonly ?string $couponCode = null,
        public readonly ?string $shippingAddress = null,
        public readonly ?string $billingAddress = null,
        public readonly ?string $notes = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            customerId: (int) $request->input('customer_id'),
            storeId: $request->filled('store_id') ? (int) $request->input('store_id') : null,
            couponCode: $request->input('coupon_code'),
            shippingAddress: $request->input('shipping_address'),
            billingAddress: $request->input('billing_address'),
            notes: $request->input('notes'),
        );
    }

    public function toArray(): array
    {
        return [
            'customer_id' => $this->customerId,
            'store_id' => $this->storeId,
            'coupon_code' => $this->couponCode,
            'shipping_address' => $this->shippingAddress,
            'billing_address' => $this->billingAddress,
            'notes' => $this->notes,
        ];
    }
}
