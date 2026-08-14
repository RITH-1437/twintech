<?php

namespace App\Services;

use App\Exceptions\NotFoundException;
use App\Models\AuditLog;
use App\Repositories\Contracts\AuditLogRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class AuditLogService extends BaseService
{
    protected AuditLogRepositoryContract $repository;

    public function __construct(AuditLogRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function all(array $filters = []): Collection
    {
        return $this->repository->filter($filters, ['actor']);
    }

    public function show(int $id): AuditLog
    {
        $log = $this->repository->find($id, ['*'], ['actor', 'entity']);

        if ($log === null) {
            throw new NotFoundException('Audit log not found');
        }

        return $log;
    }

    public function getUserActivity(int $userId): Collection
    {
        return $this->repository->findByUser($userId, ['actor']);
    }

    public function getEntityHistory(string $entityType, int $entityId): Collection
    {
        return $this->repository->findByEntity($entityType, $entityId, ['actor']);
    }

    public function log(
        string $action,
        string $entityType,
        ?int $entityId = null,
        ?int $actorId = null,
        string $severity = 'info',
        ?array $metadata = null,
        ?string $ip = null
    ): AuditLog {
        return AuditLog::log(
            action: $action,
            entityType: $entityType,
            entityId: $entityId,
            actorId: $actorId,
            severity: $severity,
            metadata: $metadata,
            ip: $ip
        );
    }
}
