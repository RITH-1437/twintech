<?php

namespace App\Repositories\Contracts;

use App\Models\Invoice;

interface InvoiceRepositoryContract extends BaseRepositoryContract
{
    public function findByStatus(string $status, array $relations = []);

    public function findByCustomer(int $customerId, array $relations = []);

    public function findByOrder(int $orderId, array $relations = []);

    public function findByInvoiceNumber(string $invoiceNumber, array $relations = []): ?Invoice;

    public function updateStatus(int $id, string $status): bool;
}
