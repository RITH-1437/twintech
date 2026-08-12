<?php

namespace App\DTO\Request\Store;

use Illuminate\Http\Request;

class UpdateStoreRequestDTO
{
    public function __construct(
        public readonly ?string $name,
        public readonly ?string $address,
        public readonly ?string $city,
        public readonly ?string $phone,
        public readonly ?array $hours,
        public readonly ?string $lat,
        public readonly ?string $lng,
        public readonly ?bool $isActive,
        public readonly ?array $services,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            name: $request->has('name') ? $request->string('name')->toString() : null,
            address: $request->has('address') ? ($request->string('address')->toString() ?: null) : null,
            city: $request->has('city') ? ($request->string('city')->toString() ?: null) : null,
            phone: $request->has('phone') ? ($request->string('phone')->toString() ?: null) : null,
            hours: $request->has('hours') ? $request->input('hours') : null,
            lat: $request->has('lat') ? ($request->string('lat')->toString() ?: null) : null,
            lng: $request->has('lng') ? ($request->string('lng')->toString() ?: null) : null,
            isActive: $request->has('is_active') ? (bool) $request->input('is_active') : null,
            services: $request->has('services') ? $request->input('services') : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'address' => $this->address,
            'city' => $this->city,
            'phone' => $this->phone,
            'hours' => $this->hours,
            'lat' => $this->lat,
            'lng' => $this->lng,
            'is_active' => $this->isActive,
            'services' => $this->services,
        ], fn ($value) => $value !== null);
    }
}
