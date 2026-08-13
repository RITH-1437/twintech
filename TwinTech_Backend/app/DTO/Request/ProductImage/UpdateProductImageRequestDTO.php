<?php

namespace App\DTO\Request\ProductImage;

use Illuminate\Http\Request;

class UpdateProductImageRequestDTO
{
    public function __construct(
        public readonly ?string $url,
        public readonly ?string $alt,
        public readonly ?int $position,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            url: $request->has('url') ? $request->string('url')->toString() : null,
            alt: $request->has('alt') ? ($request->string('alt')->toString() ?: null) : null,
            position: $request->has('position') ? (int) $request->integer('position') : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'url' => $this->url,
            'alt' => $this->alt,
            'position' => $this->position,
        ], fn ($value) => $value !== null);
    }
}
