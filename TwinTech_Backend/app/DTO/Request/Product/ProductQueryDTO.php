<?php

namespace App\DTO\Request\Product;

use Illuminate\Http\Request;

class ProductQueryDTO
{
    public function __construct(
        public readonly ?int $categoryId,
        public readonly ?float $minPrice,
        public readonly ?float $maxPrice,
        public readonly ?string $search,
        public readonly ?bool $isFeatured,
        public readonly string $sort,
        public readonly string $order,
        public readonly int $perPage,
    ) {}

    public static function fromRequest(Request $request): self
    {
        $sort = $request->string('sort', 'created_at')->toString();
        if (! in_array($sort, ['price', 'name', 'created_at'], true)) {
            $sort = 'created_at';
        }

        $order = strtolower($request->string('order', 'desc')->toString());
        if (! in_array($order, ['asc', 'desc'], true)) {
            $order = 'desc';
        }

        return new self(
            categoryId: $request->has('category_id') && $request->filled('category_id') ? (int) $request->integer('category_id') : null,
            minPrice: $request->has('min_price') && $request->filled('min_price') ? (float) $request->float('min_price') : null,
            maxPrice: $request->has('max_price') && $request->filled('max_price') ? (float) $request->float('max_price') : null,
            search: $request->has('search') ? ($request->string('search')->toString() ?: null) : null,
            isFeatured: $request->has('is_featured') ? $request->boolean('is_featured') : null,
            sort: $sort,
            order: $order,
            perPage: min((int) $request->integer('per_page', 20), 100),
        );
    }
}
