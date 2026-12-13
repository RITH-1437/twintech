<?php

namespace App\Repositories\Eloquent;

use App\Models\ProductReview;
use App\Repositories\Contracts\ProductReviewRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductReviewRepository extends BaseRepository implements ProductReviewRepositoryContract
{
    protected function modelClass(): string
    {
        return ProductReview::class;
    }

    public function findByProductId(int $productId, int $perPage = 20): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->where('product_id', $productId)
            ->where('status', 'approved')
            ->with(['customer'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function findByCustomerId(int $customerId): Collection
    {
        return $this->model->newQuery()
            ->where('customer_id', $customerId)
            ->with(['product'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByProductAndCustomer(int $productId, int $customerId): ?object
    {
        return $this->model->newQuery()
            ->where('product_id', $productId)
            ->where('customer_id', $customerId)
            ->first();
    }

    public function findPending(int $perPage = 20): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->where('status', 'pending')
            ->with(['product', 'customer.profile'])
            ->orderBy('created_at', 'asc')
            ->paginate($perPage);
    }

    public function calculateAverageRating(int $productId): float
    {
        $avg = $this->model->newQuery()
            ->where('product_id', $productId)
            ->where('status', 'approved')
            ->avg('rating');

        return $avg ? round((float) $avg, 1) : 0.0;
    }

    public function countReviews(int $productId, string $status = 'approved'): int
    {
        return $this->model->newQuery()
            ->where('product_id', $productId)
            ->where('status', $status)
            ->count();
    }
}
