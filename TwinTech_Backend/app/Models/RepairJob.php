<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RepairJob extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'job_number',
        'customer_id',
        'device_label',
        'serial',
        'issue',
        'technician_id',
        'store_id',
        'status',
        'priority',
        'quote_amount',
        'final_amount',
        'quote_approved_at',
        'due_at',
        'completed_at',
        'warranty_claim_id',
    ];

    protected $casts = [
        'quote_amount' => 'decimal:2',
        'final_amount' => 'decimal:2',
        'quote_approved_at' => 'datetime',
        'due_at' => 'datetime',
        'completed_at' => 'datetime',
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

    public function technician(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'technician_id');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function warrantyClaim(): BelongsTo
    {
        return $this->belongsTo(WarrantyClaim::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(RepairEvent::class);
    }

    public function parts(): HasMany
    {
        return $this->hasMany(RepairPart::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    /**
     * Scopes
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByPriority($query, string $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['received', 'diagnosed', 'quoted']);
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeOverdue($query)
    {
        return $query->whereNotNull('due_at')
                     ->where('due_at', '<', now())
                     ->whereNotIn('status', ['completed', 'cancelled', 'picked_up']);
    }

    /**
     * Helper Methods
     */
    public function isOverdue(): bool
    {
        return $this->due_at 
               && $this->due_at->isPast() 
               && !in_array($this->status, ['completed', 'cancelled', 'picked_up']);
    }

    public function markAsCompleted(): void
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }

    public function approveQuote(): void
    {
        $this->update([
            'quote_approved_at' => now(),
            'status' => 'approved',
        ]);
    }
}
