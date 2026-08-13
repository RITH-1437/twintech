<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\PurchaseOrder\PurchaseOrderLineRequestDTO;
use App\DTO\Request\PurchaseOrder\PurchaseOrderRequestDTO;
use App\DTO\Request\PurchaseOrder\UpdatePurchaseOrderRequestDTO;
use App\DTO\Response\PurchaseOrder\PurchaseOrderLineResponseDTO;
use App\DTO\Response\PurchaseOrder\PurchaseOrderResponseDTO;
use App\Services\PurchaseOrderLineService;
use App\Services\PurchaseOrderService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Purchase Orders', description: 'Purchase order management endpoints')]
class PurchaseOrderController extends ApiController
{
    public function __construct(
        private readonly PurchaseOrderService $service,
        private readonly PurchaseOrderLineService $lineService,
    ) {}

    #[OA\Get(
        path: '/purchase-orders',
        summary: 'List all purchase orders',
        security: [['bearerAuth' => []]],
        tags: ['Purchase Orders'],
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['pending', 'approved', 'processing', 'completed', 'cancelled'])),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Purchase orders retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        if ($request->has('status')) {
            $pos = $this->service->byStatus($request->query('status'));
        } else {
            $pos = $this->service->all();
        }

        $data = $pos->map(fn ($po) => PurchaseOrderResponseDTO::fromModel($po)->toArray());

        return ApiResponse::success($data, 'Purchase orders retrieved successfully');
    }

    #[OA\Get(
        path: '/purchase-orders/{id}',
        summary: 'Get purchase order details',
        security: [['bearerAuth' => []]],
        tags: ['Purchase Orders'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Purchase order retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Purchase order not found'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $po = $this->service->show($id);

        return ApiResponse::success(
            PurchaseOrderResponseDTO::fromModel($po)->toArray(),
            'Purchase order retrieved successfully'
        );
    }

    #[OA\Post(
        path: '/purchase-orders',
        summary: 'Create new purchase order',
        security: [['bearerAuth' => []]],
        tags: ['Purchase Orders'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['supplier_id'],
                properties: [
                    new OA\Property(property: 'supplier_id', type: 'integer', example: 1),
                    new OA\Property(property: 'raised_by', type: 'integer', example: 1, description: 'Employee ID who raised the order'),
                    new OA\Property(property: 'eta', type: 'string', format: 'date', example: '2026-08-20'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Purchase order created successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'supplier_id' => 'required|integer|exists:suppliers,id',
            'raised_by' => 'nullable|integer|exists:employees,id',
            'eta' => 'nullable|date',
        ]);

        $dto = PurchaseOrderRequestDTO::fromRequest($request);
        $po = $this->service->create($dto);

        return ApiResponse::created(
            PurchaseOrderResponseDTO::fromModel($po)->toArray(),
            'Purchase order created successfully'
        );
    }

    #[OA\Put(
        path: '/purchase-orders/{id}',
        summary: 'Update purchase order',
        security: [['bearerAuth' => []]],
        tags: ['Purchase Orders'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'supplier_id', type: 'integer', example: 1),
                    new OA\Property(property: 'raised_by', type: 'integer', example: 1),
                    new OA\Property(property: 'eta', type: 'string', format: 'date', example: '2026-08-25'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Purchase order updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Purchase order not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'supplier_id' => 'sometimes|integer|exists:suppliers,id',
            'raised_by' => 'nullable|integer|exists:employees,id',
            'eta' => 'nullable|date',
        ]);

        $dto = UpdatePurchaseOrderRequestDTO::fromRequest($request);
        $po = $this->service->update($id, $dto);

        return ApiResponse::success(
            PurchaseOrderResponseDTO::fromModel($po)->toArray(),
            'Purchase order updated successfully'
        );
    }

    #[OA\Delete(
        path: '/purchase-orders/{id}',
        summary: 'Delete purchase order',
        security: [['bearerAuth' => []]],
        tags: ['Purchase Orders'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Purchase order deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Purchase order not found'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return ApiResponse::noContent('Purchase order deleted successfully');
    }

    #[OA\Put(
        path: '/purchase-orders/{id}/submit',
        summary: 'Submit purchase order for approval',
        security: [['bearerAuth' => []]],
        tags: ['Purchase Orders'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Purchase order submitted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Purchase order not found'),
        ]
    )]
    public function submit(int $id): JsonResponse
    {
        $po = $this->service->submit($id);

        return ApiResponse::success(
            PurchaseOrderResponseDTO::fromModel($po)->toArray(),
            'Purchase order submitted successfully'
        );
    }

    #[OA\Put(
        path: '/purchase-orders/{id}/approve',
        summary: 'Approve purchase order',
        security: [['bearerAuth' => []]],
        tags: ['Purchase Orders'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Purchase order approved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Purchase order not found'),
        ]
    )]
    public function approve(int $id): JsonResponse
    {
        $po = $this->service->approve($id);

        return ApiResponse::success(
            PurchaseOrderResponseDTO::fromModel($po)->toArray(),
            'Purchase order approved successfully'
        );
    }

    #[OA\Put(
        path: '/purchase-orders/{id}/receive',
        summary: 'Mark purchase order as received',
        security: [['bearerAuth' => []]],
        tags: ['Purchase Orders'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Purchase order marked as received'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Purchase order not found'),
        ]
    )]
    public function receive(int $id): JsonResponse
    {
        $po = $this->service->receive($id);

        return ApiResponse::success(
            PurchaseOrderResponseDTO::fromModel($po)->toArray(),
            'Purchase order marked as received'
        );
    }

    #[OA\Put(
        path: '/purchase-orders/{id}/complete',
        summary: 'Mark purchase order as completed',
        security: [['bearerAuth' => []]],
        tags: ['Purchase Orders'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Purchase order completed successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Purchase order not found'),
        ]
    )]
    public function complete(int $id): JsonResponse
    {
        $po = $this->service->complete($id);

        return ApiResponse::success(
            PurchaseOrderResponseDTO::fromModel($po)->toArray(),
            'Purchase order completed successfully'
        );
    }

    #[OA\Put(
        path: '/purchase-orders/{id}/cancel',
        summary: 'Cancel purchase order',
        security: [['bearerAuth' => []]],
        tags: ['Purchase Orders'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Purchase order cancelled successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Purchase order not found'),
        ]
    )]
    public function cancel(int $id): JsonResponse
    {
        $po = $this->service->cancel($id);

        return ApiResponse::success(
            PurchaseOrderResponseDTO::fromModel($po)->toArray(),
            'Purchase order cancelled successfully'
        );
    }

    #[OA\Get(
        path: '/purchase-orders/{id}/lines',
        summary: 'Get purchase order lines',
        security: [['bearerAuth' => []]],
        tags: ['Purchase Orders'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Purchase order lines retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Purchase order not found'),
        ]
    )]
    public function lines(int $id): JsonResponse
    {
        $lines = $this->lineService->forPurchaseOrder($id);

        $data = $lines->map(fn ($line) => PurchaseOrderLineResponseDTO::fromModel($line)->toArray());

        return ApiResponse::success($data, 'Purchase order lines retrieved successfully');
    }

    #[OA\Post(
        path: '/purchase-orders/{id}/lines',
        summary: 'Add line to purchase order',
        security: [['bearerAuth' => []]],
        tags: ['Purchase Orders'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['product_id', 'qty', 'unit_cost'],
                properties: [
                    new OA\Property(property: 'product_id', type: 'integer', example: 1),
                    new OA\Property(property: 'qty', type: 'integer', example: 10),
                    new OA\Property(property: 'unit_cost', type: 'number', format: 'float', example: 99.99),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Line added successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function addLine(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'qty' => 'required|integer|min:1',
            'unit_cost' => 'required|numeric|min:0',
        ]);

        $dto = PurchaseOrderLineRequestDTO::fromRequest($request);
        $line = $this->lineService->create($id, $dto);

        // Recalculate total
        $this->service->calculateTotal($id);

        return ApiResponse::created(
            PurchaseOrderLineResponseDTO::fromModel($line)->toArray(),
            'Line added successfully'
        );
    }

    #[OA\Put(
        path: '/purchase-order-lines/{lineId}',
        summary: 'Update purchase order line',
        security: [['bearerAuth' => []]],
        tags: ['Purchase Orders'],
        parameters: [
            new OA\Parameter(name: 'lineId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'product_id', type: 'integer', example: 1),
                    new OA\Property(property: 'qty', type: 'integer', example: 15),
                    new OA\Property(property: 'unit_cost', type: 'number', format: 'float', example: 89.99),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Line updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Line not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function updateLine(Request $request, int $lineId): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'qty' => 'required|integer|min:1',
            'unit_cost' => 'required|numeric|min:0',
        ]);

        $dto = PurchaseOrderLineRequestDTO::fromRequest($request);
        $line = $this->lineService->update($lineId, $dto);

        // Recalculate total
        $this->service->calculateTotal($line->purchase_order_id);

        return ApiResponse::success(
            PurchaseOrderLineResponseDTO::fromModel($line)->toArray(),
            'Line updated successfully'
        );
    }

    #[OA\Delete(
        path: '/purchase-order-lines/{lineId}',
        summary: 'Delete purchase order line',
        security: [['bearerAuth' => []]],
        tags: ['Purchase Orders'],
        parameters: [
            new OA\Parameter(name: 'lineId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Line deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Line not found'),
        ]
    )]
    public function deleteLine(int $lineId): JsonResponse
    {
        $line = $this->lineService->show($lineId);
        $poId = $line->purchase_order_id;

        $this->lineService->delete($lineId);

        // Recalculate total
        $this->service->calculateTotal($poId);

        return ApiResponse::noContent('Line deleted successfully');
    }
}
