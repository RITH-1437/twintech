<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AuditLog extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'actor_id',
        'action',
        'entity_type',
        'entity_id',
        'severity',
        'ip',
        'metadata',
        'at',
    ];

    protected $casts = [
        'actor_id' => 'integer',
        'entity_id' => 'integer',
        'metadata' => 'array',
        'at' => 'datetime',
        'created_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'actor_id');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scopes
     */
    public function scopeByActor($query, int $actorId)
    {
        return $query->where('actor_id', $actorId);
    }

    public function scopeByAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    public function scopeByEntityType($query, string $entityType)
    {
        return $query->where('entity_type', $entityType);
    }

    public function scopeByEntity($query, string $entityType, int $entityId)
    {
        return $query->where('entity_type', $entityType)
            ->where('entity_id', $entityId);
    }

    public function scopeBySeverity($query, string $severity)
    {
        return $query->where('severity', $severity);
    }

    public function scopeDateRange($query, string $from, string $to)
    {
        return $query->whereBetween('at', [$from, $to]);
    }

    public function scopeRecent($query, int $limit = 50)
    {
        return $query->orderBy('at', 'desc')->limit($limit);
    }

    /**
     * Helper Methods
     */
    public function isInfo(): bool
    {
        return $this->severity === 'info';
    }

    public function isWarning(): bool
    {
        return $this->severity === 'warning';
    }

    public function isError(): bool
    {
        return $this->severity === 'error';
    }

    public function isCritical(): bool
    {
        return $this->severity === 'critical';
    }

    /**
     * Static Helper to Log Actions
     */
    public static function log(
        string $action,
        string $entityType,
        ?int $entityId = null,
        ?int $actorId = null,
        string $severity = 'info',
        ?array $metadata = null,
        ?string $ip = null
    ): self {
        return self::create([
            'actor_id' => $actorId ?? auth()->id(),
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'severity' => $severity,
            'ip' => $ip ?? request()->ip(),
            'metadata' => $metadata,
            'at' => now(),
        ]);
    }
}
