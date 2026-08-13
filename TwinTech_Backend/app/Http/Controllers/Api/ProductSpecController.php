<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\ProductSpec\BatchProductSpecRequestDTO;
use App\DTO\Request\ProductSpec\ProductSpecRequestDTO;
use App\DTO\Request\ProductSpec\UpdateProductSpecRequestDTO;
use App\DTO\Response\ProductSpec\ProductSpecResponseDTO;
use App\Http\Requests\ProductSpec\BatchProductSpecRequest;
use App\Http\Requests\ProductSpec\ProductSpecRequest;
use App\Http\Requests\ProductSpec\UpdateProductSpecRequest;
use App\Services\ProductSpecService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class ProductSpecController extends ApiController
{
    public function __construct(
        protected ProductSpecService $productSpecService,
    ) {}

    #[OA\Get(
        path: '/products/{productId}/specs',
        summary: 'List product specs',
        tags: ['Product Specs'],
        parameters: [
            new OA\Parameter(name: 'productId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Product specs retrieved successfully'),
            new OA\Response(response: 404, description: 'Product not found'),
        ],
    )]
    public function index(int $productId): JsonResponse
    {
        $spec = $this->productSpecService->forProduct($productId);

        $data = $spec !== null ? ProductSpecResponseDTO::fromSpec($spec) : null;

        return $this->success($data, 'Product specs retrieved successfully');
    }

    #[OA\Post(
        path: '/products/{productId}/specs',
        summary: 'Add product specs (Manager or higher)',
        tags: ['Product Specs'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'productId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/ProductSpecRequest'),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Product specs created successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Product not found'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function store(int $productId, ProductSpecRequest $request): JsonResponse
    {
        $spec = $this->productSpecService->create($productId, ProductSpecRequestDTO::fromRequest($request));

        return $this->created(ProductSpecResponseDTO::fromSpec($spec), 'Product specs created successfully');
    }

    #[OA\Put(
        path: '/product-specs/{id}',
        summary: 'Update product specs (Manager or higher)',
        tags: ['Product Specs'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateProductSpecRequest'),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Product specs updated successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Product spec not found'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function update(int $id, UpdateProductSpecRequest $request): JsonResponse
    {
        $spec = $this->productSpecService->update($id, UpdateProductSpecRequestDTO::fromRequest($request));

        return $this->success(ProductSpecResponseDTO::fromSpec($spec), 'Product specs updated successfully');
    }

    #[OA\Delete(
        path: '/product-specs/{id}',
        summary: 'Delete product specs (Manager or higher)',
        tags: ['Product Specs'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Product specs deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Product spec not found'),
        ],
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->productSpecService->delete($id);

        return $this->noContent('Product specs deleted successfully');
    }

    #[OA\Post(
        path: '/products/{productId}/specs/batch',
        summary: 'Batch add product specs (Manager or higher)',
        tags: ['Product Specs'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'productId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['specs'],
                properties: [
                    new OA\Property(
                        property: 'specs',
                        type: 'array',
                        items: new OA\Items(
                            properties: [
                                new OA\Property(property: 'key', type: 'string', example: 'battery'),
                                new OA\Property(property: 'value', type: 'string', example: '5000mAh'),
                            ],
                        ),
                    ),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Product specs updated successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Product not found'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function batch(int $productId, BatchProductSpecRequest $request): JsonResponse
    {
        $spec = $this->productSpecService->batch($productId, BatchProductSpecRequestDTO::fromRequest($request));

        return $this->created(ProductSpecResponseDTO::fromSpec($spec), 'Product specs updated successfully');
    }
}
