<?php

namespace App\DTO\Response\Cart;

use App\Models\CartItem;

class CartItemResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $cartId,
        public readonly int $productId,
        public readonly ?string $productName,
        public readonly ?string $productSku,
        public readonly int $qty,
        public readonly float $unitPrice,
        public readonly float $lineTotal,
        public readonly string $createdAt,
        public readonly string $updatedAt,
    ) {}

    public static function fromModel(CartItem $item): self
    {
        return new self(
            id: $item->id,
            cartId: $item->cart_id,
            productId: $item->product_id,
            productName: $item->product?->name ?? null,
            productSku: $item->product?->sku ?? null,
            qty: $item->qty,
            unitPrice: $item->unit_price,
            lineTotal: $item->qty * $item->unit_price,
            createdAt: $item->created_at?->toIso8601String() ?? '',
            updatedAt: $item->updated_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'cart_id' => $this->cartId,
            'product_id' => $this->productId,
            'product_name' => $this->productName,
            'product_sku' => $this->productSku,
            'qty' => $this->qty,
            'unit_price' => $this->unitPrice,
            'line_total' => $this->lineTotal,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
