<?php

namespace App\DTO\Request\Customer;

use Illuminate\Http\Request;

class UpdateCustomerRequestDTO
{
    public function __construct(
        public readonly ?string $profileId,
        public readonly ?string $customerCode,
        public readonly ?string $company,
        public readonly ?array $defaultAddress,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            profileId: $request->has('profile_id') ? ($request->string('profile_id')->toString() ?: null) : null,
            customerCode: $request->has('customer_code') ? $request->string('customer_code')->toString() : null,
            company: $request->has('company') ? ($request->string('company')->toString() ?: null) : null,
            defaultAddress: $request->has('default_address') ? $request->input('default_address') : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'profile_id' => $this->profileId,
            'customer_code' => $this->customerCode,
            'company' => $this->company,
            'default_address' => $this->defaultAddress,
        ], fn ($value) => $value !== null);
    }
}
