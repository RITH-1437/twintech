<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Warehouse\UpdateWarehouseRequestDTO;
use App\DTO\Request\Warehouse\WarehouseRequestDTO;
use App\DTO\Response\Warehouse\WarehouseResponseDTO;
use App\Http\Requests\Warehouse\UpdateWarehouseRequest;
use App\Http\Requests\Warehouse\WarehouseRequest;
use App\Services\WarehouseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class WarehouseController extends ApiController
{
    public function __construct(
        protected WarehouseService $warehouseService,
    ) {}

    #[OA\Get(
        path: '/warehouses',
        summary: 'List all warehouses (Staff or higher)',
        tags: ['Warehouses'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 20)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Warehouses retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ],
    )]
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->integer('per_page', 20);
        $paginator = $this->warehouseService->paginate($perPage);

        $data = $paginator->getCollection()
            ->map(fn ($warehouse) => WarehouseResponseDTO::fromWarehouse($warehouse))
            ->values();

        return $this->paginated($paginator, $data, 'Warehouses retrieved successfully');
    }

    #[OA\Get(
        path: '/warehouses/{id}',
        summary: 'Get warehouse details (Staff or higher)',
        tags: ['Warehouses'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Warehouse retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 404, description: 'Warehouse not found'),
        ],
    )]
    public function show(int $id): JsonResponse
    {
        $warehouse = $this->warehouseService->show($id);

        return $this->success(WarehouseResponseDTO::fromWarehouse($warehouse), 'Warehouse retrieved successfully');
    }

    #[OA\Post(
        path: '/warehouses',
        summary: 'Create warehouse (Owner only)',
        tags: ['Warehouses'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/WarehouseRequest'),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Warehouse created successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function store(WarehouseRequest $request): JsonResponse
    {
        $warehouse = $this->warehouseService->create(WarehouseRequestDTO::fromRequest($request));

        return $this->created(WarehouseResponseDTO::fromWarehouse($warehouse), 'Warehouse created successfully');
    }

    #[OA\Put(
        path: '/warehouses/{id}',
        summary: 'Update warehouse (Manager or higher)',
        tags: ['Warehouses'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateWarehouseRequest'),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Warehouse updated successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Warehouse not found'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function update(int $id, UpdateWarehouseRequest $request): JsonResponse
    {
        $warehouse = $this->warehouseService->update($id, UpdateWarehouseRequestDTO::fromRequest($request));

        return $this->success(WarehouseResponseDTO::fromWarehouse($warehouse), 'Warehouse updated successfully');
    }

    #[OA\Delete(
        path: '/warehouses/{id}',
        summary: 'Delete warehouse (Owner only)',
        tags: ['Warehouses'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Warehouse deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Warehouse not found'),
        ],
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->warehouseService->delete($id);

        return $this->noContent('Warehouse deleted successfully');
    }
}
