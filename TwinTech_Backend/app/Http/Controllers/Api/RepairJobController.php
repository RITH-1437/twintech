<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\RepairJob\AssignTechnicianRequestDTO;
use App\DTO\Request\RepairJob\CreateRepairJobRequestDTO;
use App\DTO\Request\RepairJob\SubmitQuoteRequestDTO;
use App\DTO\Request\RepairJob\UpdateRepairJobRequestDTO;
use App\DTO\Response\RepairJob\RepairJobResponseDTO;
use App\Repositories\Contracts\CustomerRepositoryContract;
use App\Services\RepairJobService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Repair Jobs', description: 'Repair job management endpoints')]
class RepairJobController extends ApiController
{
    public function __construct(
        private readonly RepairJobService $service,
        private readonly CustomerRepositoryContract $customerRepository,
    ) {}

    #[OA\Get(
        path: '/repair-jobs',
        summary: 'List repair jobs',
        security: [['bearerAuth' => []]],
        tags: ['Repair Jobs'],
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['received', 'diagnosing', 'awaiting_parts', 'in_repair', 'quality_check', 'ready', 'completed', 'cancelled'])),
            new OA\Parameter(name: 'priority', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['low', 'normal', 'high', 'urgent'])),
            new OA\Parameter(name: 'technician_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'customer_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'store_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Repair jobs retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'priority', 'technician_id', 'customer_id', 'store_id']);

        $jobs = $this->service->all($filters);

        $data = $jobs->map(fn ($j) => RepairJobResponseDTO::fromModel($j)->toArray());

        return ApiResponse::success($data, 'Repair jobs retrieved successfully');
    }

    #[OA\Get(
        path: '/repair-jobs/me',
        summary: 'Get my repair jobs',
        security: [['bearerAuth' => []]],
        tags: ['Repair Jobs'],
        responses: [
            new OA\Response(response: 200, description: 'Repair jobs retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function myRepairJobs(): JsonResponse
    {
        $customer = $this->customerRepository->findByProfileId((string) auth()->user()->id);

        if ($customer === null) {
            return ApiResponse::success([], 'Repair jobs retrieved successfully');
        }

        $jobs = $this->service->getCustomerRepairJobs($customer->id);

        $data = $jobs->map(fn ($j) => RepairJobResponseDTO::fromModel($j)->toArray());

        return ApiResponse::success($data, 'Repair jobs retrieved successfully');
    }

    #[OA\Get(
        path: '/repair-jobs/{jobNumber}',
        summary: 'Get repair job by job number',
        security: [['bearerAuth' => []]],
        tags: ['Repair Jobs'],
        parameters: [
            new OA\Parameter(name: 'jobNumber', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Repair job retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Repair job not found'),
        ]
    )]
    public function showByJobNumber(string $jobNumber): JsonResponse
    {
        $job = $this->service->showByJobNumber($jobNumber);

        return ApiResponse::success(
            RepairJobResponseDTO::fromModel($job)->toArray(),
            'Repair job retrieved successfully'
        );
    }

    #[OA\Post(
        path: '/repair-jobs',
        summary: 'Create repair job',
        security: [['bearerAuth' => []]],
        tags: ['Repair Jobs'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['customer_id', 'device_label', 'issue'],
                properties: [
                    new OA\Property(property: 'customer_id', type: 'integer', example: 1),
                    new OA\Property(property: 'device_label', type: 'string', example: 'iPhone 13'),
                    new OA\Property(property: 'serial', type: 'string', example: 'SN123456'),
                    new OA\Property(property: 'issue', type: 'string', example: 'Screen cracked'),
                    new OA\Property(property: 'technician_id', type: 'integer', example: 2),
                    new OA\Property(property: 'store_id', type: 'integer', example: 1),
                    new OA\Property(property: 'priority', type: 'string', enum: ['low', 'normal', 'high', 'urgent'], example: 'normal'),
                    new OA\Property(property: 'quote_amount', type: 'number', example: 150.00),
                    new OA\Property(property: 'due_at', type: 'string', format: 'date-time'),
                    new OA\Property(property: 'warranty_claim_id', type: 'integer'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Repair job created successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|integer|exists:customers,id',
            'device_label' => 'required|string',
            'serial' => 'nullable|string',
            'issue' => 'required|string',
            'technician_id' => 'nullable|integer|exists:employees,id',
            'store_id' => 'nullable|integer|exists:stores,id',
            'priority' => 'nullable|string|in:low,normal,high,urgent',
            'quote_amount' => 'nullable|numeric|min:0',
            'due_at' => 'nullable|date',
            'warranty_claim_id' => 'nullable|integer',
        ]);

        $dto = CreateRepairJobRequestDTO::fromRequest($request);
        $job = $this->service->create($dto);

        return ApiResponse::created(
            RepairJobResponseDTO::fromModel($job)->toArray(),
            'Repair job created successfully'
        );
    }

    #[OA\Put(
        path: '/repair-jobs/{id}',
        summary: 'Update repair job',
        security: [['bearerAuth' => []]],
        tags: ['Repair Jobs'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'device_label', type: 'string'),
                    new OA\Property(property: 'serial', type: 'string'),
                    new OA\Property(property: 'issue', type: 'string'),
                    new OA\Property(property: 'technician_id', type: 'integer'),
                    new OA\Property(property: 'store_id', type: 'integer'),
                    new OA\Property(property: 'priority', type: 'string', enum: ['low', 'normal', 'high', 'urgent']),
                    new OA\Property(property: 'quote_amount', type: 'number'),
                    new OA\Property(property: 'final_amount', type: 'number'),
                    new OA\Property(property: 'due_at', type: 'string', format: 'date-time'),
                    new OA\Property(property: 'warranty_claim_id', type: 'integer'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Repair job updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Repair job not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'device_label' => 'nullable|string',
            'serial' => 'nullable|string',
            'issue' => 'nullable|string',
            'technician_id' => 'nullable|integer|exists:employees,id',
            'store_id' => 'nullable|integer|exists:stores,id',
            'priority' => 'nullable|string|in:low,normal,high,urgent',
            'quote_amount' => 'nullable|numeric|min:0',
            'final_amount' => 'nullable|numeric|min:0',
            'due_at' => 'nullable|date',
            'warranty_claim_id' => 'nullable|integer',
        ]);

        $dto = UpdateRepairJobRequestDTO::fromRequest($request);
        $job = $this->service->update($id, $dto);

        return ApiResponse::success(
            RepairJobResponseDTO::fromModel($job)->toArray(),
            'Repair job updated successfully'
        );
    }

    #[OA\Put(
        path: '/repair-jobs/{id}/quote',
        summary: 'Submit quote for repair job',
        security: [['bearerAuth' => []]],
        tags: ['Repair Jobs'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['quote_amount'],
                properties: [
                    new OA\Property(property: 'quote_amount', type: 'number', example: 150.00),
                    new OA\Property(property: 'due_at', type: 'string', format: 'date-time'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Quote submitted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Repair job not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function submitQuote(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'quote_amount' => 'required|numeric|min:0',
            'due_at' => 'nullable|date',
        ]);

        $dto = SubmitQuoteRequestDTO::fromRequest($request);
        $job = $this->service->submitQuote($id, $dto);

        return ApiResponse::success(
            RepairJobResponseDTO::fromModel($job)->toArray(),
            'Quote submitted successfully'
        );
    }

    #[OA\Put(
        path: '/repair-jobs/{id}/approve-quote',
        summary: 'Approve repair job quote',
        security: [['bearerAuth' => []]],
        tags: ['Repair Jobs'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Quote approved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Repair job not found'),
        ]
    )]
    public function approveQuote(int $id): JsonResponse
    {
        $job = $this->service->approveQuote($id);

        return ApiResponse::success(
            RepairJobResponseDTO::fromModel($job)->toArray(),
            'Quote approved successfully'
        );
    }

    #[OA\Put(
        path: '/repair-jobs/{id}/assign',
        summary: 'Assign technician to repair job',
        security: [['bearerAuth' => []]],
        tags: ['Repair Jobs'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['technician_id'],
                properties: [
                    new OA\Property(property: 'technician_id', type: 'integer', example: 2),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Technician assigned successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Repair job not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function assign(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'technician_id' => 'required|integer|exists:employees,id',
        ]);

        $dto = AssignTechnicianRequestDTO::fromRequest($request);
        $job = $this->service->assign($id, $dto);

        return ApiResponse::success(
            RepairJobResponseDTO::fromModel($job)->toArray(),
            'Technician assigned successfully'
        );
    }

    #[OA\Put(
        path: '/repair-jobs/{id}/status',
        summary: 'Update repair job status',
        security: [['bearerAuth' => []]],
        tags: ['Repair Jobs'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['status'],
                properties: [
                    new OA\Property(property: 'status', type: 'string', enum: ['received', 'diagnosing', 'awaiting_parts', 'in_repair', 'quality_check', 'ready', 'completed', 'cancelled']),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Status updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Repair job not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:received,diagnosing,awaiting_parts,in_repair,quality_check,ready,completed,cancelled',
        ]);

        $job = $this->service->updateStatus($id, $request->input('status'));

        return ApiResponse::success(
            RepairJobResponseDTO::fromModel($job)->toArray(),
            'Status updated successfully'
        );
    }

    #[OA\Put(
        path: '/repair-jobs/{id}/complete',
        summary: 'Mark repair job complete',
        security: [['bearerAuth' => []]],
        tags: ['Repair Jobs'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Repair job completed successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Repair job not found'),
        ]
    )]
    public function complete(int $id): JsonResponse
    {
        $job = $this->service->complete($id);

        return ApiResponse::success(
            RepairJobResponseDTO::fromModel($job)->toArray(),
            'Repair job completed successfully'
        );
    }

    #[OA\Get(
        path: '/repair-jobs/{id}/timeline',
        summary: 'Get repair job timeline',
        security: [['bearerAuth' => []]],
        tags: ['Repair Jobs'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Timeline retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Repair job not found'),
        ]
    )]
    public function timeline(int $id): JsonResponse
    {
        $events = $this->service->timeline($id);

        $data = $events->map(fn ($e) => [
            'id' => $e->id,
            'label' => $e->label,
            'note' => $e->note,
            'actor' => $e->actor?->profile?->full_name,
            'at' => $e->at?->toIso8601String(),
            'is_customer_visible' => (bool) $e->is_customer_visible,
            'attachments' => $e->attachments,
        ]);

        return ApiResponse::success($data, 'Timeline retrieved successfully');
    }
}