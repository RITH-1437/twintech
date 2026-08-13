<?php

namespace App\Http\Controllers\Api;

use App\DTO\Response\Order\OrderItemResponseDTO;
use App\Services\OrderItemService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Order Items', description: 'Order item endpoints')]
class OrderItemController extends ApiController
{
    public function __construct(
        private readonly OrderItemService $service,
    ) {}

    #[OA\Get(
        path: '/orders/{orderId}/items',
        summary: 'List order items',
        security: [['bearerAuth' => []]],
        tags: ['Order Items'],
        parameters: [
            new OA\Parameter(name: 'orderId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Order items retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Order not found'),
        ]
    )]
    public function index(int $orderId): JsonResponse
    {
        $items = $this->service->getOrderItems($orderId);

        $data = $items->map(fn ($item) => OrderItemResponseDTO::fromModel($item)->toArray());

        return ApiResponse::success($data, 'Order items retrieved successfully');
    }

    #[OA\Get(
        path: '/order-items/{id}',
        summary: 'Get order item details',
        security: [['bearerAuth' => []]],
        tags: ['Order Items'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Order item retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Order item not found'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $item = $this->service->show($id);

        return ApiResponse::success(
            OrderItemResponseDTO::fromModel($item)->toArray(),
            'Order item retrieved successfully'
        );
    }
}
