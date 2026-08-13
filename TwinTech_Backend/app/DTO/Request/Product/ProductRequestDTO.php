<?php

namespace App\DTO\Request\Product;

use Illuminate\Http\Request;

class ProductRequestDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $slug,
        public readonly ?string $sku,
        public readonly string $brand,
        public readonly ?int $categoryId,
        public readonly string $price,
        public readonly ?string $compareAtPrice,
        public readonly ?string $badge,
        public readonly ?string $blurb,
        public readonly ?string $description,
        public readonly bool $isActive,
        public readonly bool $isFeatured,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            name: $request->string('name')->toString(),
            slug: $request->string('slug')->toString(),
            sku: $request->string('sku')->toString() ?: null,
            brand: $request->string('brand')->toString(),
            categoryId: $request->has('category_id') && $request->filled('category_id') ? (int) $request->integer('category_id') : null,
            price: $request->string('price')->toString(),
            compareAtPrice: $request->has('compare_at_price') ? ($request->string('compare_at_price')->toString() ?: null) : null,
            badge: $request->has('badge') ? ($request->string('badge')->toString() ?: null) : null,
            blurb: $request->has('blurb') ? ($request->string('blurb')->toString() ?: null) : null,
            description: $request->has('description') ? ($request->string('description')->toString() ?: null) : null,
            isActive: $request->boolean('is_active', true),
            isFeatured: $request->boolean('is_featured', false),
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'brand' => $this->brand,
            'category_id' => $this->categoryId,
            'price' => $this->price,
            'compare_at_price' => $this->compareAtPrice,
            'badge' => $this->badge,
            'blurb' => $this->blurb,
            'description' => $this->description,
            'is_active' => $this->isActive,
            'is_featured' => $this->isFeatured,
        ], fn ($value) => $value !== null);
    }
}
