<?php

namespace App\DTO\Response\Notification;

use App\Models\Notification;

class NotificationResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $userId,
        public readonly string $title,
        public readonly ?string $body,
        public readonly string $type,
        public readonly bool $isRead,
        public readonly ?string $readAt,
        public readonly ?string $entityType,
        public readonly ?int $entityId,
        public readonly string $createdAt,
    ) {}

    public static function fromModel(Notification $notification): self
    {
        return new self(
            id: $notification->id,
            userId: $notification->user_id,
            title: $notification->title,
            body: $notification->body,
            type: $notification->type,
            isRead: $notification->isRead(),
            readAt: $notification->read_at?->toIso8601String(),
            entityType: $notification->entity_type,
            entityId: $notification->entity_id,
            createdAt: $notification->created_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->userId,
            'title' => $this->title,
            'body' => $this->body,
            'type' => $this->type,
            'is_read' => $this->isRead,
            'read_at' => $this->readAt,
            'entity_type' => $this->entityType,
            'entity_id' => $this->entityId,
            'created_at' => $this->createdAt,
        ];
    }
}