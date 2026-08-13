<?php

namespace App\DTO\Request\Wishlist;

use Illuminate\Http\Request;

class WishlistRequestDTO
{
    public function __construct(
        public readonly int $productId,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            productId: (int) $request->input('product_id'),
        );
    }

    public function toArray(): array
    {
        return [
            'product_id' => $this->productId,
        ];
    }
}
