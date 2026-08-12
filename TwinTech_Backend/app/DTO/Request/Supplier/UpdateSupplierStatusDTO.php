<?php

namespace App\DTO\Request\Supplier;

use Illuminate\Http\Request;

class UpdateSupplierStatusDTO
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
