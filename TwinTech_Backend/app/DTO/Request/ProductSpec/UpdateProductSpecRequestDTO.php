<?php

namespace App\DTO\Request\ProductSpec;

use Illuminate\Http\Request;

class UpdateProductSpecRequestDTO
{
    public function __construct(
        public readonly ?string $cpu,
        public readonly ?string $gpu,
        public readonly ?string $ram,
        public readonly ?string $storage,
        public readonly ?string $motherboard,
        public readonly ?string $warrantyTerms,
        public readonly ?array $extra,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            cpu: $request->has('cpu') ? ($request->string('cpu')->toString() ?: null) : null,
            gpu: $request->has('gpu') ? ($request->string('gpu')->toString() ?: null) : null,
            ram: $request->has('ram') ? ($request->string('ram')->toString() ?: null) : null,
            storage: $request->has('storage') ? ($request->string('storage')->toString() ?: null) : null,
            motherboard: $request->has('motherboard') ? ($request->string('motherboard')->toString() ?: null) : null,
            warrantyTerms: $request->has('warranty_terms') ? ($request->string('warranty_terms')->toString() ?: null) : null,
            extra: $request->has('extra') ? (array) $request->input('extra') : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'cpu' => $this->cpu,
            'gpu' => $this->gpu,
            'ram' => $this->ram,
            'storage' => $this->storage,
            'motherboard' => $this->motherboard,
            'warranty_terms' => $this->warrantyTerms,
            'extra' => $this->extra,
        ], fn ($value) => $value !== null);
    }
}
