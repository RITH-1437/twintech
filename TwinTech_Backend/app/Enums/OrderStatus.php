<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case PAID = 'paid';
    case FULFILLED = 'fulfilled';
    case REFUNDED = 'refunded';
    case CANCELLED = 'cancelled';
}
