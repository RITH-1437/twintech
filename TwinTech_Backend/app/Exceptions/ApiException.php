<?php

namespace App\Exceptions;

use App\Utils\ApiResponse;
use Exception;
use Illuminate\Http\JsonResponse;

class ApiException extends Exception
{
    public function __construct(
        string $message,
        protected int $status = 400,
        protected ?string $errorCode = null,
        protected mixed $errors = null,
        ?Exception $previous = null,
    ) {
        parent::__construct($message, $status, $previous);
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getErrorCode(): ?string
    {
        return $this->errorCode;
    }

    public function getErrors(): mixed
    {
        return $this->errors;
    }

    public function render(): JsonResponse
    {
        return ApiResponse::error($this->getMessage(), $this->getStatus(), $this->getErrorCode(), $this->getErrors());
    }
}
