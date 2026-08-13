<?php

namespace App\Repositories\Contracts;

use App\Models\Payment;

interface PaymentRepositoryContract extends BaseRepositoryContract
{
    public function findByStatus(string $status, array $relations = []);

    public function findByMethod(string $method, array $relations = []);

    public function findByOrder(int $orderId, array $relations = []);

    public function findByTranId(string $tranId): ?Payment;

    public function updateStatus(int $id, string $status): bool;

    public function filterByDateRange(string $from, string $to, array $relations = []);
}
