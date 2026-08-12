<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Supplier\SupplierRequestDTO;
use App\DTO\Request\Supplier\UpdateSupplierRequestDTO;
use App\DTO\Request\Supplier\UpdateSupplierStatusDTO;
use App\DTO\Response\Supplier\SupplierResponseDTO;
use App\Http\Requests\Supplier\SupplierRequest;
use App\Http\Requests\Supplier\UpdateSupplierRequest;
use App\Http\Requests\Supplier\UpdateSupplierStatusRequest;
use App\Services\SupplierService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class SupplierController extends ApiController
{
    public function __construct(
        protected SupplierService $supplierService,
    ) {}

    #[OA\Get(
        path: '/suppliers',
        summary: 'List all suppliers (Staff or higher)',
        tags: ['Suppliers'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 20)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Suppliers retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ],
    )]
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->integer('per_page', 20);
        $paginator = $this->supplierService->paginate($perPage);

        $data = $paginator->getCollection()
            ->map(fn ($supplier) => SupplierResponseDTO::fromSupplier($supplier))
            ->values();

        return $this->paginated($paginator, $data, 'Suppliers retrieved successfully');
    }

    #[OA\Get(
        path: '/suppliers/{id}',
        summary: 'Get supplier details (Staff or higher)',
        tags: ['Suppliers'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Supplier retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 404, description: 'Supplier not found'),
        ],
    )]
    public function show(int $id): JsonResponse
    {
        $supplier = $this->supplierService->show($id);

        return $this->success(SupplierResponseDTO::fromSupplier($supplier), 'Supplier retrieved successfully');
    }

    #[OA\Post(
        path: '/suppliers',
        summary: 'Create supplier (Manager or higher)',
        tags: ['Suppliers'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/SupplierRequest'),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Supplier created successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function store(SupplierRequest $request): JsonResponse
    {
        $supplier = $this->supplierService->create(SupplierRequestDTO::fromRequest($request));

        return $this->created(SupplierResponseDTO::fromSupplier($supplier), 'Supplier created successfully');
    }

    #[OA\Put(
        path: '/suppliers/{id}',
        summary: 'Update supplier (Manager or higher)',
        tags: ['Suppliers'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateSupplierRequest'),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Supplier updated successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Supplier not found'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function update(int $id, UpdateSupplierRequest $request): JsonResponse
    {
        $supplier = $this->supplierService->update($id, UpdateSupplierRequestDTO::fromRequest($request));

        return $this->success(SupplierResponseDTO::fromSupplier($supplier), 'Supplier updated successfully');
    }

    #[OA\Delete(
        path: '/suppliers/{id}',
        summary: 'Delete supplier (Owner only)',
        tags: ['Suppliers'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Supplier deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Supplier not found'),
        ],
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->supplierService->delete($id);

        return $this->noContent('Supplier deleted successfully');
    }

    #[OA\Put(
        path: '/suppliers/{id}/status',
        summary: 'Update supplier status (Manager or higher)',
        tags: ['Suppliers'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['status'],
                properties: [
                    new OA\Property(property: 'status', type: 'string', enum: ['active', 'on_leave', 'inactive']),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Supplier status updated successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Supplier not found'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function updateStatus(int $id, UpdateSupplierStatusRequest $request): JsonResponse
    {
        $supplier = $this->supplierService->updateStatus($id, UpdateSupplierStatusDTO::fromRequest($request));

        return $this->success(SupplierResponseDTO::fromSupplier($supplier), 'Supplier status updated successfully');
    }
}
