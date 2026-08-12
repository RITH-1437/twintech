<?php

namespace App\Exceptions;

use Exception;

class ForbiddenException extends ApiException
{
    public function __construct(string $message = 'Forbidden', ?Exception $previous = null)
    {
        parent::__construct($message, 403, 'FORBIDDEN', null, $previous);
    }
}
