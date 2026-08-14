<?php

namespace App\Repositories\Eloquent;

use App\Models\Notification;
use App\Repositories\Contracts\NotificationRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class NotificationRepository extends BaseRepository implements NotificationRepositoryContract
{
    protected function modelClass(): string
    {
        return Notification::class;
    }

    public function findByUser(int $userId, array $relations = []): Collection
    {
        return $this->model
            ->where('user_id', $userId)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findUnreadByUser(int $userId, array $relations = []): Collection
    {
        return $this->model
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function markAllAsRead(int $userId): int
    {
        return $this->model
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function deleteAllForUser(int $userId): int
    {
        return $this->model
            ->where('user_id', $userId)
            ->delete();
    }
}