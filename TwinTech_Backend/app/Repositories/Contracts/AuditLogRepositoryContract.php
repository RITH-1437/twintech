<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface AuditLogRepositoryContract extends BaseRepositoryContract
{
    public function findByUser(int $userId, array $relations = []): Collection;

    public function findByEntity(string $entityType, int $entityId, array $relations = []): Collection;

    public function filter(array $filters, array $relations = []): Collection;
}
