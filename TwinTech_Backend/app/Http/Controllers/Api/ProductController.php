<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Product\ProductQueryDTO;
use App\DTO\Request\Product\ProductRequestDTO;
use App\DTO\Request\Product\UpdateProductRequestDTO;
use App\DTO\Response\Product\ProductResponseDTO;
use App\Http\Requests\Product\ProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ProductController extends ApiController
{
    public function __construct(
        protected ProductService $productService,
    ) {}

    #[OA\Get(
        path: '/products',
        summary: 'List products (filter, search, paginate)',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'category_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'min_price', in: 'query', required: false, schema: new OA\Schema(type: 'number')),
            new OA\Parameter(name: 'max_price', in: 'query', required: false, schema: new OA\Schema(type: 'number')),
            new OA\Parameter(name: 'search', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'sort', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['price', 'name', 'created_at'])),
            new OA\Parameter(name: 'order', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['asc', 'desc'])),
            new OA\Parameter(name: 'is_featured', in: 'query', required: false, schema: new OA\Schema(type: 'boolean')),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 20)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Products retrieved successfully'),
        ],
    )]
    public function index(Request $request): JsonResponse
    {
        $paginator = $this->productService->paginate(ProductQueryDTO::fromRequest($request));

        $data = $paginator->getCollection()
            ->map(fn ($product) => ProductResponseDTO::fromProduct($product))
            ->values();

        return $this->paginated($paginator, $data, 'Products retrieved successfully');
    }

    #[OA\Get(
        path: '/products/{id}',
        summary: 'Get product details',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Product retrieved successfully'),
            new OA\Response(response: 404, description: 'Product not found'),
        ],
    )]
    public function show(int $id): JsonResponse
    {
        $product = $this->productService->show($id);

        return $this->success(ProductResponseDTO::fromProduct($product), 'Product retrieved successfully');
    }

    #[OA\Get(
        path: '/products/slug/{slug}',
        summary: 'Get product by slug',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Product retrieved successfully'),
            new OA\Response(response: 404, description: 'Product not found'),
        ],
    )]
    public function showBySlug(string $slug): JsonResponse
    {
        $product = $this->productService->findBySlug($slug);

        return $this->success(ProductResponseDTO::fromProduct($product), 'Product retrieved successfully');
    }

    #[OA\Post(
        path: '/products',
        summary: 'Create product (Manager or higher)',
        tags: ['Products'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'slug', 'brand', 'price'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Dell Laptop XPS 15'),
                    new OA\Property(property: 'slug', type: 'string', example: 'dell-laptop-xps-15'),
                    new OA\Property(property: 'sku', type: 'string', example: 'DELL-XPS15-2026'),
                    new OA\Property(property: 'brand', type: 'string', example: 'Dell'),
                    new OA\Property(property: 'category_id', type: 'integer', example: 1),
                    new OA\Property(property: 'price', type: 'number', format: 'float', example: 1999.99),
                    new OA\Property(property: 'compare_at_price', type: 'number', format: 'float', example: 1799.99),
                    new OA\Property(property: 'badge', type: 'string', example: 'New'),
                    new OA\Property(property: 'blurb', type: 'string', example: 'High-performance laptop'),
                    new OA\Property(property: 'description', type: 'string', example: 'High-performance laptop'),
                    new OA\Property(property: 'is_active', type: 'boolean', example: true),
                    new OA\Property(property: 'is_featured', type: 'boolean', example: true),
                ]
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Product created successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function store(ProductRequest $request): JsonResponse
    {
        $product = $this->productService->create(ProductRequestDTO::fromRequest($request));

        return $this->created(ProductResponseDTO::fromProduct($product), 'Product created successfully');
    }

    #[OA\Put(
        path: '/products/{id}',
        summary: 'Update product (Manager or higher)',
        tags: ['Products'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Dell Laptop XPS 15'),
                    new OA\Property(property: 'slug', type: 'string', example: 'dell-laptop-xps-15'),
                    new OA\Property(property: 'sku', type: 'string', example: 'DELL-XPS15-2026'),
                    new OA\Property(property: 'brand', type: 'string', example: 'Dell'),
                    new OA\Property(property: 'category_id', type: 'integer', example: 1),
                    new OA\Property(property: 'price', type: 'number', format: 'float', example: 1999.99),
                    new OA\Property(property: 'compare_at_price', type: 'number', format: 'float', example: 1799.99),
                    new OA\Property(property: 'badge', type: 'string', example: 'New'),
                    new OA\Property(property: 'blurb', type: 'string', example: 'High-performance laptop'),
                    new OA\Property(property: 'description', type: 'string', example: 'High-performance laptop'),
                    new OA\Property(property: 'is_active', type: 'boolean', example: true),
                    new OA\Property(property: 'is_featured', type: 'boolean', example: true),
                ]
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Product updated successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Product not found'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function update(int $id, UpdateProductRequest $request): JsonResponse
    {
        $product = $this->productService->update($id, UpdateProductRequestDTO::fromRequest($request));

        return $this->success(ProductResponseDTO::fromProduct($product), 'Product updated successfully');
    }

    #[OA\Delete(
        path: '/products/{id}',
        summary: 'Delete product (Owner only)',
        tags: ['Products'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Product deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Product not found'),
        ],
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->productService->delete($id);

        return $this->noContent('Product deleted successfully');
    }

    #[OA\Get(
        path: '/products/featured',
        summary: 'Get featured products',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'limit', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 20)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Featured products retrieved successfully'),
        ],
    )]
    public function featured(Request $request): JsonResponse
    {
        $limit = (int) $request->integer('limit', 20);
        $products = $this->productService->featured($limit);

        $data = $products->map(fn ($product) => ProductResponseDTO::fromProduct($product))->values();

        return $this->success($data, 'Featured products retrieved successfully');
    }

    #[OA\Get(
        path: '/products/search',
        summary: 'Search products',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'q', in: 'query', required: true, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 20)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Search results retrieved successfully'),
        ],
    )]
    public function search(Request $request): JsonResponse
    {
        $term = $request->string('q')->toString();
        $perPage = (int) $request->integer('per_page', 20);

        $paginator = $this->productService->search($term, $perPage);

        $data = $paginator->getCollection()
            ->map(fn ($product) => ProductResponseDTO::fromProduct($product))
            ->values();

        return $this->paginated($paginator, $data, 'Search results retrieved successfully');
    }

    #[OA\Get(
        path: '/products/{id}/availability',
        summary: 'Check product stock availability',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Availability retrieved successfully'),
            new OA\Response(response: 404, description: 'Product not found'),
        ],
    )]
    public function availability(int $id): JsonResponse
    {
        return $this->success($this->productService->availability($id), 'Availability retrieved successfully');
    }

    #[OA\Put(
        path: '/products/{id}/publish',
        summary: 'Publish product (Manager or higher)',
        tags: ['Products'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Product published successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Product not found'),
        ],
    )]
    public function publish(int $id): JsonResponse
    {
        $product = $this->productService->publish($id);

        return $this->success(ProductResponseDTO::fromProduct($product), 'Product published successfully');
    }

    #[OA\Put(
        path: '/products/{id}/unpublish',
        summary: 'Unpublish product (Manager or higher)',
        tags: ['Products'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Product unpublished successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Product not found'),
        ],
    )]
    public function unpublish(int $id): JsonResponse
    {
        $product = $this->productService->unpublish($id);

        return $this->success(ProductResponseDTO::fromProduct($product), 'Product unpublished successfully');
    }
}
