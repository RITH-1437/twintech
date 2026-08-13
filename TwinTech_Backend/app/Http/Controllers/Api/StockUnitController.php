<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\StockUnit\StockUnitRequestDTO;
use App\DTO\Request\StockUnit\UpdateStockUnitRequestDTO;
use App\DTO\Response\StockUnit\StockUnitResponseDTO;
use App\Services\StockUnitService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Stock Units', description: 'Individual stock unit tracking endpoints')]
class StockUnitController extends ApiController
{
    public function __construct(
        private readonly StockUnitService $service,
    ) {}

    #[OA\Get(
        path: '/stock-units',
        summary: 'List all stock units',
        security: [['bearerAuth' => []]],
        tags: ['Stock Units'],
        responses: [
            new OA\Response(response: 200, description: 'Stock units retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(): JsonResponse
    {
        $units = $this->service->all();

        $data = $units->map(fn ($unit) => StockUnitResponseDTO::fromModel($unit)->toArray());

        return ApiResponse::success($data, 'Stock units retrieved successfully');
    }

    #[OA\Get(
        path: '/stock-units/{id}',
        summary: 'Get stock unit details',
        security: [['bearerAuth' => []]],
        tags: ['Stock Units'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Stock unit retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Stock unit not found'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $unit = $this->service->show($id);

        return ApiResponse::success(
            StockUnitResponseDTO::fromModel($unit)->toArray(),
            'Stock unit retrieved successfully'
        );
    }

    #[OA\Post(
        path: '/stock-units',
        summary: 'Create stock unit',
        security: [['bearerAuth' => []]],
        tags: ['Stock Units'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['inventory_item_id'],
                properties: [
                    new OA\Property(property: 'inventory_item_id', type: 'integer', example: 1),
                    new OA\Property(property: 'serial', type: 'string', example: 'SN123456789'),
                    new OA\Property(property: 'purchase_order_line_id', type: 'integer', example: 1),
                    new OA\Property(property: 'warranty_months', type: 'integer', example: 24),
                    new OA\Property(property: 'state', type: 'string', enum: ['in_stock', 'sold', 'rma', 'scrapped'], example: 'in_stock'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Stock unit created successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'inventory_item_id' => 'required|integer|exists:inventory_items,id',
            'serial' => 'nullable|string|max:100',
            'purchase_order_line_id' => 'nullable|integer|exists:purchase_order_lines,id',
            'warranty_months' => 'nullable|integer|min:0',
            'state' => 'nullable|string|in:in_stock,sold,rma,scrapped',
        ]);

        $dto = StockUnitRequestDTO::fromRequest($request);
        $unit = $this->service->create($dto);

        return ApiResponse::created(
            StockUnitResponseDTO::fromModel($unit)->toArray(),
            'Stock unit created successfully'
        );
    }

    #[OA\Put(
        path: '/stock-units/{id}',
        summary: 'Update stock unit',
        security: [['bearerAuth' => []]],
        tags: ['Stock Units'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'serial', type: 'string', example: 'SN987654321'),
                    new OA\Property(property: 'warranty_months', type: 'integer', example: 36),
                    new OA\Property(property: 'state', type: 'string', enum: ['in_stock', 'sold', 'rma', 'scrapped'], example: 'sold'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Stock unit updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Stock unit not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'serial' => 'nullable|string|max:100',
            'warranty_months' => 'nullable|integer|min:0',
            'state' => 'nullable|string|in:in_stock,sold,rma,scrapped',
        ]);

        $dto = UpdateStockUnitRequestDTO::fromRequest($request);
        $unit = $this->service->update($id, $dto);

        return ApiResponse::success(
            StockUnitResponseDTO::fromModel($unit)->toArray(),
            'Stock unit updated successfully'
        );
    }

    #[OA\Delete(
        path: '/stock-units/{id}',
        summary: 'Delete stock unit',
        security: [['bearerAuth' => []]],
        tags: ['Stock Units'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Stock unit deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Stock unit not found'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return ApiResponse::success(null, 'Stock unit deleted successfully');
    }

    #[OA\Get(
        path: '/stock-units/serial/{serial}',
        summary: 'Find stock unit by serial number',
        security: [['bearerAuth' => []]],
        tags: ['Stock Units'],
        parameters: [
            new OA\Parameter(name: 'serial', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Stock unit found'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Stock unit not found'),
        ]
    )]
    public function findBySerial(string $serial): JsonResponse
    {
        $unit = $this->service->findBySerial($serial);

        return ApiResponse::success(
            StockUnitResponseDTO::fromModel($unit)->toArray(),
            'Stock unit found'
        );
    }

    #[OA\Put(
        path: '/stock-units/{id}/state',
        summary: 'Update stock unit state',
        security: [['bearerAuth' => []]],
        tags: ['Stock Units'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['state'],
                properties: [
                    new OA\Property(property: 'state', type: 'string', enum: ['in_stock', 'sold', 'rma', 'scrapped'], example: 'sold'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Stock unit state updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Stock unit not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function updateState(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'state' => 'required|string|in:in_stock,sold,rma,scrapped',
        ]);

        $unit = $this->service->updateState($id, $validated['state']);

        return ApiResponse::success(
            StockUnitResponseDTO::fromModel($unit)->toArray(),
            'Stock unit state updated successfully'
        );
    }
}
