<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Cart\CartItemRequestDTO;
use App\DTO\Response\Cart\CartItemResponseDTO;
use App\Services\CartItemService;
use App\Services\CartService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Cart Items', description: 'Cart item management endpoints')]
class CartItemController extends ApiController
{
    public function __construct(
        private readonly CartItemService $service,
        private readonly CartService $cartService,
    ) {}

    #[OA\Get(
        path: '/carts/{cartId}/items',
        summary: 'List cart items',
        security: [['bearerAuth' => []]],
        tags: ['Cart Items'],
        parameters: [
            new OA\Parameter(name: 'cartId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Cart items retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(int $cartId): JsonResponse
    {
        $items = $this->service->getCartItems($cartId);

        $data = $items->map(fn ($item) => CartItemResponseDTO::fromModel($item)->toArray());

        return ApiResponse::success($data, 'Cart items retrieved successfully');
    }

    #[OA\Post(
        path: '/carts/{cartId}/items',
        summary: 'Add item to cart',
        security: [['bearerAuth' => []]],
        tags: ['Cart Items'],
        parameters: [
            new OA\Parameter(name: 'cartId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['product_id', 'quantity'],
                properties: [
                    new OA\Property(property: 'product_id', type: 'integer', example: 1),
                    new OA\Property(property: 'quantity', type: 'integer', example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Item added to cart successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request, int $cartId): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $dto = CartItemRequestDTO::fromRequest($request);
        $item = $this->service->addToCart($cartId, $dto);

        return ApiResponse::created(
            CartItemResponseDTO::fromModel($item)->toArray(),
            'Item added to cart successfully'
        );
    }

    #[OA\Put(
        path: '/cart-items/{id}/quantity',
        summary: 'Update item quantity',
        security: [['bearerAuth' => []]],
        tags: ['Cart Items'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['quantity'],
                properties: [
                    new OA\Property(property: 'quantity', type: 'integer', example: 2),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Quantity updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Item not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function updateQuantity(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $item = $this->service->updateQuantity($id, $request->input('quantity'));

        return ApiResponse::success(
            CartItemResponseDTO::fromModel($item)->toArray(),
            'Quantity updated successfully'
        );
    }

    #[OA\Delete(
        path: '/cart-items/{id}',
        summary: 'Remove item from cart',
        security: [['bearerAuth' => []]],
        tags: ['Cart Items'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Item removed successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Item not found'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return ApiResponse::noContent('Item removed successfully');
    }

    #[OA\Delete(
        path: '/carts/{cartId}/items/clear',
        summary: 'Clear all items from cart',
        security: [['bearerAuth' => []]],
        tags: ['Cart Items'],
        parameters: [
            new OA\Parameter(name: 'cartId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Cart cleared successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function clearAll(int $cartId): JsonResponse
    {
        $count = $this->service->clearCart($cartId);

        return ApiResponse::success(
            ['items_removed' => $count],
            'Cart cleared successfully'
        );
    }
}
