<?php

namespace App\DTO\Request\Service;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CreateServiceRequestDTO
{
    public function __construct(
        public readonly string $title,
        public readonly ?float $price,
        public readonly ?string $turnaround,
        public readonly ?string $sla,
        public readonly ?string $description,
        public readonly bool $isActive,
    ) {}

    public static function fromRequest(Request $request): self
    {
        $title = (string) $request->input('title');

        return new self(
            title: $title,
            price: $request->filled('price') ? (float) $request->input('price') : null,
            turnaround: $request->input('turnaround'),
            sla: $request->input('sla'),
            description: $request->input('description'),
            isActive: $request->filled('is_active')
                ? (bool) $request->input('is_active')
                : true,
        );
    }

    public function toArray(): array
    {
        return [
            'slug' => Str::slug($this->title),
            'title' => $this->title,
            'price' => $this->price,
            'turnaround' => $this->turnaround,
            'sla' => $this->sla,
            'description' => $this->description,
            'is_active' => $this->isActive,
        ];
    }
}