<?php

namespace App\DTO\Request\Cart;

use Illuminate\Http\Request;

class CartItemRequestDTO
{
    public function __construct(
        public readonly int $productId,
        public readonly int $quantity,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            productId: (int) $request->input('product_id'),
            quantity: (int) $request->input('quantity', 1),
        );
    }

    public function toArray(): array
    {
        return [
            'product_id' => $this->productId,
            'quantity' => $this->quantity,
        ];
    }
}
