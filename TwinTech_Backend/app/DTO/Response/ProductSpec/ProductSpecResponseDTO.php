<?php

namespace App\DTO\Response\ProductSpec;

use App\Models\ProductSpec;

class ProductSpecResponseDTO
{
    public static function fromSpec(ProductSpec $spec): array
    {
        return [
            'id' => $spec->id,
            'product_id' => $spec->product_id,
            'cpu' => $spec->cpu,
            'gpu' => $spec->gpu,
            'ram' => $spec->ram,
            'storage' => $spec->storage,
            'motherboard' => $spec->motherboard,
            'warranty_terms' => $spec->warranty_terms,
            'extra' => $spec->extra,
            'created_at' => $spec->created_at?->toISOString(),
            'updated_at' => $spec->updated_at?->toISOString(),
        ];
    }
}
