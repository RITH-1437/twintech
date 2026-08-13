<?php

namespace App\Enums;

enum StockMovementReason: string
{
    case PURCHASE = 'purchase';
    case SALE = 'sale';
    case RETURN = 'return';
    case REPAIR_PART = 'repair_part';
    case ADJUSTMENT = 'adjustment';
    case TRANSFER = 'transfer';
}
