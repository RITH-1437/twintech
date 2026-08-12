<?php

namespace App\DTO\Request\Employee;

use Illuminate\Http\Request;

class UpdateEmployeeStatusDTO
{
    public function __construct(
        public readonly string $status,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            status: $request->string('status')->toString(),
        );
    }
}
