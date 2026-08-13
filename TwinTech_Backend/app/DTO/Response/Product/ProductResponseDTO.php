<?php

namespace App\DTO\Response\Product;

use App\DTO\Response\ProductImage\ProductImageResponseDTO;
use App\DTO\Response\ProductSpec\ProductSpecResponseDTO;
use App\Models\Product;

class ProductResponseDTO
{
    public static function fromProduct(Product $product): array
    {
        $data = [
            'id' => $product->id,
            'slug' => $product->slug,
            'sku' => $product->sku,
            'name' => $product->name,
            'brand' => $product->brand,
            'category_id' => $product->category_id,
            'price' => $product->price,
            'compare_at_price' => $product->compare_at_price,
            'badge' => $product->badge,
            'blurb' => $product->blurb,
            'description' => $product->description,
            'rating_avg' => $product->rating_avg,
            'review_count' => $product->review_count,
            'is_active' => $product->is_active,
            'is_featured' => $product->is_featured,
            'created_at' => $product->created_at?->toISOString(),
            'updated_at' => $product->updated_at?->toISOString(),
        ];

        if ($product->relationLoaded('category') && $product->category !== null) {
            $data['category'] = [
                'id' => $product->category->id,
                'slug' => $product->category->slug,
                'name' => $product->category->name,
            ];
        }

        if ($product->relationLoaded('images')) {
            $data['images'] = $product->images
                ->map(fn ($image) => ProductImageResponseDTO::fromImage($image))
                ->values()
                ->all();
        }

        if ($product->relationLoaded('spec') && $product->spec !== null) {
            $data['spec'] = ProductSpecResponseDTO::fromSpec($product->spec);
        }

        return $data;
    }
}
