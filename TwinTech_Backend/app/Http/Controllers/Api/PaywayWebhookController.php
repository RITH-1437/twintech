<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Payment\ProcessWebhookRequestDTO;
use App\DTO\Response\Payment\PaywayWebhookResponseDTO;
use App\Services\PaywayWebhookService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'PayWay Webhooks', description: 'PayWay webhook endpoints')]
class PaywayWebhookController extends ApiController
{
    public function __construct(
        private readonly PaywayWebhookService $service,
    ) {}

    #[OA\Post(
        path: '/payway/webhooks',
        summary: 'Handle PayWay webhook (public)',
        tags: ['PayWay Webhooks'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'event_id', type: 'string', example: 'evt_abc123'),
                    new OA\Property(property: 'event_type', type: 'string', enum: ['transaction.settled', 'transaction.pending', 'transaction.refunded', 'transaction.failed'], example: 'transaction.settled'),
                    new OA\Property(property: 'data', type: 'object', example: ['tran_id' => 'TXN-ABC', 'amount' => 1299.00]),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Webhook processed successfully'),
            new OA\Response(response: 500, description: 'Webhook processing failed'),
        ]
    )]
    public function handle(Request $request): JsonResponse
    {
        $dto = ProcessWebhookRequestDTO::fromRequest($request);
        $webhook = $this->service->process($dto);

        return ApiResponse::success(
            PaywayWebhookResponseDTO::fromModel($webhook)->toArray(),
            'Webhook processed successfully'
        );
    }

    #[OA\Get(
        path: '/payway/webhooks',
        summary: 'List webhooks',
        security: [['bearerAuth' => []]],
        tags: ['PayWay Webhooks'],
        responses: [
            new OA\Response(response: 200, description: 'Webhooks retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(): JsonResponse
    {
        $webhooks = $this->service->all();

        $data = $webhooks->map(fn ($webhook) => PaywayWebhookResponseDTO::fromModel($webhook)->toArray());

        return ApiResponse::success($data, 'Webhooks retrieved successfully');
    }

    #[OA\Get(
        path: '/payway/webhooks/{id}',
        summary: 'Get webhook details',
        security: [['bearerAuth' => []]],
        tags: ['PayWay Webhooks'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Webhook retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Webhook not found'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $webhook = $this->service->show($id);

        return ApiResponse::success(
            PaywayWebhookResponseDTO::fromModel($webhook)->toArray(),
            'Webhook retrieved successfully'
        );
    }

    #[OA\Post(
        path: '/payway/webhooks/{id}/retry',
        summary: 'Retry processing a webhook',
        security: [['bearerAuth' => []]],
        tags: ['PayWay Webhooks'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Webhook retried successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Webhook not found'),
            new OA\Response(response: 422, description: 'Payment not found'),
        ]
    )]
    public function retry(int $id): JsonResponse
    {
        $webhook = $this->service->retry($id);

        return ApiResponse::success(
            PaywayWebhookResponseDTO::fromModel($webhook)->toArray(),
            'Webhook retried successfully'
        );
    }
}