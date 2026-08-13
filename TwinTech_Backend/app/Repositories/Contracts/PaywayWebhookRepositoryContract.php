<?php

namespace App\Repositories\Contracts;

use App\Models\PaywayWebhook;

interface PaywayWebhookRepositoryContract extends BaseRepositoryContract
{
    public function findByStatus(string $status, array $relations = []);

    public function findByEventId(string $eventId): ?PaywayWebhook;

    public function findByPayment(int $paymentId, array $relations = []);

    public function updateStatus(int $id, string $status): bool;
}
