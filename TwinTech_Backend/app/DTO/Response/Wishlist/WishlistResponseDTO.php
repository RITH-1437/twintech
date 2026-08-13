<?php

namespace App\DTO\Response\Wishlist;

use App\Models\Wishlist;

class WishlistResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $customerId,
        public readonly int $productId,
        public readonly ?string $productName,
        public readonly ?string $productSku,
        public readonly ?float $productPrice,
        public readonly string $createdAt,
    ) {}

    public static function fromModel(Wishlist $wishlist): self
    {
        return new self(
            id: $wishlist->id,
            customerId: $wishlist->customer_id,
            productId: $wishlist->product_id,
            productName: $wishlist->product?->product_name ?? null,
            productSku: $wishlist->product?->sku ?? null,
            productPrice: $wishlist->product?->base_price ?? null,
            createdAt: $wishlist->created_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'customer_id' => $this->customerId,
            'product_id' => $this->productId,
            'product_name' => $this->productName,
            'product_sku' => $this->productSku,
            'product_price' => $this->productPrice,
            'created_at' => $this->createdAt,
        ];
    }
}
