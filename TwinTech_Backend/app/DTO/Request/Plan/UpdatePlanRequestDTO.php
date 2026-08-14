<?php

namespace App\DTO\Request\Plan;

use Illuminate\Http\Request;

class UpdatePlanRequestDTO
{
    public function __construct(
        public readonly ?string $name,
        public readonly ?string $priceMonthly,
        public readonly ?string $tagline,
        public readonly ?array $features,
        public readonly ?bool $isFeatured,
        public readonly ?int $sortOrder,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            name: $request->input('name'),
            priceMonthly: $request->filled('price_monthly') ? (string) $request->input('price_monthly') : null,
            tagline: $request->input('tagline'),
            features: $request->has('features') ? $request->input('features') : null,
            isFeatured: $request->has('is_featured') ? (bool) $request->input('is_featured') : null,
            sortOrder: $request->filled('sort_order') ? (int) $request->input('sort_order') : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'price_monthly' => $this->priceMonthly,
            'tagline' => $this->tagline,
            'features' => $this->features,
            'is_featured' => $this->isFeatured,
            'sort_order' => $this->sortOrder,
        ], fn ($value) => $value !== null);
    }
}