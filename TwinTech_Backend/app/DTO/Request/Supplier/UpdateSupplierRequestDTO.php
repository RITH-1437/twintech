<?php

namespace App\DTO\Request\Supplier;

use Illuminate\Http\Request;

class UpdateSupplierRequestDTO
{
    public function __construct(
        public readonly ?string $code,
        public readonly ?string $name,
        public readonly ?string $contactEmail,
        public readonly ?string $category,
        public readonly ?int $leadTimeDays,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            code: $request->has('code') ? $request->string('code')->toString() : null,
            name: $request->has('name') ? $request->string('name')->toString() : null,
            contactEmail: $request->has('contact_email') ? ($request->string('contact_email')->toString() ?: null) : null,
            category: $request->has('category') ? ($request->string('category')->toString() ?: null) : null,
            leadTimeDays: $request->has('lead_time_days') ? (int) $request->integer('lead_time_days') : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'code' => $this->code,
            'name' => $this->name,
            'contact_email' => $this->contactEmail,
            'category' => $this->category,
            'lead_time_days' => $this->leadTimeDays,
        ], fn ($value) => $value !== null);
    }
}
