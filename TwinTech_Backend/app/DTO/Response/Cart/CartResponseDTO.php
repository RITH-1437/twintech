<?php

namespace App\DTO\Response\Cart;

use App\Models\Cart;

class CartResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $customerId,
        public readonly ?string $customerName,
        public readonly string $status,
        public readonly string $createdAt,
        public readonly string $updatedAt,
    ) {}

    public static function fromModel(Cart $cart): self
    {
        return new self(
            id: $cart->id,
            customerId: $cart->customer_id,
            customerName: $cart->customer?->full_name ?? null,
            status: $cart->status ?? 'open',
            createdAt: $cart->created_at?->toIso8601String() ?? '',
            updatedAt: $cart->updated_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'customer_id' => $this->customerId,
            'customer_name' => $this->customerName,
            'status' => $this->status,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
