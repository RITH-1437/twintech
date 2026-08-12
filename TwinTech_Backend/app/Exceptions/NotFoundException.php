<?php

namespace App\Exceptions;

use Exception;

class NotFoundException extends ApiException
{
    public function __construct(string $message = 'Resource not found', ?Exception $previous = null)
    {
        parent::__construct($message, 404, 'NOT_FOUND', null, $previous);
    }
}
