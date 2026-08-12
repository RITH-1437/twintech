<?php

namespace App\DTO\Request\Customer;

use Illuminate\Http\Request;

class CustomerRequestDTO
{
    public function __construct(
        public readonly ?string $profileId,
        public readonly string $customerCode,
        public readonly ?string $company,
        public readonly ?array $defaultAddress,
        public readonly ?string $tier,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            profileId: $request->string('profile_id')->toString() ?: null,
            customerCode: $request->string('customer_code')->toString(),
            company: $request->string('company')->toString() ?: null,
            defaultAddress: $request->input('default_address'),
            tier: $request->string('tier')->toString() ?: null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'profile_id' => $this->profileId,
            'customer_code' => $this->customerCode,
            'company' => $this->company,
            'default_address' => $this->defaultAddress,
            'tier' => $this->tier,
        ], fn ($value) => $value !== null);
    }
}
