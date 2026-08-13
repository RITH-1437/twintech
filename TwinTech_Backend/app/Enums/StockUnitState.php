<?php

namespace App\Enums;

enum StockUnitState: string
{
    case IN_STOCK = 'in_stock';
    case SOLD = 'sold';
    case RMA = 'rma';
    case SCRAPPED = 'scrapped';
}
