<?php

namespace App\Exceptions;

use Exception;

class ValidationException extends ApiException
{
    public function __construct(mixed $errors, string $message = 'Validation failed', ?Exception $previous = null)
    {
        parent::__construct($message, 422, 'VALIDATION_ERROR', $errors, $previous);
    }
}
