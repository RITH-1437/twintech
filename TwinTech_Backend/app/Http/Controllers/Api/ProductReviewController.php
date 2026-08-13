<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\ProductReview\ProductReviewRequestDTO;
use App\DTO\Request\ProductReview\UpdateProductReviewRequestDTO;
use App\DTO\Response\ProductReview\ProductReviewResponseDTO;
use App\Services\ProductReviewService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Product Reviews', description: 'Product review management endpoints')]
class ProductReviewController extends ApiController
{
    public function __construct(
        private readonly ProductReviewService $service,
    ) {}

    #[OA\Get(
        path: '/products/{productId}/reviews',
        summary: 'List product reviews',
        tags: ['Product Reviews'],
        parameters: [
            new OA\Parameter(name: 'productId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Product reviews retrieved successfully'),
            new OA\Response(response: 404, description: 'Product not found'),
        ]
    )]
    public function index(Request $request, int $productId): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 20);
        $reviews = $this->service->forProduct($productId, $perPage);

        $data = [
            'data' => $reviews->map(fn ($review) => ProductReviewResponseDTO::fromModel($review)->toArray()),
            'pagination' => [
                'current_page' => $reviews->currentPage(),
                'per_page' => $reviews->perPage(),
                'total' => $reviews->total(),
                'last_page' => $reviews->lastPage(),
            ],
        ];

        return ApiResponse::success($data, 'Product reviews retrieved successfully');
    }

    #[OA\Post(
        path: '/products/{productId}/reviews',
        summary: 'Submit product review',
        security: [['bearerAuth' => []]],
        tags: ['Product Reviews'],
        parameters: [
            new OA\Parameter(name: 'productId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['customer_id', 'rating'],
                properties: [
                    new OA\Property(property: 'customer_id', type: 'integer', example: 1),
                    new OA\Property(property: 'rating', type: 'integer', example: 5, minimum: 1, maximum: 5),
                    new OA\Property(property: 'comment', type: 'string', example: 'Excellent product!'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Review submitted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Product or customer not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request, int $productId): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|integer|exists:customers,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $dto = ProductReviewRequestDTO::fromRequest($request);
        $review = $this->service->create($productId, $dto);

        return ApiResponse::created(
            ProductReviewResponseDTO::fromModel($review)->toArray(),
            'Review submitted successfully'
        );
    }

    #[OA\Put(
        path: '/product-reviews/{id}',
        summary: 'Update product review',
        security: [['bearerAuth' => []]],
        tags: ['Product Reviews'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'rating', type: 'integer', example: 4, minimum: 1, maximum: 5),
                    new OA\Property(property: 'comment', type: 'string', example: 'Updated review comment'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Review updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Cannot update other customer reviews'),
            new OA\Response(response: 404, description: 'Review not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'rating' => 'nullable|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Get customer_id from authenticated user's associated customer
        // For now, we'll use from request, but in production this should come from auth
        $customerId = (int) $request->input('customer_id');

        $dto = UpdateProductReviewRequestDTO::fromRequest($request);
        $review = $this->service->update($id, $dto, $customerId);

        return ApiResponse::success(
            ProductReviewResponseDTO::fromModel($review)->toArray(),
            'Review updated successfully'
        );
    }

    #[OA\Delete(
        path: '/product-reviews/{id}',
        summary: 'Delete product review',
        security: [['bearerAuth' => []]],
        tags: ['Product Reviews'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Review deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Cannot delete other customer reviews'),
            new OA\Response(response: 404, description: 'Review not found'),
        ]
    )]
    public function destroy(Request $request, int $id): JsonResponse
    {
        // Get customer_id from authenticated user's associated customer
        // For now, we'll use from request if provided
        $customerId = $request->has('customer_id') ? (int) $request->input('customer_id') : null;

        $this->service->delete($id, $customerId);

        return ApiResponse::success(null, 'Review deleted successfully');
    }

    #[OA\Put(
        path: '/product-reviews/{id}/approve',
        summary: 'Approve product review',
        security: [['bearerAuth' => []]],
        tags: ['Product Reviews'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Review approved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Insufficient permissions'),
            new OA\Response(response: 404, description: 'Review not found'),
        ]
    )]
    public function approve(Request $request, int $id): JsonResponse
    {
        // Get employee_id from authenticated user
        // For now, we'll use from request
        $moderatorId = (int) $request->input('moderator_id', 1);

        $review = $this->service->approve($id, $moderatorId);

        return ApiResponse::success(
            ProductReviewResponseDTO::fromModel($review)->toArray(),
            'Review approved successfully'
        );
    }

    #[OA\Put(
        path: '/product-reviews/{id}/reject',
        summary: 'Reject product review',
        security: [['bearerAuth' => []]],
        tags: ['Product Reviews'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Review rejected successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Insufficient permissions'),
            new OA\Response(response: 404, description: 'Review not found'),
        ]
    )]
    public function reject(Request $request, int $id): JsonResponse
    {
        // Get employee_id from authenticated user
        // For now, we'll use from request
        $moderatorId = (int) $request->input('moderator_id', 1);

        $review = $this->service->reject($id, $moderatorId);

        return ApiResponse::success(
            ProductReviewResponseDTO::fromModel($review)->toArray(),
            'Review rejected successfully'
        );
    }

    #[OA\Get(
        path: '/reviews/pending',
        summary: 'List pending reviews',
        security: [['bearerAuth' => []]],
        tags: ['Product Reviews'],
        parameters: [
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Pending reviews retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Insufficient permissions'),
        ]
    )]
    public function pending(Request $request): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 20);
        $reviews = $this->service->pending($perPage);

        $data = [
            'data' => $reviews->map(fn ($review) => ProductReviewResponseDTO::fromModel($review)->toArray()),
            'pagination' => [
                'current_page' => $reviews->currentPage(),
                'per_page' => $reviews->perPage(),
                'total' => $reviews->total(),
                'last_page' => $reviews->lastPage(),
            ],
        ];

        return ApiResponse::success($data, 'Pending reviews retrieved successfully');
    }
}
