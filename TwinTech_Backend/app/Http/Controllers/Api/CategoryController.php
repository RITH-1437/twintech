<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Category\CategoryRequestDTO;
use App\DTO\Request\Category\UpdateCategoryRequestDTO;
use App\DTO\Response\Category\CategoryResponseDTO;
use App\Http\Requests\Category\CategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class CategoryController extends ApiController
{
    public function __construct(
        protected CategoryService $categoryService,
    ) {}

    #[OA\Get(
        path: '/categories',
        summary: 'List all categories',
        tags: ['Categories'],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 20)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Categories retrieved successfully'),
        ],
    )]
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->integer('per_page', 20);
        $paginator = $this->categoryService->paginate($perPage);

        $data = $paginator->getCollection()
            ->map(fn ($category) => CategoryResponseDTO::fromCategory($category))
            ->values();

        return $this->paginated($paginator, $data, 'Categories retrieved successfully');
    }

    #[OA\Get(
        path: '/categories/tree',
        summary: 'Get category hierarchy',
        tags: ['Categories'],
        responses: [
            new OA\Response(response: 200, description: 'Category tree retrieved successfully'),
        ],
    )]
    public function tree(): JsonResponse
    {
        $tree = $this->categoryService->tree();

        return $this->success($tree, 'Category tree retrieved successfully');
    }

    #[OA\Get(
        path: '/categories/{id}',
        summary: 'Get category details',
        tags: ['Categories'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Category retrieved successfully'),
            new OA\Response(response: 404, description: 'Category not found'),
        ],
    )]
    public function show(int $id): JsonResponse
    {
        $category = $this->categoryService->show($id);

        return $this->success(CategoryResponseDTO::fromCategory($category), 'Category retrieved successfully');
    }

    #[OA\Post(
        path: '/categories',
        summary: 'Create category (Owner only)',
        tags: ['Categories'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/CategoryRequest'),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Category created successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function store(CategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->create(CategoryRequestDTO::fromRequest($request));

        return $this->created(CategoryResponseDTO::fromCategory($category), 'Category created successfully');
    }

    #[OA\Put(
        path: '/categories/{id}',
        summary: 'Update category (Owner only)',
        tags: ['Categories'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateCategoryRequest'),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Category updated successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Category not found'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function update(int $id, UpdateCategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->update($id, UpdateCategoryRequestDTO::fromRequest($request));

        return $this->success(CategoryResponseDTO::fromCategory($category), 'Category updated successfully');
    }

    #[OA\Delete(
        path: '/categories/{id}',
        summary: 'Delete category (Owner only)',
        tags: ['Categories'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Category deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Category not found'),
        ],
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->categoryService->delete($id);

        return $this->noContent('Category deleted successfully');
    }
}
