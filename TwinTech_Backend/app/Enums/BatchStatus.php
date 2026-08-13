<?php

namespace App\Enums;

enum BatchStatus: string
{
    case PENDING = 'pending';
    case SETTLED = 'settled';
    case FAILED = 'failed';
}
