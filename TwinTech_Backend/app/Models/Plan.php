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

    // Note: is_active field doesn't exist in migration, using alternative scopes
    public function scopeActive($query)
    {
        // Since there's no is_active field, return all plans
        return $query;
    }

    public function scopeInactive($query)
    {
        // Since there's no is_active field, return empty
        return $query->whereRaw('1 = 0');
    }

    public function scopeMonthly($query)
    {
        // All plans are monthly based on schema
        return $query;
    }

    public function scopeYearly($query)
    {
        // No yearly billing cycle in schema
        return $query->whereRaw('1 = 0');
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

    public function feature(): void
    {
        $this->update(['is_featured' => true]);
    }

    public function unfeature(): void
    {
        $this->update(['is_featured' => false]);
    }

    // Note: These methods exist for compatibility but is_active doesn't exist in schema
    public function activate(): void
    {
        // No-op since is_active field doesn't exist
    }

    public function deactivate(): void
    {
        // No-op since is_active field doesn't exist
    }
}
