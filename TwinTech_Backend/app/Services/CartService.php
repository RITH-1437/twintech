<?php

namespace App\Services;

use App\Exceptions\NotFoundException;
use App\Models\Cart;
use App\Repositories\Contracts\CartItemRepositoryContract;
use App\Repositories\Contracts\CartRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class CartService extends BaseService
{
    protected CartRepositoryContract $repository;

    public function __construct(
        CartRepositoryContract $repository,
        protected CartItemRepositoryContract $cartItemRepository,
    ) {
        $this->repository = $repository;
    }

    public function getOrCreateActiveCart(int $customerId): Cart
    {
        $cart = $this->repository->findActiveCartForCustomer($customerId);

        if ($cart === null) {
            $cart = $this->repository->create([
                'customer_id' => $customerId,
            ]);
        }

        return $cart;
    }

    public function getActiveCart(int $customerId): ?Cart
    {
        return $this->repository->findActiveCartForCustomer($customerId);
    }

    public function show(int $id): Cart
    {
        $cart = $this->repository->find($id, ['*'], ['customer', 'items.product']);

        if ($cart === null) {
            throw new NotFoundException('Cart not found');
        }

        return $cart;
    }

    public function clearCart(int $cartId): void
    {
        $this->cartItemRepository->clearCart($cartId);
        
        // Update cart timestamp
        $this->repository->update($cartId, ['updated_at' => now()]);
    }

    public function completeCart(int $cartId): Cart
    {
        $this->repository->update($cartId, ['status' => 'checked_out']);

        return $this->show($cartId);
    }

    public function calculateTotals(int $cartId): array
    {
        $cart = $this->show($cartId);

        $subtotal = 0;

        foreach ($cart->items as $item) {
            $subtotal += $item->qty * $item->unit_price;
        }

        return [
            'subtotal' => $subtotal,
            'item_count' => $cart->items->count(),
        ];
    }

    public function expireOldCarts(int $days = 30): int
    {
        return $this->repository->expireOldCarts($days);
    }

    public function delete(int $id): void
    {
        $this->assertCartExists($id);

        $this->cartItemRepository->clearCart($id);
        $this->repository->delete($id);
    }

    protected function assertCartExists(int $id): void
    {
        if ($this->repository->find($id) === null) {
            throw new NotFoundException('Cart not found');
        }
    }
}
