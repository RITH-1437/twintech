<?php

namespace App\Services;

use App\DTO\Request\Payment\ProcessWebhookRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\PaywayWebhook;
use App\Repositories\Contracts\OrderRepositoryContract;
use App\Repositories\Contracts\PaymentRepositoryContract;
use App\Repositories\Contracts\PaywayWebhookRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class PaywayWebhookService extends BaseService
{
    protected PaywayWebhookRepositoryContract $repository;

    public function __construct(
        PaywayWebhookRepositoryContract $repository,
        protected PaymentRepositoryContract $paymentRepository,
        protected OrderRepositoryContract $orderRepository,
    ) {
        $this->repository = $repository;
    }

    public function all(): Collection
    {
        return $this->repository->all(['*'], ['payment']);
    }

    public function show(int $id): PaywayWebhook
    {
        $webhook = $this->repository->find($id, ['*'], ['payment']);

        if ($webhook === null) {
            throw new NotFoundException('Webhook not found');
        }

        return $webhook;
    }

    public function process(ProcessWebhookRequestDTO $dto): PaywayWebhook
    {
        // Idempotency check
        $existing = $this->repository->findByEventId($dto->eventId);
        if ($existing !== null) {
            return $existing;
        }

        $webhook = $this->repository->create([
            'event_id' => $dto->eventId,
            'event_type' => $dto->eventType,
            'signature' => $dto->signature,
            'response_code' => $dto->responseCode,
            'payload' => $dto->payload,
        ]);

        try {
            $this->handleEvent($dto, $webhook->id);

            $this->repository->update($webhook->id, ['status' => 'completed']);

            return $this->show($webhook->id);
        } catch (\Exception $e) {
            $this->repository->update($webhook->id, ['status' => 'failed']);

            return $this->show($webhook->id);
        }
    }

    public function retry(int $id): PaywayWebhook
    {
        $webhook = $this->show($id);

        $payload = $webhook->payload ?? [];

        $dto = new ProcessWebhookRequestDTO(
            eventId: $webhook->event_id,
            eventType: $webhook->event_type,
            tranId: $payload['tran_id'] ?? '',
            amount: isset($payload['amount']) ? (float) $payload['amount'] : null,
            status: $payload['status'] ?? null,
            signature: $webhook->signature,
            responseCode: $webhook->response_code,
            payload: $payload,
        );

        $this->handleEvent($dto, $id);

        $this->repository->update($id, [
            'status' => 'completed',
            'attempts' => $webhook->attempts + 1,
        ]);

        return $this->show($id);
    }

    protected function handleEvent(ProcessWebhookRequestDTO $dto, int $webhookId): void
    {
        $payment = $this->paymentRepository->findByTranId($dto->tranId);

        if ($payment === null) {
            throw new NotFoundException('Payment not found for tran_id: ' . $dto->tranId);
        }

        $paymentId = $payment->id;
        $orderId = $payment->order_id;

        switch ($dto->eventType) {
            case 'transaction.settled':
                $this->paymentRepository->update($paymentId, [
                    'status' => 'settled',
                    'captured_at' => now(),
                ]);
                if ($orderId !== null) {
                    $this->orderRepository->updateStatus($orderId, 'paid');
                }
                break;

            case 'transaction.pending':
                $this->paymentRepository->updateStatus($paymentId, 'pending');
                break;

            case 'transaction.refunded':
                $this->paymentRepository->updateStatus($paymentId, 'refunded');
                if ($orderId !== null) {
                    $this->orderRepository->updateStatus($orderId, 'refunded');
                }
                break;

            case 'transaction.failed':
                $this->paymentRepository->updateStatus($paymentId, 'failed');
                break;

            default:
                throw new \Exception('Unhandled webhook event type: ' . $dto->eventType);
        }

        // Attach the payment to the webhook record
        $this->repository->update($webhookId, ['payment_id' => $paymentId]);
    }
}