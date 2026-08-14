<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Service\CreateServiceRequestDTO;
use App\DTO\Request\Service\UpdateServiceRequestDTO;
use App\DTO\Response\Service\ServiceResponseDTO;
use App\Services\ServiceService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Services', description: 'Repair service catalog endpoints')]
class ServiceController extends ApiController
{
    public function __construct(
        private readonly ServiceService $service,
    ) {}

    #[OA\Get(
        path: '/services',
        summary: 'List all services',
        tags: ['Services'],
        responses: [
            new OA\Response(response: 200, description: 'Services retrieved successfully'),
        ]
    )]
    public function index(): JsonResponse
    {
        $services = $this->service->all();

        $data = $services->map(fn ($service) => ServiceResponseDTO::fromModel($service)->toArray());

        return ApiResponse::success($data, 'Services retrieved successfully');
    }

    #[OA\Get(
        path: '/services/{slug}',
        summary: 'Get service by slug',
        tags: ['Services'],
        parameters: [
            new OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Service retrieved successfully'),
            new OA\Response(response: 404, description: 'Service not found'),
        ]
    )]
    public function showBySlug(string $slug): JsonResponse
    {
        $service = $this->service->showBySlug($slug);

        return ApiResponse::success(
            ServiceResponseDTO::fromModel($service)->toArray(),
            'Service retrieved successfully'
        );
    }

    #[OA\Post(
        path: '/services',
        summary: 'Create service',
        security: [['bearerAuth' => []]],
        tags: ['Services'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['title'],
                properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'Laptop Screen Replacement'),
                    new OA\Property(property: 'price', type: 'number', format: 'float', example: 89.00),
                    new OA\Property(property: 'turnaround', type: 'string', example: '2-3 days'),
                    new OA\Property(property: 'sla', type: 'string', example: '48 hours'),
                    new OA\Property(property: 'description', type: 'string'),
                    new OA\Property(property: 'is_active', type: 'boolean', example: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Service created successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'turnaround' => 'nullable|string|max:255',
            'sla' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $dto = CreateServiceRequestDTO::fromRequest($request);
        $service = $this->service->create($dto);

        return ApiResponse::created(
            ServiceResponseDTO::fromModel($service)->toArray(),
            'Service created successfully'
        );
    }

    #[OA\Put(
        path: '/services/{id}',
        summary: 'Update service',
        security: [['bearerAuth' => []]],
        tags: ['Services'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'Laptop Screen Replacement'),
                    new OA\Property(property: 'price', type: 'number', format: 'float', example: 99.00),
                    new OA\Property(property: 'turnaround', type: 'string', example: '1-2 days'),
                    new OA\Property(property: 'sla', type: 'string'),
                    new OA\Property(property: 'description', type: 'string'),
                    new OA\Property(property: 'is_active', type: 'boolean'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Service updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Service not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'turnaround' => 'nullable|string|max:255',
            'sla' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $dto = UpdateServiceRequestDTO::fromRequest($request);
        $service = $this->service->update($id, $dto);

        return ApiResponse::success(
            ServiceResponseDTO::fromModel($service)->toArray(),
            'Service updated successfully'
        );
    }

    #[OA\Delete(
        path: '/services/{id}',
        summary: 'Delete service',
        security: [['bearerAuth' => []]],
        tags: ['Services'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Service deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Service not found'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return ApiResponse::noContent('Service deleted successfully');
    }

    #[OA\Put(
        path: '/services/{id}/activate',
        summary: 'Activate service',
        security: [['bearerAuth' => []]],
        tags: ['Services'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Service activated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Service not found'),
        ]
    )]
    public function activate(int $id): JsonResponse
    {
        $service = $this->service->activate($id);

        return ApiResponse::success(
            ServiceResponseDTO::fromModel($service)->toArray(),
            'Service activated successfully'
        );
    }

    #[OA\Put(
        path: '/services/{id}/deactivate',
        summary: 'Deactivate service',
        security: [['bearerAuth' => []]],
        tags: ['Services'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Service deactivated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Service not found'),
        ]
    )]
    public function deactivate(int $id): JsonResponse
    {
        $service = $this->service->deactivate($id);

        return ApiResponse::success(
            ServiceResponseDTO::fromModel($service)->toArray(),
            'Service deactivated successfully'
        );
    }
}
