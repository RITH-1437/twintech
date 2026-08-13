<?php

namespace App\DTO\Response\Payment;

use App\Models\PaywayWebhook;

class PaywayWebhookResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $eventId,
        public readonly ?int $paymentId,
        public readonly string $eventType,
        public readonly string $status,
        public readonly ?string $signature,
        public readonly ?int $responseCode,
        public readonly int $attempts,
        public readonly ?string $receivedAt,
        public readonly ?string $createdAt,
    ) {}

    public static function fromModel(PaywayWebhook $webhook): self
    {
        return new self(
            id: $webhook->id,
            eventId: $webhook->event_id,
            paymentId: $webhook->payment_id,
            eventType: $webhook->event_type,
            status: $webhook->status,
            signature: $webhook->signature,
            responseCode: $webhook->response_code,
            attempts: $webhook->attempts,
            receivedAt: $webhook->received_at?->toIso8601String(),
            createdAt: $webhook->created_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'event_id' => $this->eventId,
            'payment_id' => $this->paymentId,
            'event_type' => $this->eventType,
            'status' => $this->status,
            'signature' => $this->signature,
            'response_code' => $this->responseCode,
            'attempts' => $this->attempts,
            'received_at' => $this->receivedAt,
            'created_at' => $this->createdAt,
        ];
    }
}