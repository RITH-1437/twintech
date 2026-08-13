<?php

namespace App\Repositories\Contracts;

use App\Models\Order;

interface OrderRepositoryContract extends BaseRepositoryContract
{
    public function findByCustomer(int $customerId, array $relations = []);

    public function findByOrderNumber(string $orderNumber, array $relations = []): ?Order;

    public function updateStatus(int $id, string $status): bool;

    public function filterByStatus(string $status, array $relations = []);

    public function filterByDateRange(string $from, string $to, array $relations = []);
}
