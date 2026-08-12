<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Customer\CustomerRequestDTO;
use App\DTO\Request\Customer\UpdateCustomerRequestDTO;
use App\DTO\Request\Customer\UpdateCustomerTierDTO;
use App\DTO\Response\Customer\CustomerResponseDTO;
use App\Http\Requests\Customer\CustomerRequest;
use App\Http\Requests\Customer\UpdateCustomerRequest;
use App\Http\Requests\Customer\UpdateCustomerTierRequest;
use App\Services\CustomerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class CustomerController extends ApiController
{
    public function __construct(
        protected CustomerService $customerService,
    ) {}

    #[OA\Get(
        path: '/customers',
        summary: 'List all customers (Staff or higher)',
        tags: ['Customers'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 20)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Customers retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ],
    )]
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->integer('per_page', 20);
        $paginator = $this->customerService->paginate($perPage);

        $data = $paginator->getCollection()
            ->map(fn ($customer) => CustomerResponseDTO::fromCustomer($customer))
            ->values();

        return $this->paginated($paginator, $data, 'Customers retrieved successfully');
    }

    #[OA\Get(
        path: '/customers/{id}',
        summary: 'Get customer details (Staff or higher)',
        tags: ['Customers'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Customer retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 404, description: 'Customer not found'),
        ],
    )]
    public function show(int $id): JsonResponse
    {
        $customer = $this->customerService->show($id);

        return $this->success(CustomerResponseDTO::fromCustomer($customer), 'Customer retrieved successfully');
    }

    #[OA\Post(
        path: '/customers',
        summary: 'Create customer (Staff or higher)',
        tags: ['Customers'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/CustomerRequest'),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Customer created successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function store(CustomerRequest $request): JsonResponse
    {
        $customer = $this->customerService->create(CustomerRequestDTO::fromRequest($request));

        return $this->created(CustomerResponseDTO::fromCustomer($customer), 'Customer created successfully');
    }

    #[OA\Put(
        path: '/customers/{id}',
        summary: 'Update customer (Staff or higher)',
        tags: ['Customers'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateCustomerRequest'),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Customer updated successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 404, description: 'Customer not found'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function update(int $id, UpdateCustomerRequest $request): JsonResponse
    {
        $customer = $this->customerService->update($id, UpdateCustomerRequestDTO::fromRequest($request));

        return $this->success(CustomerResponseDTO::fromCustomer($customer), 'Customer updated successfully');
    }

    #[OA\Delete(
        path: '/customers/{id}',
        summary: 'Delete customer (Owner only)',
        tags: ['Customers'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Customer deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Customer not found'),
        ],
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->customerService->delete($id);

        return $this->noContent('Customer deleted successfully');
    }

    #[OA\Get(
        path: '/customers/{id}/loyalty-points',
        summary: 'Get customer loyalty points (Staff or higher)',
        tags: ['Customers'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Loyalty points retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 404, description: 'Customer not found'),
        ],
    )]
    public function loyaltyPoints(int $id): JsonResponse
    {
        return $this->success($this->customerService->loyaltyPoints($id), 'Loyalty points retrieved successfully');
    }

    #[OA\Put(
        path: '/customers/{id}/tier',
        summary: 'Update customer tier (Manager or higher)',
        tags: ['Customers'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['tier'],
                properties: [
                    new OA\Property(property: 'tier', type: 'string', enum: ['retail', 'business', 'enterprise']),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Customer tier updated successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Customer not found'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function updateTier(int $id, UpdateCustomerTierRequest $request): JsonResponse
    {
        $customer = $this->customerService->updateTier($id, UpdateCustomerTierDTO::fromRequest($request));

        return $this->success(CustomerResponseDTO::fromCustomer($customer), 'Customer tier updated successfully');
    }
}
