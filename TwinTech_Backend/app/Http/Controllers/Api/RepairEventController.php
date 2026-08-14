<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\RepairEvent\CreateRepairEventRequestDTO;
use App\DTO\Request\RepairEvent\UpdateRepairEventRequestDTO;
use App\DTO\Response\RepairEvent\RepairEventResponseDTO;
use App\Services\RepairEventService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Repair Events', description: 'Repair event/notes management endpoints')]
class RepairEventController extends ApiController
{
    public function __construct(
        private readonly RepairEventService $service,
    ) {}

    #[OA\Get(
        path: '/repair-jobs/{jobId}/events',
        summary: 'List repair job events',
        security: [['bearerAuth' => []]],
        tags: ['Repair Events'],
        parameters: [
            new OA\Parameter(name: 'jobId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Events retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Repair job not found'),
        ]
    )]
    public function index(int $jobId): JsonResponse
    {
        $events = $this->service->forRepairJob($jobId);

        $data = $events->map(fn ($e) => RepairEventResponseDTO::fromModel($e)->toArray());

        return ApiResponse::success($data, 'Events retrieved successfully');
    }

    #[OA\Post(
        path: '/repair-jobs/{jobId}/events',
        summary: 'Add event/note to repair job',
        security: [['bearerAuth' => []]],
        tags: ['Repair Events'],
        parameters: [
            new OA\Parameter(name: 'jobId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['label'],
                properties: [
                    new OA\Property(property: 'label', type: 'string', example: 'Part received'),
                    new OA\Property(property: 'note', type: 'string'),
                    new OA\Property(property: 'actor_id', type: 'integer'),
                    new OA\Property(property: 'is_customer_visible', type: 'boolean', example: true),
                    new OA\Property(property: 'attachments', type: 'array', items: new OA\Items(type: 'string')),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Event added successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Repair job not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request, int $jobId): JsonResponse
    {
        $validated = $request->validate([
            'label' => 'required|string',
            'note' => 'nullable|string',
            'actor_id' => 'nullable|integer',
            'is_customer_visible' => 'nullable|boolean',
            'attachments' => 'nullable|array',
        ]);

        $dto = CreateRepairEventRequestDTO::fromRequest($request, $jobId);
        $event = $this->service->create($dto);

        return ApiResponse::created(
            RepairEventResponseDTO::fromModel($event)->toArray(),
            'Event added successfully'
        );
    }

    #[OA\Put(
        path: '/repair-events/{id}',
        summary: 'Update repair event',
        security: [['bearerAuth' => []]],
        tags: ['Repair Events'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'label', type: 'string'),
                    new OA\Property(property: 'note', type: 'string'),
                    new OA\Property(property: 'is_customer_visible', type: 'boolean'),
                    new OA\Property(property: 'attachments', type: 'array', items: new OA\Items(type: 'string')),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Event updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Repair event not found'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'label' => 'nullable|string',
            'note' => 'nullable|string',
            'is_customer_visible' => 'nullable|boolean',
            'attachments' => 'nullable|array',
        ]);

        $dto = UpdateRepairEventRequestDTO::fromRequest($request);
        $event = $this->service->update($id, $dto);

        return ApiResponse::success(
            RepairEventResponseDTO::fromModel($event)->toArray(),
            'Event updated successfully'
        );
    }

    #[OA\Delete(
        path: '/repair-events/{id}',
        summary: 'Delete repair event',
        security: [['bearerAuth' => []]],
        tags: ['Repair Events'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Event deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Repair event not found'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return ApiResponse::success(null, 'Event deleted successfully');
    }
}