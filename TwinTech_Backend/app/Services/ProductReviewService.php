<?php

namespace App\Services;

use App\DTO\Request\ProductReview\ProductReviewRequestDTO;
use App\DTO\Request\ProductReview\UpdateProductReviewRequestDTO;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Models\ProductReview;
use App\Repositories\Contracts\CustomerRepositoryContract;
use App\Repositories\Contracts\ProductRepositoryContract;
use App\Repositories\Contracts\ProductReviewRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductReviewService extends BaseService
{
    protected ProductReviewRepositoryContract $repository;

    public function __construct(
        ProductReviewRepositoryContract $repository,
        protected ProductRepositoryContract $productRepository,
        protected CustomerRepositoryContract $customerRepository,
    ) {
        $this->repository = $repository;
    }

    public function forProduct(int $productId, int $perPage = 20): LengthAwarePaginator
    {
        $this->assertProductExists($productId);

        return $this->repository->findByProductId($productId, $perPage);
    }

    public function forCustomer(int $customerId): Collection
    {
        $this->assertCustomerExists($customerId);

        return $this->repository->findByCustomerId($customerId);
    }

    public function create(int $productId, ProductReviewRequestDTO $dto): ProductReview
    {
        $this->assertProductExists($productId);
        $this->assertCustomerExists($dto->customerId);

        // Check if customer already reviewed this product
        $existing = $this->repository->findByProductAndCustomer($productId, $dto->customerId);
        if ($existing !== null) {
            throw new ValidationException(
                ['product_id' => ['You have already reviewed this product']],
                'You have already reviewed this product'
            );
        }

        $attributes = array_merge(['product_id' => $productId], $dto->toArray());
        $attributes['status'] = 'pending'; // All reviews start as pending

        $review = $this->repository->create($attributes);

        // Update product rating statistics
        $this->updateProductRating($productId);

        return $review;
    }

    public function update(int $id, UpdateProductReviewRequestDTO $dto, int $customerId): ProductReview
    {
        $review = $this->repository->find($id);

        if ($review === null) {
            throw new NotFoundException('Review not found');
        }

        // Customers can only update their own reviews
        if ($review->customer_id !== $customerId) {
            throw new ValidationException(
                ['customer_id' => ['You can only update your own reviews']],
                'You can only update your own reviews'
            );
        }

        // Only pending or approved reviews can be updated
        if (! in_array($review->status, ['pending', 'approved'], true)) {
            throw new ValidationException(
                ['status' => ['Cannot update rejected reviews']],
                'Cannot update rejected reviews'
            );
        }

        $updated = $this->repository->update($id, $dto->toArray());

        if ($updated === null) {
            throw new NotFoundException('Review not found');
        }

        // Update product rating statistics
        $this->updateProductRating($review->product_id);

        return $updated;
    }

    public function delete(int $id, ?int $customerId = null): void
    {
        $review = $this->repository->find($id);

        if ($review === null) {
            throw new NotFoundException('Review not found');
        }

        // If customerId is provided, verify ownership
        if ($customerId !== null && $review->customer_id !== $customerId) {
            throw new ValidationException(
                ['customer_id' => ['You can only delete your own reviews']],
                'You can only delete your own reviews'
            );
        }

        $productId = $review->product_id;

        $deleted = $this->repository->delete($id);

        if (! $deleted) {
            throw new NotFoundException('Review not found');
        }

        // Update product rating statistics
        $this->updateProductRating($productId);
    }

    public function approve(int $id, int $moderatorId): ProductReview
    {
        $review = $this->repository->find($id);

        if ($review === null) {
            throw new NotFoundException('Review not found');
        }

        $updated = $this->repository->update($id, [
            'status' => 'approved',
            'moderated_by' => $moderatorId,
        ]);

        if ($updated === null) {
            throw new NotFoundException('Review not found');
        }

        // Update product rating statistics
        $this->updateProductRating($review->product_id);

        return $updated;
    }

    public function reject(int $id, int $moderatorId): ProductReview
    {
        $review = $this->repository->find($id);

        if ($review === null) {
            throw new NotFoundException('Review not found');
        }

        $updated = $this->repository->update($id, [
            'status' => 'rejected',
            'moderated_by' => $moderatorId,
        ]);

        if ($updated === null) {
            throw new NotFoundException('Review not found');
        }

        // Update product rating statistics (remove from average)
        $this->updateProductRating($review->product_id);

        return $updated;
    }

    public function pending(int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->findPending($perPage);
    }

    protected function updateProductRating(int $productId): void
    {
        $avgRating = $this->repository->calculateAverageRating($productId);
        $reviewCount = $this->repository->countReviews($productId, 'approved');

        $this->productRepository->update($productId, [
            'rating_avg' => $avgRating,
            'review_count' => $reviewCount,
        ]);
    }

    protected function assertProductExists(int $productId): void
    {
        if ($this->productRepository->find($productId) === null) {
            throw new NotFoundException('Product not found');
        }
    }

    protected function assertCustomerExists(int $customerId): void
    {
        if ($this->customerRepository->find($customerId) === null) {
            throw new NotFoundException('Customer not found');
        }
    }
}
