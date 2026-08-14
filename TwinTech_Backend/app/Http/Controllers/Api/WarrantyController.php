<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Warranty\CreateWarrantyRequestDTO;
use App\DTO\Request\Warranty\UpdateWarrantyRequestDTO;
use App\DTO\Response\Warranty\WarrantyResponseDTO;
use App\Repositories\Contracts\CustomerRepositoryContract;
use App\Services\WarrantyService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Warranties', description: 'Warranty management endpoints')]
class WarrantyController extends ApiController
{
    public function __construct(
        private readonly WarrantyService $service,
        private readonly CustomerRepositoryContract $customerRepository,
    ) {}

    #[OA\Get(
        path: '/warranties',
        summary: 'List warranties',
        security: [['bearerAuth' => []]],
        tags: ['Warranties'],
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['active', 'expired', 'voided'])),
            new OA\Parameter(name: 'customer_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Warranties retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'customer_id']);

        $warranties = $this->service->all($filters);

        $data = $warranties->map(fn ($w) => WarrantyResponseDTO::fromModel($w)->toArray());

        return ApiResponse::success($data, 'Warranties retrieved successfully');
    }

    #[OA\Get(
        path: '/warranties/me',
        summary: 'Get my warranties',
        security: [['bearerAuth' => []]],
        tags: ['Warranties'],
        responses: [
            new OA\Response(response: 200, description: 'Warranties retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function myWarranties(): JsonResponse
    {
        $customer = $this->customerRepository->findByProfileId((string) auth()->user()->id);

        if ($customer === null) {
            return ApiResponse::success([], 'Warranties retrieved successfully');
        }

        $warranties = $this->service->getCustomerWarranties($customer->id);

        $data = $warranties->map(fn ($w) => WarrantyResponseDTO::fromModel($w)->toArray());

        return ApiResponse::success($data, 'Warranties retrieved successfully');
    }

    #[OA\Get(
        path: '/warranties/check',
        summary: 'Check warranty validity by serial number',
        security: [['bearerAuth' => []]],
        tags: ['Warranties'],
        parameters: [
            new OA\Parameter(name: 'serial', in: 'query', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Warranty validity retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'No warranty found for this serial number'),
        ]
    )]
    public function check(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'serial' => 'required|string',
        ]);

        $warranty = $this->service->checkValidity($request->query('serial'));

        return ApiResponse::success(
            WarrantyResponseDTO::fromModel($warranty)->toArray(),
            'Warranty validity retrieved successfully'
        );
    }

    #[OA\Get(
        path: '/warranties/{id}',
        summary: 'Get warranty details',
        security: [['bearerAuth' => []]],
        tags: ['Warranties'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Warranty retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Warranty not found'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $warranty = $this->service->show($id);

        return ApiResponse::success(
            WarrantyResponseDTO::fromModel($warranty)->toArray(),
            'Warranty retrieved successfully'
        );
    }

    #[OA\Post(
        path: '/warranties',
        summary: 'Register warranty',
        security: [['bearerAuth' => []]],
        tags: ['Warranties'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['customer_id', 'device_label', 'purchased_at', 'covered_until'],
                properties: [
                    new OA\Property(property: 'customer_id', type: 'integer', example: 1),
                    new OA\Property(property: 'stock_unit_id', type: 'integer'),
                    new OA\Property(property: 'order_item_id', type: 'integer'),
                    new OA\Property(property: 'device_label', type: 'string', example: 'iPhone 13 Pro'),
                    new OA\Property(property: 'serial', type: 'string', example: 'SN-888-1234'),
                    new OA\Property(property: 'purchased_at', type: 'string', format: 'date-time'),
                    new OA\Property(property: 'covered_until', type: 'string', format: 'date-time'),
                    new OA\Property(property: 'terms', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Warranty registered successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|integer|exists:customers,id',
            'stock_unit_id' => 'nullable|integer|exists:stock_units,id',
            'order_item_id' => 'nullable|integer|exists:order_items,id',
            'device_label' => 'required|string',
            'serial' => 'nullable|string',
            'purchased_at' => 'required|date',
            'covered_until' => 'required|date|after:purchased_at',
            'terms' => 'nullable|string',
        ]);

        $dto = CreateWarrantyRequestDTO::fromRequest($request);
        $warranty = $this->service->create($dto);

        return ApiResponse::created(
            WarrantyResponseDTO::fromModel($warranty)->toArray(),
            'Warranty registered successfully'
        );
    }

    #[OA\Put(
        path: '/warranties/{id}',
        summary: 'Update warranty',
        security: [['bearerAuth' => []]],
        tags: ['Warranties'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'stock_unit_id', type: 'integer'),
                    new OA\Property(property: 'order_item_id', type: 'integer'),
                    new OA\Property(property: 'device_label', type: 'string'),
                    new OA\Property(property: 'serial', type: 'string'),
                    new OA\Property(property: 'purchased_at', type: 'string', format: 'date-time'),
                    new OA\Property(property: 'covered_until', type: 'string', format: 'date-time'),
                    new OA\Property(property: 'terms', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Warranty updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Warranty not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'stock_unit_id' => 'nullable|integer|exists:stock_units,id',
            'order_item_id' => 'nullable|integer|exists:order_items,id',
            'device_label' => 'nullable|string',
            'serial' => 'nullable|string',
            'purchased_at' => 'nullable|date',
            'covered_until' => 'nullable|date',
            'terms' => 'nullable|string',
        ]);

        $dto = UpdateWarrantyRequestDTO::fromRequest($request);
        $warranty = $this->service->update($id, $dto);

        return ApiResponse::success(
            WarrantyResponseDTO::fromModel($warranty)->toArray(),
            'Warranty updated successfully'
        );
    }

    #[OA\Put(
        path: '/warranties/{id}/void',
        summary: 'Void warranty',
        security: [['bearerAuth' => []]],
        tags: ['Warranties'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Warranty voided successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Warranty not found'),
        ]
    )]
    public function void(int $id): JsonResponse
    {
        $warranty = $this->service->void($id);

        return ApiResponse::success(
            WarrantyResponseDTO::fromModel($warranty)->toArray(),
            'Warranty voided successfully'
        );
    }
}