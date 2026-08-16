<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\InventoryItem\AdjustStockRequestDTO;
use App\DTO\Request\InventoryItem\InventoryItemRequestDTO;
use App\DTO\Request\InventoryItem\UpdateInventoryItemRequestDTO;
use App\DTO\Response\InventoryItem\InventoryItemResponseDTO;
use App\Services\InventoryItemService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Inventory', description: 'Inventory management endpoints')]
class InventoryItemController extends ApiController
{
    public function __construct(
        private readonly InventoryItemService $service,
    ) {}

    #[OA\Get(
        path: '/inventory',
        summary: 'List all inventory items',
        security: [['bearerAuth' => []]],
        tags: ['Inventory'],
        responses: [
            new OA\Response(response: 200, description: 'Inventory items retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->integer('per_page', 20);
        $paginator = $this->service->paginate($perPage);

        $data = $paginator->getCollection()
            ->map(fn ($item) => InventoryItemResponseDTO::fromModel($item)->toArray())
            ->values();

        return $this->paginated($paginator, $data, 'Inventory items retrieved successfully');
    }

    #[OA\Get(
        path: '/inventory/{id}',
        summary: 'Get inventory item details',
        security: [['bearerAuth' => []]],
        tags: ['Inventory'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Inventory item retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Inventory item not found'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $item = $this->service->show($id);

        return ApiResponse::success(
            InventoryItemResponseDTO::fromModel($item)->toArray(),
            'Inventory item retrieved successfully'
        );
    }

    #[OA\Post(
        path: '/inventory',
        summary: 'Create inventory item',
        security: [['bearerAuth' => []]],
        tags: ['Inventory'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['product_id', 'warehouse_id', 'on_hand'],
                properties: [
                    new OA\Property(property: 'product_id', type: 'integer', example: 1),
                    new OA\Property(property: 'warehouse_id', type: 'integer', example: 1),
                    new OA\Property(property: 'on_hand', type: 'integer', example: 100),
                    new OA\Property(property: 'reserved', type: 'integer', example: 0),
                    new OA\Property(property: 'reorder_point', type: 'integer', example: 10),
                    new OA\Property(property: 'unit_cost', type: 'number', format: 'float', example: 99.99),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Inventory item created successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'warehouse_id' => 'required|integer|exists:warehouses,id',
            'on_hand' => 'required|integer|min:0',
            'reserved' => 'nullable|integer|min:0',
            'reorder_point' => 'nullable|integer|min:0',
            'unit_cost' => 'nullable|numeric|min:0',
        ]);

        $dto = InventoryItemRequestDTO::fromRequest($request);
        $item = $this->service->create($dto);

        return ApiResponse::created(
            InventoryItemResponseDTO::fromModel($item)->toArray(),
            'Inventory item created successfully'
        );
    }

    #[OA\Put(
        path: '/inventory/{id}',
        summary: 'Update inventory item',
        security: [['bearerAuth' => []]],
        tags: ['Inventory'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'on_hand', type: 'integer', example: 150),
                    new OA\Property(property: 'reserved', type: 'integer', example: 5),
                    new OA\Property(property: 'reorder_point', type: 'integer', example: 20),
                    new OA\Property(property: 'unit_cost', type: 'number', format: 'float', example: 109.99),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Inventory item updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Inventory item not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'on_hand' => 'nullable|integer|min:0',
            'reserved' => 'nullable|integer|min:0',
            'reorder_point' => 'nullable|integer|min:0',
            'unit_cost' => 'nullable|numeric|min:0',
        ]);

        $dto = UpdateInventoryItemRequestDTO::fromRequest($request);
        $item = $this->service->update($id, $dto);

        return ApiResponse::success(
            InventoryItemResponseDTO::fromModel($item)->toArray(),
            'Inventory item updated successfully'
        );
    }

    #[OA\Post(
        path: '/inventory/{id}/adjust',
        summary: 'Manual stock adjustment',
        security: [['bearerAuth' => []]],
        tags: ['Inventory'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['delta'],
                properties: [
                    new OA\Property(property: 'delta', type: 'integer', example: 10, description: 'Positive to add, negative to subtract'),
                    new OA\Property(property: 'reason', type: 'string', example: 'Manual stock adjustment'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Stock adjusted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Inventory item not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function adjust(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'delta' => 'required|integer',
            'reason' => 'nullable|string|max:255',
        ]);

        $dto = AdjustStockRequestDTO::fromRequest($request);
        $item = $this->service->adjustStock($id, $dto);

        return ApiResponse::success(
            InventoryItemResponseDTO::fromModel($item)->toArray(),
            'Stock adjusted successfully'
        );
    }

    #[OA\Get(
        path: '/inventory/low-stock',
        summary: 'Get low stock items',
        security: [['bearerAuth' => []]],
        tags: ['Inventory'],
        responses: [
            new OA\Response(response: 200, description: 'Low stock items retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function lowStock(): JsonResponse
    {
        $items = $this->service->getLowStock();

        $data = $items->map(fn ($item) => InventoryItemResponseDTO::fromModel($item)->toArray());

        return ApiResponse::success($data, 'Low stock items retrieved successfully');
    }

    #[OA\Get(
        path: '/inventory/out-of-stock',
        summary: 'Get out of stock items',
        security: [['bearerAuth' => []]],
        tags: ['Inventory'],
        responses: [
            new OA\Response(response: 200, description: 'Out of stock items retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function outOfStock(): JsonResponse
    {
        $items = $this->service->getOutOfStock();

        $data = $items->map(fn ($item) => InventoryItemResponseDTO::fromModel($item)->toArray());

        return ApiResponse::success($data, 'Out of stock items retrieved successfully');
    }

    #[OA\Get(
        path: '/inventory/{id}/movements',
        summary: 'Get stock movement history',
        security: [['bearerAuth' => []]],
        tags: ['Inventory'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Movement history retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Inventory item not found'),
        ]
    )]
    public function movements(int $id): JsonResponse
    {
        $movements = $this->service->getMovementHistory($id);

        return ApiResponse::success($movements, 'Movement history retrieved successfully');
    }
}
