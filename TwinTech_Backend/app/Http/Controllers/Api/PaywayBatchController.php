<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Payment\SettlePaywayBatchRequestDTO;
use App\DTO\Response\Payment\PaywayBatchResponseDTO;
use App\DTO\Response\Payment\PaymentResponseDTO;
use App\Services\PaywayBatchService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'PayWay Batches', description: 'PayWay settlement batch management endpoints')]
class PaywayBatchController extends ApiController
{
    public function __construct(
        private readonly PaywayBatchService $service,
    ) {}

    #[OA\Get(
        path: '/payway/batches',
        summary: 'List PayWay batches',
        security: [['bearerAuth' => []]],
        tags: ['PayWay Batches'],
        responses: [
            new OA\Response(response: 200, description: 'Batches retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(): JsonResponse
    {
        $batches = $this->service->all();

        $data = $batches->map(fn ($batch) => PaywayBatchResponseDTO::fromModel($batch)->toArray());

        return ApiResponse::success($data, 'Batches retrieved successfully');
    }

    #[OA\Get(
        path: '/payway/batches/{id}',
        summary: 'Get batch details',
        security: [['bearerAuth' => []]],
        tags: ['PayWay Batches'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Batch retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Batch not found'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $batch = $this->service->show($id);

        return ApiResponse::success(
            PaywayBatchResponseDTO::fromModel($batch)->toArray(),
            'Batch retrieved successfully'
        );
    }

    #[OA\Get(
        path: '/payway/batches/{id}/transactions',
        summary: 'List batch transactions',
        security: [['bearerAuth' => []]],
        tags: ['PayWay Batches'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Batch transactions retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Batch not found'),
        ]
    )]
    public function transactions(int $id): JsonResponse
    {
        $payments = $this->service->transactions($id);

        $data = $payments->map(fn ($payment) => PaymentResponseDTO::fromModel($payment)->toArray());

        return ApiResponse::success($data, 'Batch transactions retrieved successfully');
    }

    #[OA\Post(
        path: '/payway/batches/settle',
        summary: 'Settle a batch from settled payments',
        security: [['bearerAuth' => []]],
        tags: ['PayWay Batches'],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'posted_payout', type: 'number', format: 'float', example: 1250.00),
                    new OA\Property(property: 'reconciled_by', type: 'integer', example: 2),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Batch settled successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'No settled payments available'),
        ]
    )]
    public function settle(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'posted_payout' => 'nullable|numeric|min:0',
            'reconciled_by' => 'nullable|integer|exists:employees,id',
        ]);

        $dto = SettlePaywayBatchRequestDTO::fromRequest($request);
        $batch = $this->service->settle($dto);

        return ApiResponse::created(
            PaywayBatchResponseDTO::fromModel($batch)->toArray(),
            'Batch settled successfully'
        );
    }
}