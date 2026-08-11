<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'profile_id',
        'employee_code',
        'job_title',
        'team',
        'store_id',
        'rating',
        'jobs_completed',
        'status',
    ];

    protected $casts = [
        'rating' => 'decimal:1',
        'jobs_completed' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function repairJobs(): HasMany
    {
        return $this->hasMany(RepairJob::class, 'assigned_tech_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'handled_by');
    }

    public function reconciledBatches(): HasMany
    {
        return $this->hasMany(PaywayBatch::class, 'reconciled_by');
    }
}
