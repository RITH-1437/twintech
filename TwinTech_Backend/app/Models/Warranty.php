<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warranty extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'customer_id',
        'stock_unit_id',
        'order_item_id',
        'device_label',
        'serial',
        'purchased_at',
        'covered_until',
        'terms',
        'status',
    ];

    protected $casts = [
        'purchased_at' => 'datetime',
        'covered_until' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function stockUnit(): BelongsTo
    {
        return $this->belongsTo(StockUnit::class);
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(WarrantyClaim::class);
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                     ->where('covered_until', '>', now());
    }

    public function scopeExpired($query)
    {
        return $query->where(function ($q) {
            $q->where('status', 'expired')
              ->orWhere('covered_until', '<=', now());
        });
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Helper Methods
     */
    public function isActive(): bool
    {
        return $this->status === 'active' && $this->covered_until->isFuture();
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired' || $this->covered_until->isPast();
    }

    public function expire(): void
    {
        $this->update(['status' => 'expired']);
    }

    public function void(): void
    {
        $this->update(['status' => 'voided']);
    }
}
