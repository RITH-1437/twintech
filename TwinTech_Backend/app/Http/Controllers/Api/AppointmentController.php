<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Appointment\CreateAppointmentRequestDTO;
use App\DTO\Request\Appointment\UpdateAppointmentRequestDTO;
use App\DTO\Response\Appointment\AppointmentResponseDTO;
use App\Repositories\Contracts\CustomerRepositoryContract;
use App\Services\AppointmentService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Appointments', description: 'Appointment scheduling endpoints')]
class AppointmentController extends ApiController
{
    public function __construct(
        private readonly AppointmentService $service,
        private readonly CustomerRepositoryContract $customerRepository,
    ) {}

    #[OA\Get(
        path: '/appointments',
        summary: 'List all appointments',
        security: [['bearerAuth' => []]],
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['pending', 'approved', 'processing', 'completed', 'cancelled'])),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Appointments retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        if ($request->has('status')) {
            $appointments = $this->service->byStatus($request->query('status'));
        } else {
            $appointments = $this->service->all();
        }

        $data = $appointments->map(fn ($a) => AppointmentResponseDTO::fromModel($a)->toArray());

        return ApiResponse::success($data, 'Appointments retrieved successfully');
    }

    #[OA\Get(
        path: '/appointments/me',
        summary: 'Get my appointments',
        security: [['bearerAuth' => []]],
        tags: ['Appointments'],
        responses: [
            new OA\Response(response: 200, description: 'Appointments retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function myAppointments(): JsonResponse
    {
        $customer = $this->customerRepository->findByProfileId((string) auth()->user()->id);

        if ($customer === null) {
            return ApiResponse::success([], 'Appointments retrieved successfully');
        }

        $appointments = $this->service->getCustomerAppointments($customer->id);

        $data = $appointments->map(fn ($a) => AppointmentResponseDTO::fromModel($a)->toArray());

        return ApiResponse::success($data, 'Appointments retrieved successfully');
    }

    #[OA\Get(
        path: '/appointments/available-slots',
        summary: 'Get available time slots',
        security: [['bearerAuth' => []]],
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'from', in: 'query', required: true, schema: new OA\Schema(type: 'string', format: 'date-time')),
            new OA\Parameter(name: 'to', in: 'query', required: true, schema: new OA\Schema(type: 'string', format: 'date-time')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Available slots retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function availableSlots(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after:from',
        ]);

        $slots = $this->service->availableSlots($request->query('from'), $request->query('to'));

        $data = $slots->map(fn ($a) => AppointmentResponseDTO::fromModel($a)->toArray());

        return ApiResponse::success($data, 'Available slots retrieved successfully');
    }

    #[OA\Get(
        path: '/appointments/{id}',
        summary: 'Get appointment details',
        security: [['bearerAuth' => []]],
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Appointment retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Appointment not found'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $appointment = $this->service->show($id);

        return ApiResponse::success(
            AppointmentResponseDTO::fromModel($appointment)->toArray(),
            'Appointment retrieved successfully'
        );
    }

    #[OA\Post(
        path: '/appointments',
        summary: 'Book appointment',
        security: [['bearerAuth' => []]],
        tags: ['Appointments'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['customer_id', 'slot_at'],
                properties: [
                    new OA\Property(property: 'customer_id', type: 'integer', example: 1),
                    new OA\Property(property: 'service_id', type: 'integer', example: 1),
                    new OA\Property(property: 'store_id', type: 'integer', example: 1),
                    new OA\Property(property: 'technician_id', type: 'integer', example: 2),
                    new OA\Property(property: 'slot_at', type: 'string', format: 'date-time', example: '2026-08-20T10:00:00Z'),
                    new OA\Property(property: 'notes', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Appointment booked successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|integer|exists:customers,id',
            'service_id' => 'nullable|integer|exists:services,id',
            'store_id' => 'nullable|integer|exists:stores,id',
            'technician_id' => 'nullable|integer|exists:employees,id',
            'slot_at' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $dto = CreateAppointmentRequestDTO::fromRequest($request);
        $appointment = $this->service->create($dto);

        return ApiResponse::created(
            AppointmentResponseDTO::fromModel($appointment)->toArray(),
            'Appointment booked successfully'
        );
    }

    #[OA\Put(
        path: '/appointments/{id}',
        summary: 'Update appointment',
        security: [['bearerAuth' => []]],
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'service_id', type: 'integer', example: 1),
                    new OA\Property(property: 'store_id', type: 'integer', example: 1),
                    new OA\Property(property: 'technician_id', type: 'integer', example: 2),
                    new OA\Property(property: 'slot_at', type: 'string', format: 'date-time'),
                    new OA\Property(property: 'notes', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Appointment updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Appointment not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'service_id' => 'nullable|integer|exists:services,id',
            'store_id' => 'nullable|integer|exists:stores,id',
            'technician_id' => 'nullable|integer|exists:employees,id',
            'slot_at' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $dto = UpdateAppointmentRequestDTO::fromRequest($request);
        $appointment = $this->service->update($id, $dto);

        return ApiResponse::success(
            AppointmentResponseDTO::fromModel($appointment)->toArray(),
            'Appointment updated successfully'
        );
    }

    #[OA\Put(
        path: '/appointments/{id}/confirm',
        summary: 'Confirm appointment',
        security: [['bearerAuth' => []]],
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Appointment confirmed successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Appointment not found'),
        ]
    )]
    public function confirm(int $id): JsonResponse
    {
        $appointment = $this->service->confirm($id);

        return ApiResponse::success(
            AppointmentResponseDTO::fromModel($appointment)->toArray(),
            'Appointment confirmed successfully'
        );
    }

    #[OA\Put(
        path: '/appointments/{id}/cancel',
        summary: 'Cancel appointment',
        security: [['bearerAuth' => []]],
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Appointment cancelled successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Appointment not found'),
        ]
    )]
    public function cancel(int $id): JsonResponse
    {
        $appointment = $this->service->cancel($id);

        return ApiResponse::success(
            AppointmentResponseDTO::fromModel($appointment)->toArray(),
            'Appointment cancelled successfully'
        );
    }
}