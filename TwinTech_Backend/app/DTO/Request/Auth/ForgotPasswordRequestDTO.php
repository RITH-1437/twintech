<?php

namespace App\DTO\Request\Auth;

use Illuminate\Http\Request;

class ForgotPasswordRequestDTO
{
    public function __construct(
        public readonly string $email,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            email: $request->string('email')->toString(),
        );
    }

    public function toArray(): array
    {
        return [
            'email' => $this->email,
        ];
    }
}
