<?php

namespace App\DTO\Request\RepairJob;

use Illuminate\Http\Request;

class AssignTechnicianRequestDTO
{
    public function __construct(
        public readonly int $technicianId,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            technicianId: (int) $request->input('technician_id'),
        );
    }

    public function toArray(): array
    {
        return [
            'technician_id' => $this->technicianId,
        ];
    }
}