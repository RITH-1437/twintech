<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaywayBatch extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'batch_code',
        'window_start',
        'window_end',
        'txn_count',
        'gross',
        'fees',
        'expected_payout',
        'posted_payout',
        'status',
        'reconciled_by',
        'reconciled_at',
    ];

    protected $casts = [
        'window_start' => 'datetime',
        'window_end' => 'datetime',
        'txn_count' => 'integer',
        'gross' => 'decimal:2',
        'fees' => 'decimal:2',
        'expected_payout' => 'decimal:2',
        'posted_payout' => 'decimal:2',
        'reconciled_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'batch_id');
    }

    public function reconciledBy(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'reconciled_by');
    }

    /**
     * Computed Properties
     */
    public function getVarianceAttribute(): float
    {
        return $this->posted_payout - $this->expected_payout;
    }

    /**
     * Status Helpers
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isSettled(): bool
    {
        return $this->status === 'settled';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }
}