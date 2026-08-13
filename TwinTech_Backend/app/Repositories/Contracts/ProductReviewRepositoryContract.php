<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductReviewRepositoryContract extends BaseRepositoryContract
{
    public function findByProductId(int $productId, int $perPage = 20): LengthAwarePaginator;

    public function findByCustomerId(int $customerId): Collection;

    public function findByProductAndCustomer(int $productId, int $customerId): ?object;

    public function findPending(int $perPage = 20): LengthAwarePaginator;

    public function calculateAverageRating(int $productId): ?float;

    public function countReviews(int $productId, string $status = 'approved'): int;
}
