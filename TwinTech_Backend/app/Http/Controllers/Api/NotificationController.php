<?php

namespace App\Http\Controllers\Api;

use App\DTO\Response\Notification\NotificationResponseDTO;
use App\Services\NotificationService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Notifications', description: 'User notification endpoints')]
class NotificationController extends ApiController
{
    public function __construct(
        private readonly NotificationService $service,
    ) {}

    #[OA\Get(
        path: '/notifications/me',
        summary: 'Get my notifications',
        security: [['bearerAuth' => []]],
        tags: ['Notifications'],
        responses: [
            new OA\Response(response: 200, description: 'Notifications retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function me(): JsonResponse
    {
        $notifications = $this->service->getUserNotifications((int) auth()->user()->id);

        $data = $notifications->map(fn ($n) => NotificationResponseDTO::fromModel($n)->toArray());

        return ApiResponse::success($data, 'Notifications retrieved successfully');
    }

    #[OA\Get(
        path: '/notifications/unread',
        summary: 'Get unread notifications',
        security: [['bearerAuth' => []]],
        tags: ['Notifications'],
        responses: [
            new OA\Response(response: 200, description: 'Unread notifications retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function unread(): JsonResponse
    {
        $notifications = $this->service->getUnread((int) auth()->user()->id);

        $data = $notifications->map(fn ($n) => NotificationResponseDTO::fromModel($n)->toArray());

        return ApiResponse::success($data, 'Unread notifications retrieved successfully');
    }

    #[OA\Put(
        path: '/notifications/{id}/read',
        summary: 'Mark a notification as read',
        security: [['bearerAuth' => []]],
        tags: ['Notifications'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Notification marked as read'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Notification not found'),
        ]
    )]
    public function markAsRead(int $id): JsonResponse
    {
        $notification = $this->service->markAsRead($id, (int) auth()->user()->id);

        return ApiResponse::success(
            NotificationResponseDTO::fromModel($notification)->toArray(),
            'Notification marked as read'
        );
    }

    #[OA\Put(
        path: '/notifications/read-all',
        summary: 'Mark all notifications as read',
        security: [['bearerAuth' => []]],
        tags: ['Notifications'],
        responses: [
            new OA\Response(response: 200, description: 'All notifications marked as read'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function readAll(): JsonResponse
    {
        $count = $this->service->markAllAsRead((int) auth()->user()->id);

        return ApiResponse::success(['marked_as_read' => $count], 'All notifications marked as read');
    }

    #[OA\Delete(
        path: '/notifications/{id}',
        summary: 'Delete a notification',
        security: [['bearerAuth' => []]],
        tags: ['Notifications'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Notification deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Notification not found'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->service->destroy($id, (int) auth()->user()->id);

        return ApiResponse::success(null, 'Notification deleted successfully');
    }

    #[OA\Delete(
        path: '/notifications/clear',
        summary: 'Clear all notifications',
        security: [['bearerAuth' => []]],
        tags: ['Notifications'],
        responses: [
            new OA\Response(response: 200, description: 'All notifications cleared'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function clear(): JsonResponse
    {
        $count = $this->service->clear((int) auth()->user()->id);

        return ApiResponse::success(['deleted' => $count], 'All notifications cleared');
    }
}