<?php

namespace App\DTO\Request\Customer;

use Illuminate\Http\Request;

class UpdateCustomerTierDTO
{
    public function __construct(
        public readonly string $tier,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            tier: $request->string('tier')->toString(),
        );
    }
}
