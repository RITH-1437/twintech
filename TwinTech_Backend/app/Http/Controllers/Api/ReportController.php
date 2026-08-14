<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Report\CreateReportRequestDTO;
use App\DTO\Response\Report\ReportResponseDTO;
use App\Services\ReportService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Reports', description: 'Analytics and reporting endpoints')]
class ReportController extends ApiController
{
    public function __construct(
        private readonly ReportService $service,
    ) {}

    #[OA\Get(
        path: '/reports',
        summary: 'List reports',
        security: [['bearerAuth' => []]],
        tags: ['Reports'],
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'format', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'scope', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'requested_by', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'date_from', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'date_to', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Reports retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'status',
            'format',
            'scope',
            'requested_by',
            'date_from',
            'date_to',
        ]);

        $reports = $this->service->all($filters);

        $data = $reports->map(fn ($r) => ReportResponseDTO::fromModel($r)->toArray());

        return ApiResponse::success($data, 'Reports retrieved successfully');
    }

    #[OA\Get(
        path: '/reports/{reportCode}',
        summary: 'Get report by code',
        security: [['bearerAuth' => []]],
        tags: ['Reports'],
        parameters: [
            new OA\Parameter(name: 'reportCode', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Report retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Report not found'),
        ]
    )]
    public function showByCode(string $reportCode): JsonResponse
    {
        $report = $this->service->showByReportCode($reportCode);

        $data = ReportResponseDTO::fromModel($report)->toArray();

        return ApiResponse::success($data, 'Report retrieved successfully');
    }

    #[OA\Post(
        path: '/reports',
        summary: 'Generate new report',
        security: [['bearerAuth' => []]],
        tags: ['Reports'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'format'],
                properties: [
                    new OA\Property(property: 'name', type: 'string'),
                    new OA\Property(property: 'format', type: 'string', enum: ['pdf', 'excel', 'csv']),
                    new OA\Property(property: 'scope', type: 'string'),
                    new OA\Property(property: 'period', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Report generation initiated'),
            new OA\Response(response: 400, description: 'Validation error'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $dto = CreateReportRequestDTO::fromRequest($request);

        $report = $this->service->create($dto, (int) auth()->user()->id);

        $data = ReportResponseDTO::fromModel($report)->toArray();

        return ApiResponse::success($data, 'Report generation initiated', 201);
    }

    #[OA\Get(
        path: '/reports/{id}/download',
        summary: 'Download report file',
        security: [['bearerAuth' => []]],
        tags: ['Reports'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Report file URL returned'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Report not found'),
        ]
    )]
    public function download(int $id): JsonResponse
    {
        $report = $this->service->show($id);

        if (! $report->hasFile()) {
            return ApiResponse::error('Report file not ready yet', 400);
        }

        return ApiResponse::success([
            'file_url' => $report->file_url,
            'report_code' => $report->report_code,
            'name' => $report->name,
            'format' => $report->format,
        ], 'Report download URL retrieved');
    }

    #[OA\Delete(
        path: '/reports/{id}',
        summary: 'Delete report',
        security: [['bearerAuth' => []]],
        tags: ['Reports'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Report deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Report not found'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->service->destroy($id);

        return ApiResponse::success(null, 'Report deleted successfully');
    }

    #[OA\Get(
        path: '/reports/types',
        summary: 'List available report types',
        security: [['bearerAuth' => []]],
        tags: ['Reports'],
        responses: [
            new OA\Response(response: 200, description: 'Report types retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function types(): JsonResponse
    {
        $types = $this->service->getAvailableTypes();

        return ApiResponse::success($types, 'Report types retrieved successfully');
    }
}
