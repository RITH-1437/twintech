<?php

namespace App\Repositories\Contracts;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Collection;

interface BlogPostRepositoryContract extends BaseRepositoryContract
{
    public function findPublishedBySlug(string $slug, array $relations = []): ?BlogPost;

    public function findBySlug(string $slug, array $relations = []): ?BlogPost;

    public function filter(array $filters, array $relations = []): Collection;

    public function listDrafts(array $relations = []): Collection;
}