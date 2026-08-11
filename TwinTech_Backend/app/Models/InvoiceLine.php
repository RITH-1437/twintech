<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceLine extends Model
{
    use HasFactory, HasUuids;

    const UPDATED_AT = null;

    protected $fillable = [
        'invoice_id',
        'description',
        'qty',
        'unit_price',
        'line_total',
        'tax_rate',
    ];

    protected $casts = [
        'qty' => 'integer',
        'unit_price' => 'decimal:2',
        'line_total' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Computed Properties
     */
    public function getSubtotalAttribute(): float
    {
        return $this->qty * $this->unit_price;
    }

    public function getTaxAmountAttribute(): float
    {
        return $this->line_total * ($this->tax_rate / 100);
    }

    public function getTotalWithTaxAttribute(): float
    {
        return $this->line_total + $this->getTaxAmountAttribute();
    }
}
