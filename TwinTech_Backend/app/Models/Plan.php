<?php

namespace App\Models;

use App\Casts\PostgresArrayCast;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price_monthly',
        'tagline',
        'features',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'price_monthly' => 'decimal:2',
        'features' => PostgresArrayCast::class,
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scopes
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }

    /**
     * Helper Methods
     */
    public function getPriceYearlyAttribute(): float
    {
        return $this->price_monthly * 12;
    }

    public function isFree(): bool
    {
        return $this->price_monthly == 0;
    }
}
