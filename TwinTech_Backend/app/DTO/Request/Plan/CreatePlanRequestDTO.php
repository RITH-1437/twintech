<?php

namespace App\DTO\Request\Plan;

use Illuminate\Http\Request;

class CreatePlanRequestDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $priceMonthly,
        public readonly ?string $tagline,
        public readonly ?array $features,
        public readonly bool $isFeatured,
        public readonly int $sortOrder,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            name: (string) $request->input('name'),
            priceMonthly: (string) $request->input('price_monthly', '0'),
            tagline: $request->input('tagline'),
            features: $request->input('features'),
            isFeatured: (bool) $request->input('is_featured', false),
            sortOrder: (int) $request->input('sort_order', 0),
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'price_monthly' => $this->priceMonthly,
            'tagline' => $this->tagline,
            'features' => $this->features,
            'is_featured' => $this->isFeatured,
            'sort_order' => $this->sortOrder,
        ];
    }
}