<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Store\StoreRequestDTO;
use App\DTO\Request\Store\UpdateStoreRequestDTO;
use App\DTO\Response\Store\StoreResponseDTO;
use App\Http\Requests\Store\StoreRequest;
use App\Http\Requests\Store\UpdateStoreRequest;
use App\Services\StoreService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class StoreController extends ApiController
{
    public function __construct(
        protected StoreService $storeService,
    ) {}

    #[OA\Get(
        path: '/stores',
        summary: 'List all stores',
        tags: ['Stores'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 20)),
            new OA\Parameter(name: 'active_only', in: 'query', required: false, schema: new OA\Schema(type: 'boolean', default: false)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Stores retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ],
    )]
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->integer('per_page', 20);
        $activeOnly = (bool) $request->boolean('active_only', false);
        $paginator = $this->storeService->paginate($perPage, $activeOnly);

        $data = $paginator->getCollection()
            ->map(fn ($store) => StoreResponseDTO::fromStore($store))
            ->values();

        return $this->paginated($paginator, $data, 'Stores retrieved successfully');
    }

    #[OA\Get(
        path: '/stores/{id}',
        summary: 'Get store details',
        tags: ['Stores'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Store retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 404, description: 'Store not found'),
        ],
    )]
    public function show(int $id): JsonResponse
    {
        $store = $this->storeService->show($id);

        return $this->success(StoreResponseDTO::fromStore($store), 'Store retrieved successfully');
    }

    #[OA\Post(
        path: '/stores',
        summary: 'Create store (Owner only)',
        tags: ['Stores'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreRequest'),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Store created successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function store(StoreRequest $request): JsonResponse
    {
        $store = $this->storeService->create(StoreRequestDTO::fromRequest($request));

        return $this->created(StoreResponseDTO::fromStore($store), 'Store created successfully');
    }

    #[OA\Put(
        path: '/stores/{id}',
        summary: 'Update store (Owner only)',
        tags: ['Stores'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateStoreRequest'),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Store updated successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Store not found'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function update(int $id, UpdateStoreRequest $request): JsonResponse
    {
        $store = $this->storeService->update($id, UpdateStoreRequestDTO::fromRequest($request));

        return $this->success(StoreResponseDTO::fromStore($store), 'Store updated successfully');
    }

    #[OA\Delete(
        path: '/stores/{id}',
        summary: 'Delete store (Owner only)',
        tags: ['Stores'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Store deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Store not found'),
        ],
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->storeService->delete($id);

        return $this->noContent('Store deleted successfully');
    }

    #[OA\Get(
        path: '/stores/{id}/employees',
        summary: 'List employees of a store (Manager or higher)',
        tags: ['Stores'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Employees retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Store not found'),
        ],
    )]
    public function employees(int $id): JsonResponse
    {
        $employees = $this->storeService->employeesOf($id);

        return $this->success($employees, 'Employees retrieved successfully');
    }
}
