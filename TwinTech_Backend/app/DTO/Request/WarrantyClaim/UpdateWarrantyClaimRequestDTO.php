<?php

namespace App\DTO\Request\WarrantyClaim;

use Illuminate\Http\Request;

class UpdateWarrantyClaimRequestDTO
{
    public function __construct(
        public readonly ?string $resolution,
        public readonly ?int $repairJobId,
        public readonly ?int $handledBy,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            resolution: $request->input('resolution'),
            repairJobId: $request->filled('repair_job_id') ? (int) $request->input('repair_job_id') : null,
            handledBy: $request->filled('handled_by') ? (int) $request->input('handled_by') : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'resolution' => $this->resolution,
            'repair_job_id' => $this->repairJobId,
            'handled_by' => $this->handledBy,
        ], fn ($value) => $value !== null);
    }
}