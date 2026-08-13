<?php

namespace App\DTO\Request\ProductImage;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class ProductImageRequestDTO
{
    public function __construct(
        public readonly UploadedFile $file,
        public readonly ?string $alt,
        public readonly int $position,
        public readonly ?bool $isPrimary,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            file: $request->file('image'),
            alt: $request->has('alt') ? ($request->string('alt')->toString() ?: null) : null,
            position: (int) $request->integer('position', 0),
            isPrimary: $request->has('is_primary') ? filter_var($request->input('is_primary'), FILTER_VALIDATE_BOOLEAN) : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'alt' => $this->alt,
            'position' => $this->position,
            'is_primary' => $this->isPrimary,
        ], fn ($value) => $value !== null);
    }
}