<?php

namespace App\DTO\Request\ProductReview;

use Illuminate\Http\Request;

class UpdateProductReviewRequestDTO
{
    public function __construct(
        public ?int $rating = null,
        public ?string $comment = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            rating: $request->has('rating') ? (int) $request->input('rating') : null,
            comment: $request->input('comment'),
        );
    }

    public function toArray(): array
    {
        $data = [];

        if ($this->rating !== null) {
            $data['rating'] = $this->rating;
        }

        if ($this->comment !== null) {
            $data['comment'] = $this->comment;
        }

        return $data;
    }
}
