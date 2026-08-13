<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case PENDING = 'pending';
    case SETTLED = 'settled';
    case REFUNDED = 'refunded';
    case FAILED = 'failed';
}
