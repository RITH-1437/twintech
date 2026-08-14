<?php

namespace App\DTO\Request\WarrantyClaim;

use Illuminate\Http\Request;

class WarrantyClaimResolutionRequestDTO
{
    public function __construct(
        public readonly string $resolution,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            resolution: (string) $request->input('resolution'),
        );
    }

    public function toArray(): array
    {
        return [
            'resolution' => $this->resolution,
        ];
    }
}