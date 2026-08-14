<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Invoice\CreateInvoiceLineRequestDTO;
use App\DTO\Request\Invoice\UpdateInvoiceLineRequestDTO;
use App\DTO\Response\Invoice\InvoiceLineResponseDTO;
use App\Services\InvoiceLineService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Invoice Lines', description: 'Invoice line item endpoints')]
class InvoiceLineController extends ApiController
{
    public function __construct(
        private readonly InvoiceLineService $service,
    ) {}

    #[OA\Get(
        path: '/invoices/{invoiceId}/lines',
        summary: 'List invoice lines',
        security: [['bearerAuth' => []]],
        tags: ['Invoice Lines'],
        parameters: [
            new OA\Parameter(name: 'invoiceId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Invoice lines retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Invoice not found'),
        ]
    )]
    public function index(int $invoiceId): JsonResponse
    {
        $lines = $this->service->forInvoice($invoiceId);

        $data = $lines->map(fn ($line) => InvoiceLineResponseDTO::fromModel($line)->toArray());

        return ApiResponse::success($data, 'Invoice lines retrieved successfully');
    }

    #[OA\Post(
        path: '/invoices/{invoiceId}/lines',
        summary: 'Add line item to invoice',
        security: [['bearerAuth' => []]],
        tags: ['Invoice Lines'],
        parameters: [
            new OA\Parameter(name: 'invoiceId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['description', 'qty', 'unit_price'],
                properties: [
                    new OA\Property(property: 'description', type: 'string', example: 'Product repair service'),
                    new OA\Property(property: 'qty', type: 'integer', example: 1),
                    new OA\Property(property: 'unit_price', type: 'number', format: 'float', example: 550.00),
                    new OA\Property(property: 'tax_rate', type: 'number', format: 'float', example: 10),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Line added successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Invoice not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request, int $invoiceId): JsonResponse
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'qty' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        $dto = CreateInvoiceLineRequestDTO::fromRequest($request);
        $line = $this->service->create($invoiceId, $dto);

        return ApiResponse::created(
            InvoiceLineResponseDTO::fromModel($line)->toArray(),
            'Line added successfully'
        );
    }

    #[OA\Put(
        path: '/invoice-lines/{id}',
        summary: 'Update invoice line',
        security: [['bearerAuth' => []]],
        tags: ['Invoice Lines'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'description', type: 'string', example: 'Product repair service'),
                    new OA\Property(property: 'qty', type: 'integer', example: 2),
                    new OA\Property(property: 'unit_price', type: 'number', format: 'float', example: 500.00),
                    new OA\Property(property: 'tax_rate', type: 'number', format: 'float', example: 10),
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
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'description' => 'sometimes|string|max:255',
            'qty' => 'sometimes|integer|min:1',
            'unit_price' => 'sometimes|numeric|min:0',
            'tax_rate' => 'sometimes|numeric|min:0|max:100',
        ]);

        $dto = UpdateInvoiceLineRequestDTO::fromRequest($request);
        $line = $this->service->update($id, $dto);

        return ApiResponse::success(
            InvoiceLineResponseDTO::fromModel($line)->toArray(),
            'Line updated successfully'
        );
    }

    #[OA\Delete(
        path: '/invoice-lines/{id}',
        summary: 'Delete invoice line',
        security: [['bearerAuth' => []]],
        tags: ['Invoice Lines'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Line deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Line not found'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return ApiResponse::noContent('Line deleted successfully');
    }
}
