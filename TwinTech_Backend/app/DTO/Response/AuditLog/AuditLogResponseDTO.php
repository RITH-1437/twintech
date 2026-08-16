<?php

namespace App\DTO\Response\AuditLog;

use App\Models\AuditLog;

class AuditLogResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $actor_id,
        public readonly ?string $actor_name,
        public readonly string $action,
        public readonly string $entity_type,
        public readonly ?int $entity_id,
        public readonly string $severity,
        public readonly ?string $ip,
        public readonly ?array $metadata,
        public readonly string $at,
        public readonly string $created_at,
    ) {}

    public static function fromModel(AuditLog $log): self
    {
        return new self(
            id: $log->id,
            actor_id: $log->actor_id,
            actor_name: $log->actor?->full_name,
            action: $log->action,
            entity_type: $log->entity_type,
            entity_id: $log->entity_id,
            severity: $log->severity,
            ip: $log->ip,
            metadata: $log->metadata,
            at: $log->at->toISOString(),
            created_at: $log->created_at->toISOString(),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'actor_id' => $this->actor_id,
            'actor_name' => $this->actor_name,
            'action' => $this->action,
            'entity_type' => $this->entity_type,
            'entity_id' => $this->entity_id,
            'severity' => $this->severity,
            'ip' => $this->ip,
            'metadata' => $this->metadata,
            'at' => $this->at,
            'created_at' => $this->created_at,
        ];
    }
}
