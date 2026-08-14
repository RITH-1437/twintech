<?php

namespace App\DTO\Response\BlogPost;

use App\Models\BlogPost;

class BlogPostResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $slug,
        public readonly string $title,
        public readonly ?string $excerpt,
        public readonly ?string $bodyMd,
        public readonly ?string $category,
        public readonly ?string $coverUrl,
        public readonly int $readMinutes,
        public readonly ?int $authorId,
        public readonly ?string $authorName,
        public readonly ?string $publishedAt,
        public readonly bool $isPublished,
        public readonly string $createdAt,
        public readonly string $updatedAt,
    ) {}

    public static function fromModel(BlogPost $post): self
    {
        return new self(
            id: $post->id,
            slug: $post->slug,
            title: $post->title,
            excerpt: $post->excerpt,
            bodyMd: $post->body_md,
            category: $post->category,
            coverUrl: $post->cover_url,
            readMinutes: $post->read_minutes,
            authorId: $post->author_id,
            authorName: $post->author?->full_name ?? null,
            publishedAt: $post->published_at?->toIso8601String(),
            isPublished: $post->isPublished(),
            createdAt: $post->created_at?->toIso8601String() ?? '',
            updatedAt: $post->updated_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'excerpt' => $this->excerpt,
            'body_md' => $this->bodyMd,
            'category' => $this->category,
            'cover_url' => $this->coverUrl,
            'read_minutes' => $this->readMinutes,
            'author_id' => $this->authorId,
            'author_name' => $this->authorName,
            'published_at' => $this->publishedAt,
            'is_published' => $this->isPublished,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}