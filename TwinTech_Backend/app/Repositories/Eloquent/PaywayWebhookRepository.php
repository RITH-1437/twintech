<?php

namespace App\Repositories\Eloquent;

use App\Models\PaywayWebhook;
use App\Repositories\Contracts\PaywayWebhookRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class PaywayWebhookRepository extends BaseRepository implements PaywayWebhookRepositoryContract
{
    protected function modelClass(): string
    {
        return PaywayWebhook::class;
    }

    public function findByStatus(string $status, array $relations = []): Collection
    {
        return $this->model
            ->where('status', $status)
            ->with($relations)
            ->orderBy('received_at', 'desc')
            ->get();
    }

    public function findByEventId(string $eventId): ?PaywayWebhook
    {
        return $this->model
            ->where('event_id', $eventId)
            ->first();
    }

    public function findByPayment(int $paymentId, array $relations = []): Collection
    {
        return $this->model
            ->where('payment_id', $paymentId)
            ->with($relations)
            ->orderBy('received_at', 'desc')
            ->get();
    }

    public function updateStatus(int $id, string $status): bool
    {
        return $this->model
            ->where('id', $id)
            ->update(['status' => $status]);
    }
}
