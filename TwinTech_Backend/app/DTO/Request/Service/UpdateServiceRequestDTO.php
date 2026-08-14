<?php

namespace App\DTO\Request\Service;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UpdateServiceRequestDTO
{
    public function __construct(
        public readonly ?string $title,
        public readonly ?float $price,
        public readonly ?string $turnaround,
        public readonly ?string $sla,
        public readonly ?string $description,
        public readonly ?bool $isActive,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            title: $request->input('title'),
            price: $request->filled('price') ? (float) $request->input('price') : null,
            turnaround: $request->input('turnaround'),
            sla: $request->input('sla'),
            description: $request->input('description'),
            isActive: $request->filled('is_active') ? (bool) $request->input('is_active') : null,
        );
    }

    public function toArray(): array
    {
        $data = array_filter([
            'title' => $this->title,
            'price' => $this->price,
            'turnaround' => $this->turnaround,
            'sla' => $this->sla,
            'description' => $this->description,
            'is_active' => $this->isActive,
        ], fn ($value) => $value !== null);

        if ($this->title !== null) {
            $data['slug'] = Str::slug($this->title);
        }

        return $data;
    }
}