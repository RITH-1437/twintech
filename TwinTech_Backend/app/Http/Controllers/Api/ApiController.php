<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class ApiController extends Controller
{
    protected function success(mixed $data = null, string $message = 'Success', int $status = 200, ?array $meta = null): JsonResponse
    {
        return ApiResponse::success($data, $message, $status, $meta);
    }

    protected function created(mixed $data = null, string $message = 'Created successfully'): JsonResponse
    {
        return ApiResponse::created($data, $message);
    }

    protected function noContent(string $message = 'Deleted successfully'): JsonResponse
    {
        return ApiResponse::noContent($message);
    }

    protected function error(string $message = 'Error occurred', int $status = 400, ?string $code = null, mixed $errors = null): JsonResponse
    {
        return ApiResponse::error($message, $status, $code, $errors);
    }

    protected function paginated(LengthAwarePaginator $paginator, mixed $data = null, string $message = 'Success'): JsonResponse
    {
        return ApiResponse::paginated($paginator, $data, $message);
    }
}
