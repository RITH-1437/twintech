<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Order\CheckoutRequestDTO;
use App\DTO\Response\Order\OrderItemResponseDTO;
use App\DTO\Response\Order\OrderResponseDTO;
use App\Services\OrderItemService;
use App\Services\OrderService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Orders', description: 'Order management endpoints')]
class OrderController extends ApiController
{
    public function __construct(
        private readonly OrderService $service,
        private readonly OrderItemService $itemService,
    ) {}

    #[OA\Get(
        path: '/orders',
        summary: 'List all orders',
        security: [['bearerAuth' => []]],
        tags: ['Orders'],
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['pending', 'paid', 'fulfilled', 'refunded', 'cancelled'])),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Orders retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->integer('per_page', 20);

        if ($request->has('status')) {
            $paginator = $this->service->paginateByStatus($request->query('status'), $perPage);
        } else {
            $paginator = $this->service->paginate($perPage);
        }

        $data = $paginator->getCollection()
            ->map(fn ($order) => OrderResponseDTO::fromModel($order)->toArray())
            ->values();

        return $this->paginated($paginator, $data, 'Orders retrieved successfully');
    }

    #[OA\Get(
        path: '/orders/me',
        summary: 'Get my orders',
        security: [['bearerAuth' => []]],
        tags: ['Orders'],
        responses: [
            new OA\Response(response: 200, description: 'Orders retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function myOrders(): JsonResponse
    {
        $customerId = auth()->user()->id;

        $orders = $this->service->getCustomerOrders($customerId);

        $data = $orders->map(fn ($order) => OrderResponseDTO::fromModel($order)->toArray());

        return ApiResponse::success($data, 'Orders retrieved successfully');
    }

    #[OA\Get(
        path: '/orders/{id}',
        summary: 'Get order details',
        security: [['bearerAuth' => []]],
        tags: ['Orders'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Order retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Order not found'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $order = $this->service->show($id);

        $items = $this->itemService->getOrderItems($id)
            ->map(fn ($item) => OrderItemResponseDTO::fromModel($item)->toArray());

        return ApiResponse::success([
            'order' => OrderResponseDTO::fromModel($order)->toArray(),
            'items' => $items,
        ], 'Order retrieved successfully');
    }

    #[OA\Get(
        path: '/orders/number/{orderNumber}',
        summary: 'Get order by order number',
        security: [['bearerAuth' => []]],
        tags: ['Orders'],
        parameters: [
            new OA\Parameter(name: 'orderNumber', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Order retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Order not found'),
        ]
    )]
    public function showByNumber(string $orderNumber): JsonResponse
    {
        $order = $this->service->findByOrderNumber($orderNumber);

        $items = $this->itemService->getOrderItems($order->id)
            ->map(fn ($item) => OrderItemResponseDTO::fromModel($item)->toArray());

        return ApiResponse::success([
            'order' => OrderResponseDTO::fromModel($order)->toArray(),
            'items' => $items,
        ], 'Order retrieved successfully');
    }

    #[OA\Post(
        path: '/orders/checkout',
        summary: 'Checkout and create order',
        security: [['bearerAuth' => []]],
        tags: ['Orders'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['customer_id'],
                properties: [
                    new OA\Property(property: 'customer_id', type: 'integer', example: 1),
                    new OA\Property(property: 'store_id', type: 'integer', example: 1),
                    new OA\Property(property: 'coupon_code', type: 'string', example: 'SAVE10'),
                    new OA\Property(property: 'shipping_address', type: 'string', example: '123 Main St, City'),
                    new OA\Property(property: 'billing_address', type: 'string', example: '123 Main St, City'),
                    new OA\Property(property: 'notes', type: 'string', example: 'Please deliver in the morning'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Order created successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function checkout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|integer|exists:customers,id',
            'store_id' => 'nullable|integer|exists:stores,id',
            'coupon_code' => 'nullable|string',
            'shipping_address' => 'nullable|string',
            'billing_address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $dto = CheckoutRequestDTO::fromRequest($request);
        $order = $this->service->checkout($dto);

        $items = $this->itemService->getOrderItems($order->id)
            ->map(fn ($item) => OrderItemResponseDTO::fromModel($item)->toArray());

        return ApiResponse::created([
            'order' => OrderResponseDTO::fromModel($order)->toArray(),
            'items' => $items,
        ], 'Order created successfully');
    }

    #[OA\Put(
        path: '/orders/{id}/cancel',
        summary: 'Cancel order',
        security: [['bearerAuth' => []]],
        tags: ['Orders'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Order cancelled successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Order not found'),
        ]
    )]
    public function cancel(int $id): JsonResponse
    {
        $order = $this->service->cancel($id);

        return ApiResponse::success(
            OrderResponseDTO::fromModel($order)->toArray(),
            'Order cancelled successfully'
        );
    }

    #[OA\Put(
        path: '/orders/{id}/fulfill',
        summary: 'Mark order as fulfilled',
        security: [['bearerAuth' => []]],
        tags: ['Orders'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Order fulfilled successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Order not found'),
        ]
    )]
    public function fulfill(int $id): JsonResponse
    {
        $order = $this->service->fulfill($id);

        return ApiResponse::success(
            OrderResponseDTO::fromModel($order)->toArray(),
            'Order fulfilled successfully'
        );
    }

    #[OA\Put(
        path: '/orders/{id}/refund',
        summary: 'Refund order',
        security: [['bearerAuth' => []]],
        tags: ['Orders'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Order refunded successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Order not found'),
        ]
    )]
    public function refund(int $id): JsonResponse
    {
        $order = $this->service->refund($id);

        return ApiResponse::success(
            OrderResponseDTO::fromModel($order)->toArray(),
            'Order refunded successfully'
        );
    }
}
