<?php

namespace App\Services;

use App\DTO\Request\Cart\CartItemRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\CartItem;
use App\Repositories\Contracts\CartItemRepositoryContract;
use App\Repositories\Contracts\CartRepositoryContract;
use App\Repositories\Contracts\InventoryItemRepositoryContract;
use App\Repositories\Contracts\ProductRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class CartItemService extends BaseService
{
    protected CartItemRepositoryContract $repository;

    public function __construct(
        CartItemRepositoryContract $repository,
        protected CartRepositoryContract $cartRepository,
        protected ProductRepositoryContract $productRepository,
        protected InventoryItemRepositoryContract $inventoryRepository,
    ) {
        $this->repository = $repository;
    }

    public function getCartItems(int $cartId): Collection
    {
        return $this->repository->findByCart($cartId, ['product']);
    }

    public function addToCart(int $cartId, CartItemRequestDTO $dto): CartItem
    {
        // Verify product exists and get price
        $product = $this->productRepository->find($dto->productId);
        if ($product === null) {
            throw new NotFoundException('Product not found');
        }

        // Check if item already exists in cart
        $existingItem = $this->repository->findByCartAndProduct($cartId, $dto->productId);

        if ($existingItem !== null) {
            // Update quantity
            $newQuantity = $existingItem->qty + $dto->quantity;
            return $this->updateQuantity($existingItem->id, $newQuantity);
        }

        // Create new cart item with price snapshot
        $item = $this->repository->create([
            'cart_id' => $cartId,
            'product_id' => $dto->productId,
            'qty' => $dto->quantity,
            'unit_price' => $product->price,
        ]);

        // Update cart timestamp
        $this->cartRepository->update($cartId, ['updated_at' => now()]);

        return $item;
    }

    public function updateQuantity(int $id, int $quantity): CartItem
    {
        $item = $this->show($id);

        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be greater than 0');
        }

        $this->repository->update($id, [
            'qty' => $quantity,
        ]);

        // Update cart timestamp
        $this->cartRepository->update($item->cart_id, ['updated_at' => now()]);

        return $this->show($id);
    }

    public function show(int $id): CartItem
    {
        $item = $this->repository->find($id, ['*'], ['product']);

        if ($item === null) {
            throw new NotFoundException('Cart item not found');
        }

        return $item;
    }

    public function delete(int $id): void
    {
        $item = $this->show($id);
        $cartId = $item->cart_id;

        $this->repository->delete($id);

        // Update cart timestamp
        $this->cartRepository->update($cartId, ['updated_at' => now()]);
    }

    public function clearCart(int $cartId): int
    {
        $count = $this->repository->clearCart($cartId);

        // Update cart timestamp
        $this->cartRepository->update($cartId, ['updated_at' => now()]);

        return $count;
    }

    public function checkStockAvailability(int $productId, int $quantity): bool
    {
        // Get total available inventory across all warehouses
        $inventoryItems = $this->inventoryRepository->all()
            ->where('product_id', $productId);

        $totalAvailable = $inventoryItems->sum(function ($item) {
            return $item->on_hand - $item->reserved;
        });

        return $totalAvailable >= $quantity;
    }
}
