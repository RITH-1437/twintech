<?php

namespace App\Services;

use App\Exceptions\NotFoundException;
use App\Models\Notification;
use App\Repositories\Contracts\NotificationRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class NotificationService extends BaseService
{
    protected NotificationRepositoryContract $repository;

    public function __construct(NotificationRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function getUserNotifications(int $userId): Collection
    {
        return $this->repository->findByUser($userId);
    }

    public function getUnread(int $userId): Collection
    {
        return $this->repository->findUnreadByUser($userId);
    }

    public function markAsRead(int $id, int $userId): Notification
    {
        $notification = $this->show($id);

        $this->assertOwnsNotification($notification, $userId);

        if ($notification->isUnread()) {
            $notification->markAsRead();
        }

        return $this->show($id);
    }

    public function markAllAsRead(int $userId): int
    {
        return $this->repository->markAllAsRead($userId);
    }

    public function destroy(int $id, int $userId): void
    {
        $notification = $this->show($id);

        $this->assertOwnsNotification($notification, $userId);

        $this->repository->delete($id);
    }

    public function clear(int $userId): int
    {
        return $this->repository->deleteAllForUser($userId);
    }

    public function show(int $id): Notification
    {
        $notification = $this->repository->find($id);

        if ($notification === null) {
            throw new NotFoundException('Notification not found');
        }

        return $notification;
    }

    protected function assertOwnsNotification(Notification $notification, int $userId): void
    {
        if ((int) $notification->user_id !== $userId) {
            throw new NotFoundException('Notification not found');
        }
    }
}