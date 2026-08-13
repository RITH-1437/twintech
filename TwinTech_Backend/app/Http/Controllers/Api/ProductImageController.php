<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\ProductImage\ProductImageRequestDTO;
use App\DTO\Request\ProductImage\UpdateProductImageRequestDTO;
use App\DTO\Response\ProductImage\ProductImageResponseDTO;
use App\Services\ProductImageService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Product Images', description: 'Product image management endpoints')]
class ProductImageController extends ApiController
{
    public function __construct(
        private readonly ProductImageService $service,
    ) {}

    #[OA\Get(
        path: '/products/{productId}/images',
        summary: 'List product images',
        tags: ['Product Images'],
        parameters: [
            new OA\Parameter(name: 'productId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Product images retrieved successfully'),
            new OA\Response(response: 404, description: 'Product not found'),
        ]
    )]
    public function index(int $productId): JsonResponse
    {
        $images = $this->service->forProduct($productId);

        $data = $images->map(fn ($image) => ProductImageResponseDTO::fromModel($image)->toArray());

        return ApiResponse::success($data, 'Product images retrieved successfully');
    }

    #[OA\Post(
        path: '/products/{productId}/images',
        summary: 'Upload product image',
        security: [['bearerAuth' => []]],
        tags: ['Product Images'],
        parameters: [
            new OA\Parameter(name: 'productId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['image'],
                    properties: [
                        new OA\Property(property: 'image', type: 'string', format: 'binary', description: 'Image file (jpeg, png, jpg, gif, webp)'),
                        new OA\Property(property: 'alt', type: 'string', example: 'Product image'),
                        new OA\Property(property: 'is_primary', type: 'boolean', example: false),
                    ]
                ),
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Product image uploaded successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Product not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request, int $productId): JsonResponse
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'alt' => 'nullable|string|max:255',
            'is_primary' => 'nullable|in:0,1,true,false',
        ]);

        $dto = ProductImageRequestDTO::fromRequest($request);
        $image = $this->service->create($productId, $dto);

        return ApiResponse::created(
            ProductImageResponseDTO::fromModel($image)->toArray(),
            'Product image uploaded successfully'
        );
    }

    #[OA\Put(
        path: '/product-images/{id}',
        summary: 'Update product image',
        security: [['bearerAuth' => []]],
        tags: ['Product Images'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'alt', type: 'string', example: 'Updated image description'),
                    new OA\Property(property: 'position', type: 'integer', example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Product image updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Product image not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'alt' => 'nullable|string|max:255',
            'position' => 'nullable|integer|min:1',
        ]);

        $dto = UpdateProductImageRequestDTO::fromRequest($request);
        $image = $this->service->update($id, $dto);

        return ApiResponse::success(
            ProductImageResponseDTO::fromModel($image)->toArray(),
            'Product image updated successfully'
        );
    }

    #[OA\Delete(
        path: '/product-images/{id}',
        summary: 'Delete product image',
        security: [['bearerAuth' => []]],
        tags: ['Product Images'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Product image deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Product image not found'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return ApiResponse::success(null, 'Product image deleted successfully');
    }

    #[OA\Put(
        path: '/product-images/{id}/primary',
        summary: 'Set image as primary',
        security: [['bearerAuth' => []]],
        tags: ['Product Images'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Primary image set successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Product image not found'),
        ]
    )]
    public function setPrimary(int $id): JsonResponse
    {
        $image = $this->service->setPrimary($id);

        return ApiResponse::success(
            ProductImageResponseDTO::fromModel($image)->toArray(),
            'Primary image set successfully'
        );
    }
}
