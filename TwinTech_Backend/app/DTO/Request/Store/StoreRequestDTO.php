<?php

namespace App\DTO\Request\Store;

use Illuminate\Http\Request;

class StoreRequestDTO
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $address,
        public readonly ?string $city,
        public readonly ?string $phone,
        public readonly ?array $hours,
        public readonly ?string $lat,
        public readonly ?string $lng,
        public readonly bool $isActive,
        public readonly ?array $services,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            name: $request->string('name')->toString(),
            address: $request->string('address')->toString() ?: null,
            city: $request->string('city')->toString() ?: null,
            phone: $request->string('phone')->toString() ?: null,
            hours: $request->input('hours'),
            lat: $request->string('lat')->toString() ?: null,
            lng: $request->string('lng')->toString() ?: null,
            isActive: (bool) $request->input('is_active', true),
            services: $request->input('services'),
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'address' => $this->address,
            'city' => $this->city,
            'phone' => $this->phone,
            'hours' => $this->hours,
            'lat' => $this->lat,
            'lng' => $this->lng,
            'is_active' => $this->isActive,
            'services' => $this->services,
        ];
    }
}
