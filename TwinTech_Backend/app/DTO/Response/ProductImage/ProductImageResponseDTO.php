<?php

namespace App\DTO\Response\ProductImage;

use App\Models\ProductImage;

class ProductImageResponseDTO
{
    public function __construct(
        public int $id,
        public int $productId,
        public string $url,
        public ?string $alt,
        public int $position,
        public bool $isPrimary,
        public ?string $createdAt,
    ) {}

    public static function fromModel(ProductImage $image): self
    {
        return new self(
            id: $image->id,
            productId: $image->product_id,
            url: $image->url,
            alt: $image->alt,
            position: $image->position,
            isPrimary: (bool) $image->is_primary,
            createdAt: $image->created_at?->toISOString(),
        );
    }

    public static function fromImage(ProductImage $image): array
    {
        return self::fromModel($image)->toArray();
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->productId,
            'url' => $this->url,
            'alt' => $this->alt,
            'position' => $this->position,
            'is_primary' => $this->isPrimary,
            'created_at' => $this->createdAt,
        ];
    }
}
