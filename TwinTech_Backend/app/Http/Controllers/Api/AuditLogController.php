<?php

namespace App\Http\Controllers\Api;

use App\DTO\Response\AuditLog\AuditLogResponseDTO;
use App\Services\AuditLogService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Audit Logs', description: 'Audit log and activity tracking endpoints')]
class AuditLogController extends ApiController
{
    public function __construct(
        private readonly AuditLogService $service,
    ) {}

    #[OA\Get(
        path: '/audit-logs',
        summary: 'List audit logs',
        security: [['bearerAuth' => []]],
        tags: ['Audit Logs'],
        parameters: [
            new OA\Parameter(name: 'actor_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'action', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'entity_type', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'entity_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'severity', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'date_from', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'date_to', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Audit logs retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'actor_id',
            'action',
            'entity_type',
            'entity_id',
            'severity',
            'date_from',
            'date_to',
        ]);

        $logs = $this->service->all($filters);

        $data = $logs->map(fn ($l) => AuditLogResponseDTO::fromModel($l)->toArray());

        return ApiResponse::success($data, 'Audit logs retrieved successfully');
    }

    #[OA\Get(
        path: '/audit-logs/{id}',
        summary: 'Get audit log details',
        security: [['bearerAuth' => []]],
        tags: ['Audit Logs'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Audit log retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Audit log not found'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $log = $this->service->show($id);

        $data = AuditLogResponseDTO::fromModel($log)->toArray();

        return ApiResponse::success($data, 'Audit log retrieved successfully');
    }

    #[OA\Get(
        path: '/audit-logs/user/{userId}',
        summary: 'Get user activity logs',
        security: [['bearerAuth' => []]],
        tags: ['Audit Logs'],
        parameters: [
            new OA\Parameter(name: 'userId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'User activity retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function getUserActivity(int $userId): JsonResponse
    {
        $logs = $this->service->getUserActivity($userId);

        $data = $logs->map(fn ($l) => AuditLogResponseDTO::fromModel($l)->toArray());

        return ApiResponse::success($data, 'User activity retrieved successfully');
    }

    #[OA\Get(
        path: '/audit-logs/entity/{type}/{id}',
        summary: 'Get entity history logs',
        security: [['bearerAuth' => []]],
        tags: ['Audit Logs'],
        parameters: [
            new OA\Parameter(name: 'type', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Entity history retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function getEntityHistory(string $type, int $id): JsonResponse
    {
        $logs = $this->service->getEntityHistory($type, $id);

        $data = $logs->map(fn ($l) => AuditLogResponseDTO::fromModel($l)->toArray());

        return ApiResponse::success($data, 'Entity history retrieved successfully');
    }
}
