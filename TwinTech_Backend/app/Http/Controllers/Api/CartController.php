<?php

namespace App\Http\Controllers\Api;

use App\DTO\Response\Cart\CartItemResponseDTO;
use App\DTO\Response\Cart\CartResponseDTO;
use App\Services\CartItemService;
use App\Services\CartService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Carts', description: 'Shopping cart management endpoints')]
class CartController extends ApiController
{
    public function __construct(
        private readonly CartService $service,
        private readonly CartItemService $itemService,
    ) {}

    #[OA\Get(
        path: '/carts/me',
        summary: 'Get my active cart',
        security: [['bearerAuth' => []]],
        tags: ['Carts'],
        responses: [
            new OA\Response(response: 200, description: 'Cart retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function me(Request $request): JsonResponse
    {
        $customerId = auth()->user()->id;

        $cart = $this->service->getOrCreateActiveCart($customerId);

        $items = $this->itemService->getCartItems($cart->id)
            ->map(fn ($item) => CartItemResponseDTO::fromModel($item)->toArray());

        $totals = $this->service->calculateTotals($cart->id);

        return ApiResponse::success([
            'cart' => CartResponseDTO::fromModel($cart)->toArray(),
            'items' => $items,
            'totals' => $totals,
        ], 'Cart retrieved successfully');
    }

    #[OA\Get(
        path: '/carts/{id}/summary',
        summary: 'Get cart summary',
        security: [['bearerAuth' => []]],
        tags: ['Carts'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Cart summary retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Cart not found'),
        ]
    )]
    public function summary(int $id): JsonResponse
    {
        $cart = $this->service->show($id);
        $totals = $this->service->calculateTotals($id);

        return ApiResponse::success([
            'cart' => CartResponseDTO::fromModel($cart)->toArray(),
            'totals' => $totals,
        ], 'Cart summary retrieved successfully');
    }

    #[OA\Delete(
        path: '/carts/{id}/clear',
        summary: 'Clear cart',
        security: [['bearerAuth' => []]],
        tags: ['Carts'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Cart cleared successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Cart not found'),
        ]
    )]
    public function clear(int $id): JsonResponse
    {
        $this->service->clearCart($id);

        return ApiResponse::success(null, 'Cart cleared successfully');
    }

    #[OA\Delete(
        path: '/carts/{id}',
        summary: 'Delete cart',
        security: [['bearerAuth' => []]],
        tags: ['Carts'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Cart deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Cart not found'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return ApiResponse::noContent('Cart deleted successfully');
    }
}
