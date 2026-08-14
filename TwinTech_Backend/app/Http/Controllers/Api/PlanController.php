<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Plan\CreatePlanRequestDTO;
use App\DTO\Request\Plan\UpdatePlanRequestDTO;
use App\DTO\Response\Plan\PlanResponseDTO;
use App\Services\PlanService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Plans', description: 'Pricing plan endpoints')]
class PlanController extends ApiController
{
    public function __construct(
        private readonly PlanService $service,
    ) {}

    #[OA\Get(
        path: '/plans',
        summary: 'List all plans',
        tags: ['Plans'],
        responses: [
            new OA\Response(response: 200, description: 'Plans retrieved successfully'),
        ]
    )]
    public function index(): JsonResponse
    {
        $plans = $this->service->all();

        $data = $plans->map(fn ($p) => PlanResponseDTO::fromModel($p)->toArray());

        return ApiResponse::success($data, 'Plans retrieved successfully');
    }

    #[OA\Get(
        path: '/plans/{id}',
        summary: 'Get plan details',
        tags: ['Plans'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Plan retrieved successfully'),
            new OA\Response(response: 404, description: 'Plan not found'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $plan = $this->service->show($id);

        return ApiResponse::success(
            PlanResponseDTO::fromModel($plan)->toArray(),
            'Plan retrieved successfully'
        );
    }

    #[OA\Post(
        path: '/plans',
        summary: 'Create plan',
        security: [['bearerAuth' => []]],
        tags: ['Plans'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Pro'),
                    new OA\Property(property: 'price_monthly', type: 'number', format: 'float', example: 19.99),
                    new OA\Property(property: 'tagline', type: 'string'),
                    new OA\Property(property: 'features', type: 'array', items: new OA\Items(type: 'string')),
                    new OA\Property(property: 'is_featured', type: 'boolean', example: false),
                    new OA\Property(property: 'sort_order', type: 'integer', example: 0),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Plan created successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'price_monthly' => 'nullable|numeric|min:0',
            'tagline' => 'nullable|string',
            'features' => 'nullable|array',
            'features.*' => 'string',
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $dto = CreatePlanRequestDTO::fromRequest($request);
        $plan = $this->service->create($dto);

        return ApiResponse::created(
            PlanResponseDTO::fromModel($plan)->toArray(),
            'Plan created successfully'
        );
    }

    #[OA\Put(
        path: '/plans/{id}',
        summary: 'Update plan',
        security: [['bearerAuth' => []]],
        tags: ['Plans'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string'),
                    new OA\Property(property: 'price_monthly', type: 'number', format: 'float'),
                    new OA\Property(property: 'tagline', type: 'string'),
                    new OA\Property(property: 'features', type: 'array', items: new OA\Items(type: 'string')),
                    new OA\Property(property: 'is_featured', type: 'boolean'),
                    new OA\Property(property: 'sort_order', type: 'integer'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Plan updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Plan not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'nullable|string',
            'price_monthly' => 'nullable|numeric|min:0',
            'tagline' => 'nullable|string',
            'features' => 'nullable|array',
            'features.*' => 'string',
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $dto = UpdatePlanRequestDTO::fromRequest($request);
        $plan = $this->service->update($id, $dto);

        return ApiResponse::success(
            PlanResponseDTO::fromModel($plan)->toArray(),
            'Plan updated successfully'
        );
    }

    #[OA\Delete(
        path: '/plans/{id}',
        summary: 'Delete plan',
        security: [['bearerAuth' => []]],
        tags: ['Plans'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Plan deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Plan not found'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->service->destroy($id);

        return ApiResponse::success(null, 'Plan deleted successfully');
    }

    #[OA\Put(
        path: '/plans/{id}/feature',
        summary: 'Toggle featured status',
        security: [['bearerAuth' => []]],
        tags: ['Plans'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Plan featured status toggled'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Plan not found'),
        ]
    )]
    public function toggleFeatured(int $id): JsonResponse
    {
        $plan = $this->service->toggleFeatured($id);

        return ApiResponse::success(
            PlanResponseDTO::fromModel($plan)->toArray(),
            'Plan featured status toggled'
        );
    }
}