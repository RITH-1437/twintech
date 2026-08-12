<?php

namespace App\Exceptions;

use Exception;

class UnauthorizedException extends ApiException
{
    public function __construct(string $message = 'Unauthorized', ?Exception $previous = null)
    {
        parent::__construct($message, 401, 'UNAUTHORIZED', null, $previous);
    }
}
