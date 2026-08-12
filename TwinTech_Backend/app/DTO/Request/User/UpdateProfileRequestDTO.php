<?php

namespace App\DTO\Request\User;

use Illuminate\Http\Request;

class UpdateProfileRequestDTO
{
    public function __construct(
        public readonly ?string $fullName,
        public readonly ?string $phone,
        public readonly ?string $locale,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            fullName: $request->has('full_name') ? $request->string('full_name')->toString() : null,
            phone: $request->has('phone') ? $request->string('phone')->toString() : null,
            locale: $request->has('locale') ? $request->string('locale')->toString() : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'full_name' => $this->fullName,
            'phone' => $this->phone,
            'locale' => $this->locale,
        ], fn ($value) => $value !== null);
    }
}
