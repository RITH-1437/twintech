<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\BlogPost\CreateBlogPostRequestDTO;
use App\DTO\Request\BlogPost\UpdateBlogPostRequestDTO;
use App\DTO\Response\BlogPost\BlogPostResponseDTO;
use App\Services\BlogPostService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Blog Posts', description: 'Blog post management endpoints')]
class BlogPostController extends ApiController
{
    public function __construct(
        private readonly BlogPostService $service,
    ) {}

    #[OA\Get(
        path: '/blog-posts',
        summary: 'List published blog posts',
        tags: ['Blog Posts'],
        parameters: [
            new OA\Parameter(name: 'category', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'author_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'search', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Blog posts retrieved successfully'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['category', 'author_id', 'search']);

        $posts = $this->service->all($filters);

        $data = $posts->map(fn ($p) => BlogPostResponseDTO::fromModel($p)->toArray());

        return ApiResponse::success($data, 'Blog posts retrieved successfully');
    }

    #[OA\Get(
        path: '/blog-posts/drafts',
        summary: 'List draft blog posts',
        security: [['bearerAuth' => []]],
        tags: ['Blog Posts'],
        responses: [
            new OA\Response(response: 200, description: 'Draft blog posts retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function drafts(): JsonResponse
    {
        $posts = $this->service->drafts();

        $data = $posts->map(fn ($p) => BlogPostResponseDTO::fromModel($p)->toArray());

        return ApiResponse::success($data, 'Draft blog posts retrieved successfully');
    }

    #[OA\Get(
        path: '/blog-posts/{slug}',
        summary: 'Get blog post by slug',
        tags: ['Blog Posts'],
        parameters: [
            new OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Blog post retrieved successfully'),
            new OA\Response(response: 404, description: 'Blog post not found'),
        ]
    )]
    public function showBySlug(string $slug): JsonResponse
    {
        $post = $this->service->showBySlug($slug);

        return ApiResponse::success(
            BlogPostResponseDTO::fromModel($post)->toArray(),
            'Blog post retrieved successfully'
        );
    }

    #[OA\Post(
        path: '/blog-posts',
        summary: 'Create blog post',
        security: [['bearerAuth' => []]],
        tags: ['Blog Posts'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['title'],
                properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'Top 10 Laptops for 2026'),
                    new OA\Property(property: 'excerpt', type: 'string'),
                    new OA\Property(property: 'body_md', type: 'string', description: 'Markdown content'),
                    new OA\Property(property: 'category', type: 'string', example: 'Guides'),
                    new OA\Property(property: 'cover_url', type: 'string'),
                    new OA\Property(property: 'read_minutes', type: 'integer'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Blog post created successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'excerpt' => 'nullable|string',
            'body_md' => 'nullable|string',
            'category' => 'nullable|string',
            'cover_url' => 'nullable|string',
            'read_minutes' => 'nullable|integer|min:1',
        ]);

        $dto = CreateBlogPostRequestDTO::fromRequest($request, (int) auth()->user()->id);
        $post = $this->service->create($dto);

        return ApiResponse::created(
            BlogPostResponseDTO::fromModel($post)->toArray(),
            'Blog post created successfully'
        );
    }

    #[OA\Put(
        path: '/blog-posts/{id}',
        summary: 'Update blog post',
        security: [['bearerAuth' => []]],
        tags: ['Blog Posts'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'title', type: 'string'),
                    new OA\Property(property: 'excerpt', type: 'string'),
                    new OA\Property(property: 'body_md', type: 'string'),
                    new OA\Property(property: 'category', type: 'string'),
                    new OA\Property(property: 'cover_url', type: 'string'),
                    new OA\Property(property: 'read_minutes', type: 'integer'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Blog post updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Blog post not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'nullable|string',
            'excerpt' => 'nullable|string',
            'body_md' => 'nullable|string',
            'category' => 'nullable|string',
            'cover_url' => 'nullable|string',
            'read_minutes' => 'nullable|integer|min:1',
        ]);

        $dto = UpdateBlogPostRequestDTO::fromRequest($request);
        $post = $this->service->update($id, $dto);

        return ApiResponse::success(
            BlogPostResponseDTO::fromModel($post)->toArray(),
            'Blog post updated successfully'
        );
    }

    #[OA\Delete(
        path: '/blog-posts/{id}',
        summary: 'Delete blog post',
        security: [['bearerAuth' => []]],
        tags: ['Blog Posts'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Blog post deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Blog post not found'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->service->destroy($id);

        return ApiResponse::success(null, 'Blog post deleted successfully');
    }

    #[OA\Put(
        path: '/blog-posts/{id}/publish',
        summary: 'Publish blog post',
        security: [['bearerAuth' => []]],
        tags: ['Blog Posts'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Blog post published successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Blog post not found'),
        ]
    )]
    public function publish(int $id): JsonResponse
    {
        $post = $this->service->publish($id);

        return ApiResponse::success(
            BlogPostResponseDTO::fromModel($post)->toArray(),
            'Blog post published successfully'
        );
    }

    #[OA\Put(
        path: '/blog-posts/{id}/unpublish',
        summary: 'Unpublish blog post',
        security: [['bearerAuth' => []]],
        tags: ['Blog Posts'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Blog post unpublished successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Blog post not found'),
        ]
    )]
    public function unpublish(int $id): JsonResponse
    {
        $post = $this->service->unpublish($id);

        return ApiResponse::success(
            BlogPostResponseDTO::fromModel($post)->toArray(),
            'Blog post unpublished successfully'
        );
    }
}