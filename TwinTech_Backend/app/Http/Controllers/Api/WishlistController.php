<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Wishlist\WishlistRequestDTO;
use App\DTO\Response\Wishlist\WishlistResponseDTO;
use App\Services\WishlistService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Wishlists', description: 'Wishlist management endpoints')]
class WishlistController extends ApiController
{
    public function __construct(
        private readonly WishlistService $service,
    ) {}

    #[OA\Get(
        path: '/wishlists/me',
        summary: 'Get my wishlist',
        security: [['bearerAuth' => []]],
        tags: ['Wishlists'],
        responses: [
            new OA\Response(response: 200, description: 'Wishlist retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function me(): JsonResponse
    {
        $customerId = auth()->user()->id;

        $wishlist = $this->service->getCustomerWishlist($customerId);

        $data = $wishlist->map(fn ($item) => WishlistResponseDTO::fromModel($item)->toArray());

        return ApiResponse::success($data, 'Wishlist retrieved successfully');
    }

    #[OA\Post(
        path: '/wishlists',
        summary: 'Add product to wishlist',
        security: [['bearerAuth' => []]],
        tags: ['Wishlists'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['product_id'],
                properties: [
                    new OA\Property(property: 'product_id', type: 'integer', example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Product added to wishlist successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
        ]);

        $customerId = auth()->user()->id;
        $dto = WishlistRequestDTO::fromRequest($request);

        $wishlist = $this->service->addToWishlist($customerId, $dto);

        return ApiResponse::created(
            WishlistResponseDTO::fromModel($wishlist)->toArray(),
            'Product added to wishlist successfully'
        );
    }

    #[OA\Delete(
        path: '/wishlists/{id}',
        summary: 'Remove product from wishlist',
        security: [['bearerAuth' => []]],
        tags: ['Wishlists'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Product removed from wishlist successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Product not found in wishlist'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return ApiResponse::noContent('Product removed from wishlist successfully');
    }

    #[OA\Delete(
        path: '/wishlists/products/{productId}',
        summary: 'Remove product from my wishlist by product ID',
        security: [['bearerAuth' => []]],
        tags: ['Wishlists'],
        parameters: [
            new OA\Parameter(name: 'productId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Product removed successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Product not found in wishlist'),
        ]
    )]
    public function removeProduct(int $productId): JsonResponse
    {
        $customerId = auth()->user()->id;

        $this->service->removeFromWishlist($customerId, $productId);

        return ApiResponse::success(null, 'Product removed from wishlist successfully');
    }
}
