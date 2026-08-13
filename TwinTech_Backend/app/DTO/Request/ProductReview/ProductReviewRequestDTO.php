<?php

namespace App\DTO\Request\ProductReview;

use Illuminate\Http\Request;

class ProductReviewRequestDTO
{
    public function __construct(
        public int $customerId,
        public int $rating,
        public ?string $comment = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            customerId: (int) $request->input('customer_id'),
            rating: (int) $request->input('rating'),
            comment: $request->input('comment'),
        );
    }

    public function toArray(): array
    {
        return [
            'customer_id' => $this->customerId,
            'rating' => $this->rating,
            'comment' => $this->comment,
        ];
    }
}
