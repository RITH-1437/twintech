<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    use HasFactory, HasUuids;

    public const UPDATED_AT = null;

    protected $fillable = [
        'tran_id',
        'order_id',
        'customer_id',
        'batch_id',
        'amount',
        'fee',
        'method',
        'status',
        'auth_code',
        'raw_payload',
        'captured_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'fee' => 'decimal:2',
        'raw_payload' => 'array',
        'captured_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(PaywayBatch::class, 'batch_id');
    }

    public function webhooks(): HasMany
    {
        return $this->hasMany(PaywayWebhook::class);
    }

    /**
     * Computed Properties
     */
    public function getNetAttribute(): float
    {
        return $this->amount - $this->fee;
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

    public function isRefunded(): bool
    {
        return $this->status === 'refunded';
    }
}