<?php

namespace App\Services;

use App\DTO\Request\Wishlist\WishlistRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\Wishlist;
use App\Repositories\Contracts\ProductRepositoryContract;
use App\Repositories\Contracts\WishlistRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class WishlistService extends BaseService
{
    protected WishlistRepositoryContract $repository;

    public function __construct(
        WishlistRepositoryContract $repository,
        protected ProductRepositoryContract $productRepository,
    ) {
        $this->repository = $repository;
    }

    public function getCustomerWishlist(int $customerId): Collection
    {
        return $this->repository->findByCustomer($customerId, ['product']);
    }

    public function addToWishlist(int $customerId, WishlistRequestDTO $dto): Wishlist
    {
        // Verify product exists
        $product = $this->productRepository->find($dto->productId);
        if ($product === null) {
            throw new NotFoundException('Product not found');
        }

        // Check if already in wishlist
        if ($this->repository->productExists($customerId, $dto->productId)) {
            throw new \Exception('Product already in wishlist');
        }

        return $this->repository->create([
            'customer_id' => $customerId,
            'product_id' => $dto->productId,
        ]);
    }

    public function removeFromWishlist(int $customerId, int $productId): int
    {
        $count = $this->repository->removeProduct($customerId, $productId);

        if ($count === 0) {
            throw new NotFoundException('Product not found in wishlist');
        }

        return $count;
    }

    public function show(int $id): Wishlist
    {
        $wishlist = $this->repository->find($id, ['*'], ['product']);

        if ($wishlist === null) {
            throw new NotFoundException('Wishlist item not found');
        }

        return $wishlist;
    }

    public function delete(int $id): void
    {
        $this->assertWishlistExists($id);

        $this->repository->delete($id);
    }

    protected function assertWishlistExists(int $id): void
    {
        if ($this->repository->find($id) === null) {
            throw new NotFoundException('Wishlist item not found');
        }
    }
}
