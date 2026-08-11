<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogPost extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'slug',
        'title',
        'excerpt',
        'body_md',
        'category',
        'cover_url',
        'read_minutes',
        'author_id',
        'published_at',
    ];

    protected $casts = [
        'read_minutes' => 'integer',
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'author_id');
    }

    /**
     * Scopes
     */
    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    public function scopeDraft($query)
    {
        return $query->whereNull('published_at');
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeRecent($query, int $limit = 10)
    {
        return $query->published()
                     ->orderBy('published_at', 'desc')
                     ->limit($limit);
    }

    /**
     * Helper Methods
     */
    public function isPublished(): bool
    {
        return !is_null($this->published_at) && $this->published_at->isPast();
    }

    public function isDraft(): bool
    {
        return is_null($this->published_at);
    }

    public function publish(): void
    {
        if (!$this->published_at) {
            $this->update(['published_at' => now()]);
        }
    }

    public function unpublish(): void
    {
        $this->update(['published_at' => null]);
    }

    /**
     * Route Key
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
