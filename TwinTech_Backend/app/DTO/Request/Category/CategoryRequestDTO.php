<?php

namespace App\DTO\Request\Category;

use Illuminate\Http\Request;

class CategoryRequestDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $slug,
        public readonly ?string $parentId,
        public readonly ?string $icon,
        public readonly int $sortOrder,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            name: $request->string('name')->toString(),
            slug: $request->string('slug')->toString(),
            parentId: $request->string('parent_id')->toString() ?: null,
            icon: $request->string('icon')->toString() ?: null,
            sortOrder: (int) $request->integer('sort_order', 0),
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'slug' => $this->slug,
            'parent_id' => $this->parentId,
            'icon' => $this->icon,
            'sort_order' => $this->sortOrder,
        ], fn ($value) => $value !== null);
    }
}
