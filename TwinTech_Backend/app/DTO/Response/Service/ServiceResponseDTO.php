<?php

namespace App\DTO\Response\Service;

use App\Models\Service;

class ServiceResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $slug,
        public readonly string $title,
        public readonly ?float $price,
        public readonly ?string $turnaround,
        public readonly ?string $sla,
        public readonly ?string $description,
        public readonly bool $isActive,
        public readonly ?string $createdAt,
    ) {}

    public static function fromModel(Service $service): self
    {
        return new self(
            id: $service->id,
            slug: $service->slug,
            title: $service->title,
            price: $service->price !== null ? (float) $service->price : null,
            turnaround: $service->turnaround,
            sla: $service->sla,
            description: $service->description,
            isActive: (bool) $service->is_active,
            createdAt: $service->created_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'price' => $this->price,
            'turnaround' => $this->turnaround,
            'sla' => $this->sla,
            'description' => $this->description,
            'is_active' => $this->isActive,
            'created_at' => $this->createdAt,
        ];
    }
}