<?php

namespace App\DTO\Request\Product;

use Illuminate\Http\Request;

class UpdateProductRequestDTO
{
    public function __construct(
        public readonly ?string $name,
        public readonly ?string $slug,
        public readonly ?string $sku,
        public readonly ?string $brand,
        public readonly ?int $categoryId,
        public readonly ?string $price,
        public readonly ?string $compareAtPrice,
        public readonly ?string $badge,
        public readonly ?string $blurb,
        public readonly ?string $description,
        public readonly ?bool $isActive,
        public readonly ?bool $isFeatured,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            name: $request->has('name') ? $request->string('name')->toString() : null,
            slug: $request->has('slug') ? $request->string('slug')->toString() : null,
            sku: $request->has('sku') ? ($request->string('sku')->toString() ?: null) : null,
            brand: $request->has('brand') ? $request->string('brand')->toString() : null,
            categoryId: $request->has('category_id') ? ($request->filled('category_id') ? (int) $request->integer('category_id') : null) : null,
            price: $request->has('price') ? $request->string('price')->toString() : null,
            compareAtPrice: $request->has('compare_at_price') ? ($request->string('compare_at_price')->toString() ?: null) : null,
            badge: $request->has('badge') ? ($request->string('badge')->toString() ?: null) : null,
            blurb: $request->has('blurb') ? ($request->string('blurb')->toString() ?: null) : null,
            description: $request->has('description') ? ($request->string('description')->toString() ?: null) : null,
            isActive: $request->has('is_active') ? $request->boolean('is_active') : null,
            isFeatured: $request->has('is_featured') ? $request->boolean('is_featured') : null,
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
