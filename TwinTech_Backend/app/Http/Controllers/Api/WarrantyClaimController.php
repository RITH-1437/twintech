<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\WarrantyClaim\CreateWarrantyClaimRequestDTO;
use App\DTO\Request\WarrantyClaim\UpdateWarrantyClaimRequestDTO;
use App\DTO\Request\WarrantyClaim\WarrantyClaimResolutionRequestDTO;
use App\DTO\Response\WarrantyClaim\WarrantyClaimResponseDTO;
use App\Repositories\Contracts\CustomerRepositoryContract;
use App\Services\WarrantyClaimService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Warranty Claims', description: 'Warranty claim management endpoints')]
class WarrantyClaimController extends ApiController
{
    public function __construct(
        private readonly WarrantyClaimService $service,
        private readonly CustomerRepositoryContract $customerRepository,
    ) {}

    #[OA\Get(
        path: '/warranty-claims',
        summary: 'List warranty claims',
        security: [['bearerAuth' => []]],
        tags: ['Warranty Claims'],
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['processing', 'approved', 'rejected', 'completed', 'expired'])),
            new OA\Parameter(name: 'customer_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Warranty claims retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'customer_id']);

        $claims = $this->service->all($filters);

        $data = $claims->map(fn ($c) => WarrantyClaimResponseDTO::fromModel($c)->toArray());

        return ApiResponse::success($data, 'Warranty claims retrieved successfully');
    }

    #[OA\Get(
        path: '/warranty-claims/me',
        summary: 'Get my warranty claims',
        security: [['bearerAuth' => []]],
        tags: ['Warranty Claims'],
        responses: [
            new OA\Response(response: 200, description: 'Warranty claims retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function myClaims(): JsonResponse
    {
        $customer = $this->customerRepository->findByProfileId((string) auth()->user()->id);

        if ($customer === null) {
            return ApiResponse::success([], 'Warranty claims retrieved successfully');
        }

        $claims = $this->service->getCustomerClaims($customer->id);

        $data = $claims->map(fn ($c) => WarrantyClaimResponseDTO::fromModel($c)->toArray());

        return ApiResponse::success($data, 'Warranty claims retrieved successfully');
    }

    #[OA\Get(
        path: '/warranty-claims/{claimCode}',
        summary: 'Get warranty claim by code',
        security: [['bearerAuth' => []]],
        tags: ['Warranty Claims'],
        parameters: [
            new OA\Parameter(name: 'claimCode', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Warranty claim retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Warranty claim not found'),
        ]
    )]
    public function showByClaimCode(string $claimCode): JsonResponse
    {
        $claim = $this->service->showByClaimCode($claimCode);

        return ApiResponse::success(
            WarrantyClaimResponseDTO::fromModel($claim)->toArray(),
            'Warranty claim retrieved successfully'
        );
    }

    #[OA\Post(
        path: '/warranty-claims',
        summary: 'Submit warranty claim',
        security: [['bearerAuth' => []]],
        tags: ['Warranty Claims'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['warranty_id'],
                properties: [
                    new OA\Property(property: 'warranty_id', type: 'integer', example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Warranty claim submitted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'warranty_id' => 'required|integer|exists:warranties,id',
        ]);

        $customer = $this->customerRepository->findByProfileId((string) auth()->user()->id);

        if ($customer === null) {
            return ApiResponse::error('Customer profile not found', 400, 'BAD_REQUEST');
        }

        $dto = CreateWarrantyClaimRequestDTO::fromRequest($request, $customer->id);
        $claim = $this->service->create($dto);

        return ApiResponse::created(
            WarrantyClaimResponseDTO::fromModel($claim)->toArray(),
            'Warranty claim submitted successfully'
        );
    }

    #[OA\Put(
        path: '/warranty-claims/{id}',
        summary: 'Update warranty claim',
        security: [['bearerAuth' => []]],
        tags: ['Warranty Claims'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'resolution', type: 'string'),
                    new OA\Property(property: 'repair_job_id', type: 'integer'),
                    new OA\Property(property: 'handled_by', type: 'integer'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Warranty claim updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Warranty claim not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'resolution' => 'nullable|string',
            'repair_job_id' => 'nullable|integer',
            'handled_by' => 'nullable|integer|exists:employees,id',
        ]);

        $dto = UpdateWarrantyClaimRequestDTO::fromRequest($request);
        $claim = $this->service->update($id, $dto);

        return ApiResponse::success(
            WarrantyClaimResponseDTO::fromModel($claim)->toArray(),
            'Warranty claim updated successfully'
        );
    }

    #[OA\Put(
        path: '/warranty-claims/{id}/approve',
        summary: 'Approve warranty claim',
        security: [['bearerAuth' => []]],
        tags: ['Warranty Claims'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Warranty claim approved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Warranty claim not found'),
        ]
    )]
    public function approve(int $id): JsonResponse
    {
        $claim = $this->service->approve($id);

        return ApiResponse::success(
            WarrantyClaimResponseDTO::fromModel($claim)->toArray(),
            'Warranty claim approved successfully'
        );
    }

    #[OA\Put(
        path: '/warranty-claims/{id}/reject',
        summary: 'Reject warranty claim',
        security: [['bearerAuth' => []]],
        tags: ['Warranty Claims'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['resolution'],
                properties: [
                    new OA\Property(property: 'resolution', type: 'string', example: 'Damage not covered by warranty'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Warranty claim rejected successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Warranty claim not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function reject(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'resolution' => 'required|string',
        ]);

        $dto = WarrantyClaimResolutionRequestDTO::fromRequest($request);
        $claim = $this->service->reject($id, $dto);

        return ApiResponse::success(
            WarrantyClaimResponseDTO::fromModel($claim)->toArray(),
            'Warranty claim rejected successfully'
        );
    }

    #[OA\Put(
        path: '/warranty-claims/{id}/close',
        summary: 'Close warranty claim',
        security: [['bearerAuth' => []]],
        tags: ['Warranty Claims'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['resolution'],
                properties: [
                    new OA\Property(property: 'resolution', type: 'string', example: 'Device replaced under warranty'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Warranty claim closed successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Warranty claim not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function close(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'resolution' => 'required|string',
        ]);

        $dto = WarrantyClaimResolutionRequestDTO::fromRequest($request);
        $claim = $this->service->close($id, $dto);

        return ApiResponse::success(
            WarrantyClaimResponseDTO::fromModel($claim)->toArray(),
            'Warranty claim closed successfully'
        );
    }
}