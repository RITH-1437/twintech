<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WarrantyClaim extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'claim_code',
        'warranty_id',
        'customer_id',
        'opened_at',
        'status',
        'resolution',
        'repair_job_id',
        'handled_by',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function warranty(): BelongsTo
    {
        return $this->belongsTo(Warranty::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function repairJob(): BelongsTo
    {
        return $this->belongsTo(RepairJob::class);
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'handled_by');
    }

    public function repairJobs(): HasMany
    {
        return $this->hasMany(RepairJob::class, 'warranty_claim_id');
    }

    /**
     * Scopes
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', 'processing');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    /**
     * Helper Methods
     */
    public function approve(): void
    {
        $this->update(['status' => 'approved']);
    }

    public function reject(string $resolution): void
    {
        $this->update([
            'status' => 'rejected',
            'resolution' => $resolution,
        ]);
    }

    public function close(string $resolution): void
    {
        $this->update([
            'status' => 'closed',
            'resolution' => $resolution,
        ]);
    }
}
