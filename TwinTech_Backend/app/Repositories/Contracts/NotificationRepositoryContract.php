<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface NotificationRepositoryContract extends BaseRepositoryContract
{
    public function findByUser(int $userId, array $relations = []): Collection;

    public function findUnreadByUser(int $userId, array $relations = []): Collection;

    public function markAllAsRead(int $userId): int;

    public function deleteAllForUser(int $userId): int;
}