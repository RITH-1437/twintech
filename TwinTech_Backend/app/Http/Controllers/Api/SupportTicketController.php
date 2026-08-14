<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\SupportTicket\CreateSupportTicketRequestDTO;
use App\DTO\Request\SupportTicket\UpdateSupportTicketRequestDTO;
use App\DTO\Response\SupportTicket\SupportTicketResponseDTO;
use App\Exceptions\ForbiddenException;
use App\Repositories\Contracts\CustomerRepositoryContract;
use App\Services\SupportTicketService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Support Tickets', description: 'Customer support ticket endpoints')]
class SupportTicketController extends ApiController
{
    public function __construct(
        private readonly SupportTicketService $service,
        private readonly CustomerRepositoryContract $customerRepository,
    ) {}

    #[OA\Get(
        path: '/support-tickets',
        summary: 'List support tickets',
        security: [['bearerAuth' => []]],
        tags: ['Support Tickets'],
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['open', 'processing', 'approved', 'completed', 'closed'])),
            new OA\Parameter(name: 'channel', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['email', 'phone', 'chat', 'portal'])),
            new OA\Parameter(name: 'assigned_to', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'customer_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Support tickets retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'channel', 'assigned_to', 'customer_id']);

        $tickets = $this->service->all($filters);

        $data = $tickets->map(fn ($t) => SupportTicketResponseDTO::fromModel($t)->toArray());

        return ApiResponse::success($data, 'Support tickets retrieved successfully');
    }

    #[OA\Get(
        path: '/support-tickets/me',
        summary: 'Get my support tickets',
        security: [['bearerAuth' => []]],
        tags: ['Support Tickets'],
        responses: [
            new OA\Response(response: 200, description: 'Support tickets retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function myTickets(): JsonResponse
    {
        $customer = $this->customerRepository->findByProfileId((string) auth()->user()->id);

        if ($customer === null) {
            return ApiResponse::success([], 'Support tickets retrieved successfully');
        }

        $tickets = $this->service->getCustomerTickets($customer->id);

        $data = $tickets->map(fn ($t) => SupportTicketResponseDTO::fromModel($t)->toArray());

        return ApiResponse::success($data, 'Support tickets retrieved successfully');
    }

    #[OA\Get(
        path: '/support-tickets/{ticketCode}',
        summary: 'Get support ticket by code',
        security: [['bearerAuth' => []]],
        tags: ['Support Tickets'],
        parameters: [
            new OA\Parameter(name: 'ticketCode', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Support ticket retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Support ticket not found'),
        ]
    )]
    public function showByCode(string $ticketCode): JsonResponse
    {
        $customer = $this->customerRepository->findByProfileId((string) auth()->user()->id);
        $isCustomer = $customer !== null;

        $ticket = $this->service->showByCode($ticketCode, $isCustomer);

        if ($isCustomer && (int) $ticket->customer_id !== $customer->id) {
            throw new ForbiddenException('You do not have permission to access this ticket');
        }

        return ApiResponse::success(
            SupportTicketResponseDTO::fromModel($ticket)->toArray(),
            'Support ticket retrieved successfully'
        );
    }

    #[OA\Post(
        path: '/support-tickets',
        summary: 'Create support ticket',
        security: [['bearerAuth' => []]],
        tags: ['Support Tickets'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['subject', 'channel'],
                properties: [
                    new OA\Property(property: 'subject', type: 'string', example: 'Screen cracked on my laptop'),
                    new OA\Property(property: 'channel', type: 'string', enum: ['email', 'phone', 'chat', 'portal'], example: 'portal'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Support ticket created successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'subject' => 'required|string',
            'channel' => 'required|string|in:email,phone,chat,portal',
        ]);

        $customer = $this->customerRepository->findByProfileId((string) auth()->user()->id);

        if ($customer === null) {
            return ApiResponse::error('Only customers can create support tickets', 400, 'BAD_REQUEST');
        }

        $request->merge(['customer_id' => $customer->id]);

        $dto = CreateSupportTicketRequestDTO::fromRequest($request);
        $ticket = $this->service->create($dto);

        return ApiResponse::created(
            SupportTicketResponseDTO::fromModel($ticket)->toArray(),
            'Support ticket created successfully'
        );
    }

    #[OA\Put(
        path: '/support-tickets/{id}',
        summary: 'Update support ticket',
        security: [['bearerAuth' => []]],
        tags: ['Support Tickets'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'subject', type: 'string'),
                    new OA\Property(property: 'channel', type: 'string', enum: ['email', 'phone', 'chat', 'portal']),
                    new OA\Property(property: 'assigned_to', type: 'integer'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Support ticket updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Support ticket not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'subject' => 'nullable|string',
            'channel' => 'nullable|string|in:email,phone,chat,portal',
            'assigned_to' => 'nullable|integer|exists:employees,id',
        ]);

        $dto = UpdateSupportTicketRequestDTO::fromRequest($request);
        $ticket = $this->service->update($id, $dto);

        return ApiResponse::success(
            SupportTicketResponseDTO::fromModel($ticket)->toArray(),
            'Support ticket updated successfully'
        );
    }

    #[OA\Put(
        path: '/support-tickets/{id}/assign',
        summary: 'Assign support ticket to an agent',
        security: [['bearerAuth' => []]],
        tags: ['Support Tickets'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['assigned_to'],
                properties: [
                    new OA\Property(property: 'assigned_to', type: 'integer', example: 2),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Support ticket assigned successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Support ticket not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function assign(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'assigned_to' => 'required|integer|exists:employees,id',
        ]);

        $ticket = $this->service->assign($id, (int) $request->input('assigned_to'));

        return ApiResponse::success(
            SupportTicketResponseDTO::fromModel($ticket)->toArray(),
            'Support ticket assigned successfully'
        );
    }

    #[OA\Put(
        path: '/support-tickets/{id}/resolve',
        summary: 'Resolve support ticket',
        security: [['bearerAuth' => []]],
        tags: ['Support Tickets'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Support ticket resolved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Support ticket not found'),
        ]
    )]
    public function resolve(int $id): JsonResponse
    {
        $ticket = $this->service->resolve($id);

        return ApiResponse::success(
            SupportTicketResponseDTO::fromModel($ticket)->toArray(),
            'Support ticket resolved successfully'
        );
    }

    #[OA\Put(
        path: '/support-tickets/{id}/close',
        summary: 'Close support ticket',
        security: [['bearerAuth' => []]],
        tags: ['Support Tickets'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Support ticket closed successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Support ticket not found'),
        ]
    )]
    public function close(int $id): JsonResponse
    {
        $ticket = $this->service->close($id);

        return ApiResponse::success(
            SupportTicketResponseDTO::fromModel($ticket)->toArray(),
            'Support ticket closed successfully'
        );
    }

    #[OA\Put(
        path: '/support-tickets/{id}/reopen',
        summary: 'Reopen support ticket',
        security: [['bearerAuth' => []]],
        tags: ['Support Tickets'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Support ticket reopened successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Support ticket not found'),
        ]
    )]
    public function reopen(int $id): JsonResponse
    {
        $customer = $this->customerRepository->findByProfileId((string) auth()->user()->id);
        $isCustomer = $customer !== null;

        if ($isCustomer) {
            $ticket = $this->service->showByCode((string) $this->service->show($id)->ticket_code, true);

            if ((int) $ticket->customer_id !== $customer->id) {
                throw new ForbiddenException('You do not have permission to access this ticket');
            }
        }

        $ticket = $this->service->reopen($id, $isCustomer);

        return ApiResponse::success(
            SupportTicketResponseDTO::fromModel($ticket)->toArray(),
            'Support ticket reopened successfully'
        );
    }
}