<?php

namespace App\Services;

use App\DTO\Request\Order\CheckoutRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\Order;
use App\Repositories\Contracts\CartRepositoryContract;
use App\Repositories\Contracts\CouponRedemptionRepositoryContract;
use App\Repositories\Contracts\CouponRepositoryContract;
use App\Repositories\Contracts\OrderItemRepositoryContract;
use App\Repositories\Contracts\OrderRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class OrderService extends BaseService
{
    protected OrderRepositoryContract $repository;

    public function __construct(
        OrderRepositoryContract $repository,
        protected CartRepositoryContract $cartRepository,
        protected OrderItemRepositoryContract $orderItemRepository,
        protected CouponRepositoryContract $couponRepository,
        protected CouponRedemptionRepositoryContract $redemptionRepository,
        protected CouponService $couponService,
    ) {
        $this->repository = $repository;
    }

    public function all(): Collection
    {
        return $this->repository->all(['*'], ['customer', 'store', 'items']);
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, ['*'], ['customer', 'store', 'items']);
    }

    public function paginateByStatus(string $status, int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->paginateByStatus($status, $perPage, ['customer', 'store', 'items']);
    }

    public function getCustomerOrders(int $customerId): Collection
    {
        return $this->repository->findByCustomer($customerId, ['store', 'items']);
    }

    public function show(int $id): Order
    {
        $order = $this->repository->find($id, ['*'], ['customer', 'store', 'items.product']);

        if ($order === null) {
            throw new NotFoundException('Order not found');
        }

        return $order;
    }

    public function findByOrderNumber(string $orderNumber): Order
    {
        $order = $this->repository->findByOrderNumber($orderNumber, ['customer', 'store', 'items.product']);

        if ($order === null) {
            throw new NotFoundException('Order not found');
        }

        return $order;
    }

    public function checkout(CheckoutRequestDTO $dto): Order
    {
        // Get active cart
        $cart = $this->cartRepository->findActiveCartForCustomer($dto->customerId);

        if ($cart === null || $cart->items->isEmpty()) {
            throw new \Exception('Cart is empty');
        }

        // Calculate totals
        $subtotal = 0;
        foreach ($cart->items as $item) {
            $subtotal += $item->qty * $item->unit_price;
        }

        $shippingAmount = 0; // TODO: Calculate based on shipping method
        $taxAmount = $subtotal * 0.10; // 10% tax
        $discountAmount = 0;
        $couponId = null;

        // Apply coupon if provided
        if ($dto->couponCode) {
            $validation = $this->couponService->validateCoupon($dto->couponCode, $subtotal);

            if (!$validation['valid']) {
                throw new \Exception($validation['message']);
            }

            $discountAmount = $validation['discount_amount'];
            $couponId = $validation['coupon_id'];
        }

        $totalAmount = $subtotal + $shippingAmount + $taxAmount - $discountAmount;

        // Create order
        $order = $this->repository->create([
            'order_number' => $this->generateOrderNumber(),
            'customer_id' => $dto->customerId,
            'store_id' => $dto->storeId,
            'status' => 'pending',
            'subtotal' => $subtotal,
            'shipping_total' => $shippingAmount,
            'tax_total' => $taxAmount,
            'discount_total' => $discountAmount,
            'grand_total' => $totalAmount,
            'shipping_address' => $dto->shippingAddress ? ['address' => $dto->shippingAddress] : null,
        ]);

        // Create order items from cart
        $cartItemsData = $cart->items->map(function ($item) {
            return [
                'product_id' => $item->product_id,
                'qty' => $item->qty,
                'unit_price' => $item->unit_price,
                'line_total' => $item->qty * $item->unit_price,
            ];
        })->toArray();

        $this->orderItemRepository->createFromCart($order->id, $cartItemsData);

        // Record coupon redemption if used
        if ($couponId) {
            $this->redemptionRepository->create([
                'coupon_id' => $couponId,
                'customer_id' => $dto->customerId,
                'order_id' => $order->id,
                'amount_off' => $discountAmount,
            ]);

            // Increment coupon usage
            $this->couponService->incrementUsage($couponId);
        }

        // Mark cart as checked out
        $this->cartRepository->update($cart->id, ['status' => 'checked_out']);

        return $this->show($order->id);
    }

    public function cancel(int $id): Order
    {
        $order = $this->show($id);

        if (!in_array($order->status, ['pending', 'paid'])) {
            throw new \Exception('Order cannot be cancelled');
        }

        $this->repository->updateStatus($id, 'cancelled');

        return $this->show($id);
    }

    public function fulfill(int $id): Order
    {
        $order = $this->show($id);

        if ($order->status !== 'paid') {
            throw new \Exception('Only paid orders can be fulfilled');
        }

        $this->repository->updateStatus($id, 'fulfilled');

        return $this->show($id);
    }

    public function refund(int $id): Order
    {
        $order = $this->show($id);

        if ($order->status !== 'paid' && $order->status !== 'fulfilled') {
            throw new \Exception('Order cannot be refunded');
        }

        $this->repository->updateStatus($id, 'refunded');

        return $this->show($id);
    }

    public function updateStatus(int $id, string $status): Order
    {
        $this->assertOrderExists($id);

        $this->repository->updateStatus($id, $status);

        return $this->show($id);
    }

    public function filterByStatus(string $status): Collection
    {
        return $this->repository->filterByStatus($status, ['customer', 'store']);
    }

    protected function generateOrderNumber(): string
    {
        $prefix = 'ORD';
        $date = now()->format('Ymd');
        $random = strtoupper(Str::random(4));

        return "{$prefix}-{$date}-{$random}";
    }

    protected function assertOrderExists(int $id): void
    {
        if ($this->repository->find($id) === null) {
            throw new NotFoundException('Order not found');
        }
    }
}
