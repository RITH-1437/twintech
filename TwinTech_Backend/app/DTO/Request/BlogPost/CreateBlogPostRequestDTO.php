<?php

namespace App\DTO\Request\BlogPost;

use Illuminate\Http\Request;

class CreateBlogPostRequestDTO
{
    public function __construct(
        public readonly string $title,
        public readonly ?string $excerpt,
        public readonly ?string $bodyMd,
        public readonly ?string $category,
        public readonly ?string $coverUrl,
        public readonly ?int $readMinutes,
        public readonly int $authorId,
    ) {}

    public static function fromRequest(Request $request, int $authorId): self
    {
        return new self(
            title: (string) $request->input('title'),
            excerpt: $request->input('excerpt'),
            bodyMd: $request->input('body_md'),
            category: $request->input('category'),
            coverUrl: $request->input('cover_url'),
            readMinutes: $request->filled('read_minutes') ? (int) $request->input('read_minutes') : null,
            authorId: $authorId,
        );
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'excerpt' => $this->excerpt,
            'body_md' => $this->bodyMd,
            'category' => $this->category,
            'cover_url' => $this->coverUrl,
            'author_id' => $this->authorId,
        ];
    }
}