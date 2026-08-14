<?php

namespace App\Repositories\Eloquent;

use App\Models\BlogPost;
use App\Repositories\Contracts\BlogPostRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class BlogPostRepository extends BaseRepository implements BlogPostRepositoryContract
{
    protected function modelClass(): string
    {
        return BlogPost::class;
    }

    public function findPublishedBySlug(string $slug, array $relations = []): ?BlogPost
    {
        return $this->model
            ->published()
            ->where('slug', $slug)
            ->with($relations)
            ->first();
    }

    public function findBySlug(string $slug, array $relations = []): ?BlogPost
    {
        return $this->model
            ->where('slug', $slug)
            ->with($relations)
            ->first();
    }

    public function filter(array $filters, array $relations = []): Collection
    {
        $query = $this->model->published();

        if (! empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (! empty($filters['author_id'])) {
            $query->where('author_id', $filters['author_id']);
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'ilike', '%' . $search . '%')
                    ->orWhere('body_md', 'ilike', '%' . $search . '%');
            });
        }

        return $query
            ->with($relations)
            ->orderBy('published_at', 'desc')
            ->get();
    }

    public function listDrafts(array $relations = []): Collection
    {
        return $this->model
            ->draft()
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}