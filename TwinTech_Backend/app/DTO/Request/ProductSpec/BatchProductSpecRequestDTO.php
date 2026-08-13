<?php

namespace App\DTO\Request\ProductSpec;

use Illuminate\Http\Request;

class BatchProductSpecRequestDTO
{
    public function __construct(
        public readonly array $specs,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            specs: (array) $request->input('specs', []),
        );
    }
}
