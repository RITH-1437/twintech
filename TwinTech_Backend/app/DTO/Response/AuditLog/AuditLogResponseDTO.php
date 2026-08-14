<?php

namespace App\DTO\Response\AuditLog;

use App\DTO\BaseDTO;
use App\Models\AuditLog;

class AuditLogResponseDTO extends BaseDTO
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
}
