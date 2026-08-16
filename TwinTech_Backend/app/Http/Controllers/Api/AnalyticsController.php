<?php

namespace App\Http\Controllers\Api;

use App\Services\AnalyticsService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Analytics', description: 'Dashboard analytics endpoints')]
class AnalyticsController extends ApiController
{
    public function __construct(
        private readonly AnalyticsService $service,
    ) {}

    #[OA\Get(
        path: '/analytics/summary',
        summary: 'Get dashboard analytics summary',
        security: [['bearerAuth' => []]],
        tags: ['Analytics'],
        responses: [
            new OA\Response(response: 200, description: 'Analytics summary retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function summary(): JsonResponse
    {
        return ApiResponse::success($this->service->summary(), 'Analytics summary retrieved successfully');
    }
}