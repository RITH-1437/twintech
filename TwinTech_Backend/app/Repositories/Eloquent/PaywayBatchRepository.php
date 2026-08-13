<?php

namespace App\Repositories\Eloquent;

use App\Models\PaywayBatch;
use App\Repositories\Contracts\PaywayBatchRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class PaywayBatchRepository extends BaseRepository implements PaywayBatchRepositoryContract
{
    protected function modelClass(): string
    {
        return PaywayBatch::class;
    }

    public function findByStatus(string $status, array $relations = []): Collection
    {
        return $this->model
            ->where('status', $status)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByBatchCode(string $batchCode): ?PaywayBatch
    {
        return $this->model
            ->where('batch_code', $batchCode)
            ->first();
    }

    public function updateStatus(int $id, string $status): bool
    {
        return $this->model
            ->where('id', $id)
            ->update(['status' => $status]);
    }

    public function transactions(int $batchId, array $relations = []): Collection
    {
        return $this->model
            ->find($batchId)
            ?->payments()
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get() ?? new Collection;
    }
}
