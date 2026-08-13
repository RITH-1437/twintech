<?php

namespace App\DTO\Response\ProductReview;

use App\Models\ProductReview;

class ProductReviewResponseDTO
{
    public function __construct(
        public int $id,
        public int $productId,
        public int $customerId,
        public string $customerName,
        public int $rating,
        public ?string $comment,
        public string $status,
        public ?int $moderatedBy,
        public string $createdAt,
        public string $updatedAt,
    ) {}

    public static function fromModel(ProductReview $review): self
    {
        return new self(
            id: $review->id,
            productId: $review->product_id,
            customerId: $review->customer_id,
            customerName: $review->customer?->profile?->full_name ?? 'Unknown',
            rating: $review->rating,
            comment: $review->comment,
            status: $review->status,
            moderatedBy: $review->moderated_by,
            createdAt: $review->created_at->toISOString(),
            updatedAt: $review->updated_at->toISOString(),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->productId,
            'customer_id' => $this->customerId,
            'customer_name' => $this->customerName,
            'rating' => $this->rating,
            'comment' => $this->comment,
            'status' => $this->status,
            'moderated_by' => $this->moderatedBy,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
