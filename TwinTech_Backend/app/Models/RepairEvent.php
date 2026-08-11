<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairEvent extends Model
{
    use HasFactory, HasUuids;

    const UPDATED_AT = null;

    protected $fillable = [
        'repair_job_id',
        'label',
        'note',
        'actor_id',
        'at',
        'is_customer_visible',
        'attachments',
    ];

    protected $casts = [
        'at' => 'datetime',
        'is_customer_visible' => 'boolean',
        'attachments' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function repairJob(): BelongsTo
    {
        return $this->belongsTo(RepairJob::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'actor_id');
    }

    /**
     * Scopes
     */
    public function scopeCustomerVisible($query)
    {
        return $query->where('is_customer_visible', true);
    }

    public function scopeInternal($query)
    {
        return $query->where('is_customer_visible', false);
    }

    public function scopeOrderedByTime($query)
    {
        return $query->orderBy('at', 'desc');
    }
}
