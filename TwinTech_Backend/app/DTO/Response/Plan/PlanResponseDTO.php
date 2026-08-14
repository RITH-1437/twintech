<?php

namespace App\DTO\Response\Plan;

use App\Models\Plan;

class PlanResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $priceMonthly,
        public readonly float $priceYearly,
        public readonly ?string $tagline,
        public readonly ?array $features,
        public readonly bool $isFeatured,
        public readonly int $sortOrder,
        public readonly bool $isFree,
        public readonly string $createdAt,
        public readonly string $updatedAt,
    ) {}

    public static function fromModel(Plan $plan): self
    {
        return new self(
            id: $plan->id,
            name: $plan->name,
            priceMonthly: (string) $plan->price_monthly,
            priceYearly: (float) $plan->price_yearly,
            tagline: $plan->tagline,
            features: $plan->features,
            isFeatured: $plan->is_featured,
            sortOrder: $plan->sort_order,
            isFree: $plan->isFree(),
            createdAt: $plan->created_at?->toIso8601String() ?? '',
            updatedAt: $plan->updated_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price_monthly' => $this->priceMonthly,
            'price_yearly' => $this->priceYearly,
            'tagline' => $this->tagline,
            'features' => $this->features,
            'is_featured' => $this->isFeatured,
            'sort_order' => $this->sortOrder,
            'is_free' => $this->isFree,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}