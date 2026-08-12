<?php

namespace App\DTO\Request\Category;

use Illuminate\Http\Request;

class UpdateCategoryRequestDTO
{
    public function __construct(
        public readonly ?string $name,
        public readonly ?string $slug,
        public readonly ?string $parentId,
        public readonly ?string $icon,
        public readonly ?int $sortOrder,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            name: $request->has('name') ? $request->string('name')->toString() : null,
            slug: $request->has('slug') ? $request->string('slug')->toString() : null,
            parentId: $request->has('parent_id') ? ($request->string('parent_id')->toString() ?: null) : null,
            icon: $request->has('icon') ? ($request->string('icon')->toString() ?: null) : null,
            sortOrder: $request->has('sort_order') ? (int) $request->integer('sort_order') : null,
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
