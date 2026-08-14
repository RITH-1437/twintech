<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Invoice\CreateInvoiceRequestDTO;
use App\DTO\Request\Invoice\UpdateInvoiceRequestDTO;
use App\DTO\Response\Invoice\InvoiceResponseDTO;
use App\Services\InvoiceService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

#[OA\Tag(name: 'Invoices', description: 'Invoice management endpoints')]
class InvoiceController extends ApiController
{
    public function __construct(
        private readonly InvoiceService $service,
    ) {}

    #[OA\Get(
        path: '/invoices',
        summary: 'List all invoices',
        security: [['bearerAuth' => []]],
        tags: ['Invoices'],
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['pending', 'paid', 'refunded', 'void'])),
            new OA\Parameter(name: 'customer_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'order_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Invoices retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        if ($request->has('status')) {
            $invoices = $this->service->byStatus($request->query('status'));
        } elseif ($request->has('customer_id')) {
            $invoices = $this->service->byCustomer((int) $request->query('customer_id'));
        } elseif ($request->has('order_id')) {
            $invoices = $this->service->byOrder((int) $request->query('order_id'));
        } else {
            $invoices = $this->service->all();
        }

        $data = $invoices->map(fn ($invoice) => InvoiceResponseDTO::fromModel($invoice)->toArray());

        return ApiResponse::success($data, 'Invoices retrieved successfully');
    }

    #[OA\Get(
        path: '/invoices/{id}',
        summary: 'Get invoice details',
        security: [['bearerAuth' => []]],
        tags: ['Invoices'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Invoice retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Invoice not found'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $invoice = $this->service->show($id);

        return ApiResponse::success(
            InvoiceResponseDTO::fromModel($invoice)->toArray(),
            'Invoice retrieved successfully'
        );
    }

    #[OA\Post(
        path: '/invoices',
        summary: 'Generate invoice',
        security: [['bearerAuth' => []]],
        tags: ['Invoices'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['customer_id', 'amount'],
                properties: [
                    new OA\Property(property: 'order_id', type: 'integer', example: 1, description: 'Source order (required if no repair_job_id)'),
                    new OA\Property(property: 'repair_job_id', type: 'integer', example: 1, description: 'Source repair job (required if no order_id)'),
                    new OA\Property(property: 'customer_id', type: 'integer', example: 1),
                    new OA\Property(property: 'amount', type: 'number', format: 'float', example: 1100.00),
                    new OA\Property(property: 'due_at', type: 'string', format: 'date-time', example: '2026-09-01T00:00:00Z'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Invoice created successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Customer or order not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_id' => 'required_without:repair_job_id|nullable|integer|exists:orders,id',
            'repair_job_id' => 'required_without:order_id|nullable|integer|exists:repair_jobs,id',
            'customer_id' => 'required|integer|exists:customers,id',
            'amount' => 'required|numeric|min:0.01',
            'due_at' => 'nullable|date',
        ]);

        $dto = CreateInvoiceRequestDTO::fromRequest($request);
        $invoice = $this->service->create($dto);

        return ApiResponse::created(
            InvoiceResponseDTO::fromModel($invoice)->toArray(),
            'Invoice created successfully'
        );
    }

    #[OA\Put(
        path: '/invoices/{id}',
        summary: 'Update invoice',
        security: [['bearerAuth' => []]],
        tags: ['Invoices'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'order_id', type: 'integer', example: 1),
                    new OA\Property(property: 'repair_job_id', type: 'integer', example: 1),
                    new OA\Property(property: 'customer_id', type: 'integer', example: 1),
                    new OA\Property(property: 'amount', type: 'number', format: 'float', example: 1200.00),
                    new OA\Property(property: 'due_at', type: 'string', format: 'date-time'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Invoice updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Invoice not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'order_id' => 'nullable|integer|exists:orders,id',
            'repair_job_id' => 'nullable|integer|exists:repair_jobs,id',
            'customer_id' => 'nullable|integer|exists:customers,id',
            'amount' => 'nullable|numeric|min:0.01',
            'due_at' => 'nullable|date',
        ]);

        $dto = UpdateInvoiceRequestDTO::fromRequest($request);
        $invoice = $this->service->update($id, $dto);

        return ApiResponse::success(
            InvoiceResponseDTO::fromModel($invoice)->toArray(),
            'Invoice updated successfully'
        );
    }

    #[OA\Put(
        path: '/invoices/{id}/mark-paid',
        summary: 'Mark invoice as paid',
        security: [['bearerAuth' => []]],
        tags: ['Invoices'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Invoice marked as paid'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Invoice not found'),
            new OA\Response(response: 422, description: 'Invoice cannot be marked as paid'),
        ]
    )]
    public function markPaid(int $id): JsonResponse
    {
        $invoice = $this->service->markPaid($id);

        return ApiResponse::success(
            InvoiceResponseDTO::fromModel($invoice)->toArray(),
            'Invoice marked as paid successfully'
        );
    }

    #[OA\Put(
        path: '/invoices/{id}/void',
        summary: 'Void invoice',
        security: [['bearerAuth' => []]],
        tags: ['Invoices'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Invoice voided successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Invoice not found'),
            new OA\Response(response: 422, description: 'Invoice cannot be voided'),
        ]
    )]
    public function void(int $id): JsonResponse
    {
        $invoice = $this->service->void($id);

        return ApiResponse::success(
            InvoiceResponseDTO::fromModel($invoice)->toArray(),
            'Invoice voided successfully'
        );
    }

    #[OA\Get(
        path: '/invoices/{id}/pdf',
        summary: 'Download invoice PDF',
        security: [['bearerAuth' => []]],
        tags: ['Invoices'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'PDF file'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Invoice not found'),
        ]
    )]
    public function pdf(int $id): BinaryFileResponse
    {
        $path = $this->service->generatePdf($id);

        return response()->download(
            Storage::disk('public')->path($path),
            basename($path),
            ['Content-Type' => 'application/pdf']
        );
    }

    #[OA\Post(
        path: '/invoices/{id}/send-email',
        summary: 'Email invoice',
        security: [['bearerAuth' => []]],
        tags: ['Invoices'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'to', type: 'string', format: 'email', example: 'customer@example.com'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Invoice emailed successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Invoice not found'),
            new OA\Response(response: 422, description: 'No email address available'),
        ]
    )]
    public function sendEmail(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'to' => 'nullable|email',
        ]);

        $invoice = $this->service->sendEmail($id, $request->input('to'));

        return ApiResponse::success(
            InvoiceResponseDTO::fromModel($invoice)->toArray(),
            'Invoice emailed successfully'
        );
    }
}
