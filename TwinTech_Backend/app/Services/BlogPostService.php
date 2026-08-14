<?php

namespace App\Services;

use App\DTO\Request\BlogPost\CreateBlogPostRequestDTO;
use App\DTO\Request\BlogPost\UpdateBlogPostRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\BlogPost;
use App\Repositories\Contracts\BlogPostRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class BlogPostService extends BaseService
{
    protected BlogPostRepositoryContract $repository;

    public function __construct(BlogPostRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function all(array $filters = []): Collection
    {
        return $this->repository->filter($filters, ['author']);
    }

    public function showBySlug(string $slug): BlogPost
    {
        $post = $this->repository->findPublishedBySlug($slug, ['author']);

        if ($post === null) {
            throw new NotFoundException('Blog post not found');
        }

        return $post;
    }

    public function drafts(): Collection
    {
        return $this->repository->listDrafts(['author']);
    }

    public function show(int $id): BlogPost
    {
        $post = $this->repository->find($id, ['*'], ['author']);

        if ($post === null) {
            throw new NotFoundException('Blog post not found');
        }

        return $post;
    }

    public function create(CreateBlogPostRequestDTO $dto): BlogPost
    {
        $attributes = $dto->toArray();
        $attributes['slug'] = $this->generateUniqueSlug($dto->title);
        $attributes['read_minutes'] = $dto->readMinutes ?? $this->estimateReadMinutes($dto->bodyMd);

        return $this->repository->create($attributes);
    }

    public function update(int $id, UpdateBlogPostRequestDTO $dto): BlogPost
    {
        $this->show($id);

        $this->repository->update($id, $dto->toArray());

        return $this->show($id);
    }

    public function destroy(int $id): void
    {
        $this->show($id);

        $this->repository->delete($id);
    }

    public function publish(int $id): BlogPost
    {
        $post = $this->show($id);

        if ($post->published_at === null) {
            $this->repository->update($id, ['published_at' => now()]);
        }

        return $this->show($id);
    }

    public function unpublish(int $id): BlogPost
    {
        $this->show($id);

        $this->repository->update($id, ['published_at' => null]);

        return $this->show($id);
    }

    protected function generateUniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while ($this->repository->findBySlug($slug) !== null) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    protected function estimateReadMinutes(?string $body): int
    {
        $words = $body !== null ? str_word_count($body) : 0;

        return max(1, (int) ceil($words / 200));
    }
}