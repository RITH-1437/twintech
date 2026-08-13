<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Payment\CreatePaymentRequestDTO;
use App\DTO\Response\Payment\PaymentResponseDTO;
use App\Services\PaymentService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Payments', description: 'Payment processing endpoints')]
class PaymentController extends ApiController
{
    public function __construct(
        private readonly PaymentService $service,
    ) {}

    #[OA\Get(
        path: '/payments',
        summary: 'List all payments',
        security: [['bearerAuth' => []]],
        tags: ['Payments'],
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['pending', 'settled', 'refunded', 'failed'])),
            new OA\Parameter(name: 'method', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['payway_card', 'khqr', 'aba_deeplink', 'bakong', 'card', 'cash'])),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Payments retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        if ($request->has('status')) {
            $payments = $this->service->filterByStatus($request->query('status'));
        } elseif ($request->has('method')) {
            $payments = $this->service->filterByMethod($request->query('method'));
        } else {
            $payments = $this->service->all();
        }

        $data = $payments->map(fn ($payment) => PaymentResponseDTO::fromModel($payment)->toArray());

        return ApiResponse::success($data, 'Payments retrieved successfully');
    }

    #[OA\Get(
        path: '/payments/order/{orderId}',
        summary: 'Get payments for an order',
        security: [['bearerAuth' => []]],
        tags: ['Payments'],
        parameters: [
            new OA\Parameter(name: 'orderId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Order payments retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function byOrder(int $orderId): JsonResponse
    {
        $payments = $this->service->getByOrder($orderId);

        $data = $payments->map(fn ($payment) => PaymentResponseDTO::fromModel($payment)->toArray());

        return ApiResponse::success($data, 'Order payments retrieved successfully');
    }

    #[OA\Get(
        path: '/payments/{id}',
        summary: 'Get payment details',
        security: [['bearerAuth' => []]],
        tags: ['Payments'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Payment retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Payment not found'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $payment = $this->service->show($id);

        return ApiResponse::success(
            PaymentResponseDTO::fromModel($payment)->toArray(),
            'Payment retrieved successfully'
        );
    }

    #[OA\Post(
        path: '/payments',
        summary: 'Create/initiate payment',
        security: [['bearerAuth' => []]],
        tags: ['Payments'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['order_id', 'amount', 'method'],
                properties: [
                    new OA\Property(property: 'order_id', type: 'integer', example: 1),
                    new OA\Property(property: 'customer_id', type: 'integer', example: 1),
                    new OA\Property(property: 'amount', type: 'number', format: 'float', example: 1299.00),
                    new OA\Property(property: 'method', type: 'string', enum: ['payway_card', 'khqr', 'aba_deeplink', 'bakong', 'card', 'cash'], example: 'aba_deeplink'),
                    new OA\Property(property: 'batch_id', type: 'integer', example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Payment created successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Order not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_id' => 'required|integer|exists:orders,id',
            'customer_id' => 'nullable|integer|exists:customers,id',
            'amount' => 'required|numeric|min:0.01',
            'method' => 'required|string|in:payway_card,khqr,aba_deeplink,bakong,card,cash',
            'batch_id' => 'nullable|integer|exists:payway_batches,id',
        ]);

        $dto = CreatePaymentRequestDTO::fromRequest($request);
        $payment = $this->service->create($dto);

        return ApiResponse::created(
            PaymentResponseDTO::fromModel($payment)->toArray(),
            'Payment created successfully'
        );
    }

    #[OA\Put(
        path: '/payments/{id}/confirm',
        summary: 'Confirm payment',
        security: [['bearerAuth' => []]],
        tags: ['Payments'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Payment confirmed successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Payment not found'),
            new OA\Response(response: 422, description: 'Payment cannot be confirmed'),
        ]
    )]
    public function confirm(int $id): JsonResponse
    {
        $payment = $this->service->confirm($id);

        return ApiResponse::success(
            PaymentResponseDTO::fromModel($payment)->toArray(),
            'Payment confirmed successfully'
        );
    }

    #[OA\Put(
        path: '/payments/{id}/refund',
        summary: 'Process refund',
        security: [['bearerAuth' => []]],
        tags: ['Payments'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Payment refunded successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Payment not found'),
            new OA\Response(response: 422, description: 'Payment cannot be refunded'),
        ]
    )]
    public function refund(int $id): JsonResponse
    {
        $payment = $this->service->refund($id);

        return ApiResponse::success(
            PaymentResponseDTO::fromModel($payment)->toArray(),
            'Payment refunded successfully'
        );
    }
}