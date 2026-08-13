<?php

namespace App\Enums;

enum WebhookEvent: string
{
    case TRANSACTION_SETTLED = 'transaction.settled';
    case TRANSACTION_PENDING = 'transaction.pending';
    case TRANSACTION_REFUNDED = 'transaction.refunded';
    case TRANSACTION_FAILED = 'transaction.failed';
}
