<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\RepairPart\CreateRepairPartRequestDTO;
use App\DTO\Request\RepairPart\UpdateRepairPartRequestDTO;
use App\DTO\Response\RepairPart\RepairPartResponseDTO;
use App\Services\RepairPartService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Repair Parts', description: 'Repair parts usage endpoints')]
class RepairPartController extends ApiController
{
    public function __construct(
        private readonly RepairPartService $service,
    ) {}

    #[OA\Get(
        path: '/repair-jobs/{jobId}/parts',
        summary: 'List parts used in repair job',
        security: [['bearerAuth' => []]],
        tags: ['Repair Parts'],
        parameters: [
            new OA\Parameter(name: 'jobId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Parts retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Repair job not found'),
        ]
    )]
    public function index(int $jobId): JsonResponse
    {
        $parts = $this->service->forRepairJob($jobId);

        $data = $parts->map(fn ($p) => RepairPartResponseDTO::fromModel($p)->toArray());

        return ApiResponse::success($data, 'Parts retrieved successfully');
    }

    #[OA\Post(
        path: '/repair-jobs/{jobId}/parts',
        summary: 'Add part to repair job',
        security: [['bearerAuth' => []]],
        tags: ['Repair Parts'],
        parameters: [
            new OA\Parameter(name: 'jobId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['product_id', 'qty', 'unit_cost'],
                properties: [
                    new OA\Property(property: 'product_id', type: 'integer', example: 1),
                    new OA\Property(property: 'stock_unit_id', type: 'integer'),
                    new OA\Property(property: 'qty', type: 'integer', example: 1),
                    new OA\Property(property: 'unit_cost', type: 'number', example: 45.00),
                    new OA\Property(property: 'billable', type: 'boolean', example: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Part added successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Repair job not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request, int $jobId): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'stock_unit_id' => 'nullable|integer|exists:stock_units,id',
            'qty' => 'required|integer|min:1',
            'unit_cost' => 'required|numeric|min:0',
            'billable' => 'nullable|boolean',
        ]);

        $dto = CreateRepairPartRequestDTO::fromRequest($request, $jobId);
        $part = $this->service->create($dto);

        return ApiResponse::created(
            RepairPartResponseDTO::fromModel($part)->toArray(),
            'Part added successfully'
        );
    }

    #[OA\Put(
        path: '/repair-parts/{id}',
        summary: 'Update repair part',
        security: [['bearerAuth' => []]],
        tags: ['Repair Parts'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'stock_unit_id', type: 'integer'),
                    new OA\Property(property: 'qty', type: 'integer'),
                    new OA\Property(property: 'unit_cost', type: 'number'),
                    new OA\Property(property: 'billable', type: 'boolean'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Part updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Repair part not found'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'stock_unit_id' => 'nullable|integer|exists:stock_units,id',
            'qty' => 'nullable|integer|min:1',
            'unit_cost' => 'nullable|numeric|min:0',
            'billable' => 'nullable|boolean',
        ]);

        $dto = UpdateRepairPartRequestDTO::fromRequest($request);
        $part = $this->service->update($id, $dto);

        return ApiResponse::success(
            RepairPartResponseDTO::fromModel($part)->toArray(),
            'Part updated successfully'
        );
    }

    #[OA\Delete(
        path: '/repair-parts/{id}',
        summary: 'Remove part from repair job',
        security: [['bearerAuth' => []]],
        tags: ['Repair Parts'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Part removed successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Repair part not found'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return ApiResponse::success(null, 'Part removed successfully');
    }
}