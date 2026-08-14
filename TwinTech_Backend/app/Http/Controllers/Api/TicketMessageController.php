<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\TicketMessage\CreateTicketMessageRequestDTO;
use App\DTO\Request\TicketMessage\UpdateTicketMessageRequestDTO;
use App\DTO\Response\TicketMessage\TicketMessageResponseDTO;
use App\Enums\UserRole;
use App\Exceptions\ForbiddenException;
use App\Repositories\Contracts\CustomerRepositoryContract;
use App\Services\TicketMessageService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Ticket Messages', description: 'Ticket message endpoints')]
class TicketMessageController extends ApiController
{
    public function __construct(
        private readonly TicketMessageService $service,
        private readonly CustomerRepositoryContract $customerRepository,
    ) {}

    #[OA\Get(
        path: '/support-tickets/{ticketId}/messages',
        summary: 'List messages for a ticket',
        security: [['bearerAuth' => []]],
        tags: ['Ticket Messages'],
        parameters: [
            new OA\Parameter(name: 'ticketId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Ticket messages retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Support ticket not found'),
        ]
    )]
    public function index(Request $request, int $ticketId): JsonResponse
    {
        $customer = $this->customerRepository->findByProfileId((string) auth()->user()->id);
        $isCustomer = $customer !== null;

        if ($isCustomer && ! $this->service->ticketBelongsToCustomer($ticketId, $customer->id)) {
            throw new ForbiddenException('You do not have permission to access this ticket');
        }

        $messages = $this->service->listForTicket($ticketId, $isCustomer);

        $data = $messages->map(fn ($m) => TicketMessageResponseDTO::fromModel($m)->toArray());

        return ApiResponse::success($data, 'Ticket messages retrieved successfully');
    }

    #[OA\Post(
        path: '/support-tickets/{ticketId}/messages',
        summary: 'Add a message to a ticket',
        security: [['bearerAuth' => []]],
        tags: ['Ticket Messages'],
        parameters: [
            new OA\Parameter(name: 'ticketId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['body'],
                properties: [
                    new OA\Property(property: 'body', type: 'string', example: 'I need help with my order'),
                    new OA\Property(property: 'is_internal', type: 'boolean', description: 'Staff only'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Ticket message added successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Support ticket not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request, int $ticketId): JsonResponse
    {
        $validated = $request->validate([
            'body' => 'required|string',
            'is_internal' => 'nullable|boolean',
        ]);

        $customer = $this->customerRepository->findByProfileId((string) auth()->user()->id);
        $isCustomer = $customer !== null;

        if ($isCustomer) {
            if (! $this->service->ticketBelongsToCustomer($ticketId, $customer->id)) {
                throw new ForbiddenException('You do not have permission to access this ticket');
            }

            $authorId = (int) $customer->profile_id;
            $isInternal = false;
        } else {
            $authorId = (int) auth()->user()->id;
            $isInternal = (bool) $request->input('is_internal', false);
        }

        $dto = CreateTicketMessageRequestDTO::fromRequest($request, $ticketId, $authorId, $isInternal, ! $isCustomer);
        $message = $this->service->create($dto);

        return ApiResponse::created(
            TicketMessageResponseDTO::fromModel($message)->toArray(),
            'Ticket message added successfully'
        );
    }

    #[OA\Put(
        path: '/ticket-messages/{id}',
        summary: 'Update a ticket message',
        security: [['bearerAuth' => []]],
        tags: ['Ticket Messages'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'body', type: 'string'),
                    new OA\Property(property: 'is_internal', type: 'boolean'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Ticket message updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Only the author can update this message'),
            new OA\Response(response: 404, description: 'Ticket message not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'body' => 'nullable|string',
            'is_internal' => 'nullable|boolean',
        ]);

        $message = $this->service->show($id);

        if ((int) $message->author_id !== (int) auth()->user()->id) {
            throw new ForbiddenException('Only the author can update this message');
        }

        $dto = UpdateTicketMessageRequestDTO::fromRequest($request);
        $message = $this->service->update($id, $dto);

        return ApiResponse::success(
            TicketMessageResponseDTO::fromModel($message)->toArray(),
            'Ticket message updated successfully'
        );
    }

    #[OA\Delete(
        path: '/ticket-messages/{id}',
        summary: 'Delete a ticket message',
        security: [['bearerAuth' => []]],
        tags: ['Ticket Messages'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Ticket message deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Only the author or an admin can delete this message'),
            new OA\Response(response: 404, description: 'Ticket message not found'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $message = $this->service->show($id);

        $isAuthor = (int) $message->author_id === (int) auth()->user()->id;
        $isAdmin = $this->userHasRole(['manager', 'owner']);

        if (! $isAuthor && ! $isAdmin) {
            throw new ForbiddenException('Only the author or an admin can delete this message');
        }

        $this->service->destroy($id);

        return ApiResponse::success(null, 'Ticket message deleted successfully');
    }

    protected function userHasRole(array $roles): bool
    {
        $userRoles = auth()->user()->roles()
            ->pluck('role')
            ->map(fn ($role) => $role instanceof UserRole ? $role->value : $role)
            ->all();

        return collect($userRoles)->contains(fn (string $role) => in_array($role, $roles, true));
    }
}