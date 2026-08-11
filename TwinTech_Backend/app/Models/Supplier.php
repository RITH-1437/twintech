<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'code',
        'name',
        'contact_email',
        'category',
        'lead_time_days',
        'total_spend',
        'status',
    ];

    protected $casts = [
        'lead_time_days' => 'integer',
        'total_spend' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    /**
     * Status Helpers
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isOnLeave(): bool
    {
        return $this->status === 'on_leave';
    }

    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }
}