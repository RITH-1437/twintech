<?php

namespace App\DTO\Response\Order;

use App\Models\Order;

class OrderResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $orderNumber,
        public readonly int $customerId,
        public readonly ?string $customerName,
        public readonly ?int $storeId,
        public readonly ?string $storeName,
        public readonly string $status,
        public readonly float $subtotal,
        public readonly float $shippingTotal,
        public readonly float $taxTotal,
        public readonly float $discountTotal,
        public readonly float $grandTotal,
        public readonly ?string $shippingAddress,
        public readonly ?string $placedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
    ) {}

    public static function fromModel(Order $order): self
    {
        $shippingAddress = is_array($order->shipping_address)
            ? ($order->shipping_address['address'] ?? null)
            : $order->shipping_address;

        return new self(
            id: $order->id,
            orderNumber: $order->order_number,
            customerId: $order->customer_id,
            customerName: $order->customer?->full_name ?? null,
            storeId: $order->store_id,
            storeName: $order->store?->store_name ?? null,
            status: $order->status,
            subtotal: $order->subtotal,
            shippingTotal: $order->shipping_total,
            taxTotal: $order->tax_total,
            discountTotal: $order->discount_total,
            grandTotal: $order->grand_total,
            shippingAddress: $shippingAddress,
            placedAt: $order->placed_at?->toIso8601String(),
            createdAt: $order->created_at?->toIso8601String() ?? '',
            updatedAt: $order->updated_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->orderNumber,
            'customer_id' => $this->customerId,
            'customer_name' => $this->customerName,
            'store_id' => $this->storeId,
            'store_name' => $this->storeName,
            'status' => $this->status,
            'subtotal' => $this->subtotal,
            'shipping_total' => $this->shippingTotal,
            'tax_total' => $this->taxTotal,
            'discount_total' => $this->discountTotal,
            'grand_total' => $this->grandTotal,
            'shipping_address' => $this->shippingAddress,
            'placed_at' => $this->placedAt,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
