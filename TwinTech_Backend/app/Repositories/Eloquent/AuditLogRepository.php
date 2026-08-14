<?php

namespace App\Repositories\Eloquent;

use App\Models\AuditLog;
use App\Repositories\Contracts\AuditLogRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class AuditLogRepository extends BaseRepository implements AuditLogRepositoryContract
{
    protected function modelClass(): string
    {
        return AuditLog::class;
    }

    public function findByUser(int $userId, array $relations = []): Collection
    {
        return $this->model
            ->where('actor_id', $userId)
            ->with($relations)
            ->orderBy('at', 'desc')
            ->get();
    }

    public function findByEntity(string $entityType, int $entityId, array $relations = []): Collection
    {
        return $this->model
            ->where('entity_type', $entityType)
            ->where('entity_id', $entityId)
            ->with($relations)
            ->orderBy('at', 'desc')
            ->get();
    }

    public function filter(array $filters, array $relations = []): Collection
    {
        $query = $this->model->with($relations);

        if (! empty($filters['actor_id'])) {
            $query->where('actor_id', $filters['actor_id']);
        }

        if (! empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (! empty($filters['entity_type'])) {
            $query->where('entity_type', $filters['entity_type']);
        }

        if (! empty($filters['entity_id'])) {
            $query->where('entity_id', $filters['entity_id']);
        }

        if (! empty($filters['severity'])) {
            $query->where('severity', $filters['severity']);
        }

        if (! empty($filters['date_from']) && ! empty($filters['date_to'])) {
            $query->whereBetween('at', [$filters['date_from'], $filters['date_to']]);
        }

        return $query->orderBy('at', 'desc')->get();
    }
}
