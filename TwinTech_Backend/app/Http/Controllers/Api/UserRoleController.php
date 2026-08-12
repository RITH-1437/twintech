<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\User\AssignRoleRequestDTO;
use App\DTO\Response\User\UserRoleResponseDTO;
use App\Enums\UserRole;
use App\Http\Requests\User\AssignRoleRequest;
use App\Services\UserRoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class UserRoleController extends ApiController
{
    public function __construct(
        protected UserRoleService $userRoleService,
    ) {}

    #[OA\Get(
        path: '/user-roles',
        summary: 'List all user roles (Owner or Manager only)',
        tags: ['User Roles'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 20)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'User roles retrieved successfully', content: new OA\JsonContent(ref: '#/components/schemas/UserRolePaginatedResponse')),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden - Owner/Manager role required'),
        ],
    )]
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->integer('per_page', 20);
        $paginator = $this->userRoleService->paginate($perPage);

        $data = $paginator->getCollection()
            ->map(fn ($userRole) => UserRoleResponseDTO::fromUserRole($userRole))
            ->values();

        return $this->paginated($paginator, $data, 'User roles retrieved successfully');
    }

    #[OA\Get(
        path: '/users/{userId}/roles',
        summary: 'Get roles of a specific user (Owner or Manager only)',
        tags: ['User Roles'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'userId', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'), example: '550e8400-e29b-41d4-a716-446655440000'),
        ],
        responses: [
            new OA\Response(response: 200, description: 'User roles retrieved successfully', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/UserRole'))),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden - Owner/Manager role required'),
            new OA\Response(response: 404, description: 'User not found'),
        ],
    )]
    public function rolesOfUser(string $userId): JsonResponse
    {
        $roles = $this->userRoleService->rolesOfUser($userId);

        $data = $roles->map(fn ($userRole) => UserRoleResponseDTO::fromUserRole($userRole))->values();

        return $this->success($data, 'User roles retrieved successfully');
    }

    #[OA\Post(
        path: '/users/{userId}/roles',
        summary: 'Assign a role to a user (Owner or Manager only)',
        tags: ['User Roles'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'userId', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'), example: '550e8400-e29b-41d4-a716-446655440000'),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['role'],
                properties: [
                    new OA\Property(property: 'role', type: 'string', enum: ['owner', 'manager', 'technician', 'cashier', 'customer'], example: 'manager'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Role assigned successfully', content: new OA\JsonContent(ref: '#/components/schemas/UserRole')),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden - Owner/Manager role required'),
            new OA\Response(response: 404, description: 'User not found'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function assign(string $userId, AssignRoleRequest $request): JsonResponse
    {
        $userRole = $this->userRoleService->assign($userId, AssignRoleRequestDTO::fromRequest($request));

        return $this->created(UserRoleResponseDTO::fromUserRole($userRole), 'Role assigned successfully');
    }

    #[OA\Delete(
        path: '/user-roles/{id}',
        summary: 'Remove a role assignment (Owner or Manager only)',
        tags: ['User Roles'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'), example: '550e8400-e29b-41d4-a716-446655440000'),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Role removed successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden - Owner/Manager role required'),
            new OA\Response(response: 404, description: 'User role not found'),
        ],
    )]
    public function destroy(string $id): JsonResponse
    {
        $this->userRoleService->remove($id);

        return $this->noContent('Role removed successfully');
    }

    #[OA\Get(
        path: '/roles/available',
        summary: 'List all available roles (Owner or Manager only)',
        tags: ['User Roles'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Available roles retrieved successfully', content: new OA\JsonContent(type: 'array', items: new OA\Items(type: 'string'))),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden - Owner/Manager role required'),
        ],
    )]
    public function available(): JsonResponse
    {
        return $this->success(UserRole::values(), 'Available roles retrieved successfully');
    }
}
