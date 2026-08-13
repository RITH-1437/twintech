<?php

namespace App\Repositories\Eloquent;

use App\Models\OrderItem;
use App\Repositories\Contracts\OrderItemRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class OrderItemRepository extends BaseRepository implements OrderItemRepositoryContract
{
    protected function modelClass(): string
    {
        return OrderItem::class;
    }

    public function findByOrder(int $orderId, array $relations = []): Collection
    {
        return $this->model
            ->where('order_id', $orderId)
            ->with($relations)
            ->get();
    }

    public function createFromCart(int $orderId, array $cartItems): array
    {
        $orderItems = [];

        foreach ($cartItems as $item) {
            $orderItems[] = $this->create([
                'order_id' => $orderId,
                'product_id' => $item['product_id'],
                'qty' => $item['qty'],
                'unit_price' => $item['unit_price'],
                'line_total' => $item['line_total'],
            ]);
        }

        return $orderItems;
    }
}
