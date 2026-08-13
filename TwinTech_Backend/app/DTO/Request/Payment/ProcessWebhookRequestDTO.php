<?php

namespace App\DTO\Request\Payment;

use Illuminate\Http\Request;

class ProcessWebhookRequestDTO
{
    public function __construct(
        public readonly string $eventId,
        public readonly string $eventType,
        public readonly string $tranId,
        public readonly ?float $amount,
        public readonly ?string $status,
        public readonly ?string $signature,
        public readonly ?int $responseCode,
        public readonly array $payload,
    ) {}

    public static function fromRequest(Request $request): self
    {
        $payload = $request->all();
        $data = $payload['data'] ?? $payload;

        return new self(
            eventId: (string) ($payload['event_id'] ?? $payload['id'] ?? uniqid('evt_', true)),
            eventType: (string) ($payload['event_type'] ?? $payload['type'] ?? 'transaction.pending'),
            tranId: (string) ($data['tran_id'] ?? $data['transaction_id'] ?? ''),
            amount: isset($data['amount']) ? (float) $data['amount'] : null,
            status: $data['status'] ?? null,
            signature: $request->header('X-Payway-Signature') ?? $payload['signature'] ?? null,
            responseCode: isset($payload['response_code']) ? (int) $payload['response_code'] : null,
            payload: $payload,
        );
    }

    public function toArray(): array
    {
        return [
            'event_id' => $this->eventId,
            'event_type' => $this->eventType,
            'tran_id' => $this->tranId,
            'amount' => $this->amount,
            'status' => $this->status,
            'signature' => $this->signature,
            'response_code' => $this->responseCode,
            'payload' => $this->payload,
        ];
    }
}
