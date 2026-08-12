<?php

namespace App\DTO\Request\Supplier;

use Illuminate\Http\Request;

class SupplierRequestDTO
{
    public function __construct(
        public readonly string $code,
        public readonly string $name,
        public readonly ?string $contactEmail,
        public readonly ?string $category,
        public readonly ?int $leadTimeDays,
        public readonly ?string $status,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            code: $request->string('code')->toString(),
            name: $request->string('name')->toString(),
            contactEmail: $request->string('contact_email')->toString() ?: null,
            category: $request->string('category')->toString() ?: null,
            leadTimeDays: $request->has('lead_time_days') ? (int) $request->integer('lead_time_days') : null,
            status: $request->string('status')->toString() ?: null,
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
            'status' => $this->status,
        ], fn ($value) => $value !== null);
    }
}
