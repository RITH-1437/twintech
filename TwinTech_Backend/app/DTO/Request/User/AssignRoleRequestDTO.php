<?php

namespace App\DTO\Request\User;

use Illuminate\Http\Request;

class AssignRoleRequestDTO
{
    public function __construct(
        public readonly string $role,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            role: $request->string('role')->toString(),
        );
    }

    public function toArray(): array
    {
        return [
            'role' => $this->role,
        ];
    }
}
