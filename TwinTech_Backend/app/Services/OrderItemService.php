<?php

namespace App\Services;

use App\Exceptions\NotFoundException;
use App\Models\OrderItem;
use App\Repositories\Contracts\OrderItemRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class OrderItemService extends BaseService
{
    protected OrderItemRepositoryContract $repository;

    public function __construct(OrderItemRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function getOrderItems(int $orderId): Collection
    {
        return $this->repository->findByOrder($orderId, ['product']);
    }

    public function show(int $id): OrderItem
    {
        $item = $this->repository->find($id, ['*'], ['product', 'order']);

        if ($item === null) {
            throw new NotFoundException('Order item not found');
        }

        return $item;
    }
}
