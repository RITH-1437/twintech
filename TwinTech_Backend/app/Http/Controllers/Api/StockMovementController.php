<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\StockMovement\StockMovementRequestDTO;
use App\DTO\Response\StockMovement\StockMovementResponseDTO;
use App\Services\StockMovementService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Stock Movements', description: 'Stock movement tracking endpoints')]
class StockMovementController extends ApiController
{
    public function __construct(
        private readonly StockMovementService $service,
    ) {}

    #[OA\Get(
        path: '/stock-movements',
        summary: 'List all stock movements',
        security: [['bearerAuth' => []]],
        tags: ['Stock Movements'],
        responses: [
            new OA\Response(response: 200, description: 'Stock movements retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(): JsonResponse
    {
        $movements = $this->service->all();

        $data = $movements->map(fn ($movement) => StockMovementResponseDTO::fromModel($movement)->toArray());

        return ApiResponse::success($data, 'Stock movements retrieved successfully');
    }

    #[OA\Get(
        path: '/stock-movements/{id}',
        summary: 'Get stock movement details',
        security: [['bearerAuth' => []]],
        tags: ['Stock Movements'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Stock movement retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Stock movement not found'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $movement = $this->service->show($id);

        return ApiResponse::success(
            StockMovementResponseDTO::fromModel($movement)->toArray(),
            'Stock movement retrieved successfully'
        );
    }

    #[OA\Post(
        path: '/stock-movements',
        summary: 'Record stock movement',
        security: [['bearerAuth' => []]],
        tags: ['Stock Movements'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['inventory_item_id', 'delta', 'reason'],
                properties: [
                    new OA\Property(property: 'inventory_item_id', type: 'integer', example: 1),
                    new OA\Property(property: 'delta', type: 'integer', example: 10, description: 'Positive for increase, negative for decrease'),
                    new OA\Property(property: 'reason', type: 'string', enum: ['purchase', 'sale', 'return', 'repair_part', 'adjustment', 'transfer'], example: 'purchase'),
                    new OA\Property(property: 'actor_id', type: 'integer', example: 1),
                    new OA\Property(property: 'ref_type', type: 'string', example: 'App\\Models\\PurchaseOrder'),
                    new OA\Property(property: 'ref_id', type: 'integer', example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Stock movement recorded successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'inventory_item_id' => 'required|integer|exists:inventory_items,id',
            'delta' => 'required|integer',
            'reason' => 'required|string|in:purchase,sale,return,repair_part,adjustment,transfer',
            'actor_id' => 'nullable|integer|exists:profiles,id',
            'ref_type' => 'nullable|string',
            'ref_id' => 'nullable|integer',
        ]);

        $dto = StockMovementRequestDTO::fromRequest($request);
        $movement = $this->service->create($dto);

        return ApiResponse::created(
            StockMovementResponseDTO::fromModel($movement)->toArray(),
            'Stock movement recorded successfully'
        );
    }

    #[OA\Get(
        path: '/stock-movements/recent',
        summary: 'Get recent stock movements',
        security: [['bearerAuth' => []]],
        tags: ['Stock Movements'],
        parameters: [
            new OA\Parameter(name: 'limit', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 50)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Recent movements retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function recent(Request $request): JsonResponse
    {
        $limit = (int) $request->query('limit', 50);
        $movements = $this->service->recent($limit);

        $data = $movements->map(fn ($movement) => StockMovementResponseDTO::fromModel($movement)->toArray());

        return ApiResponse::success($data, 'Recent movements retrieved successfully');
    }
}
