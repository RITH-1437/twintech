<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case PAYWAY_CARD = 'payway_card';
    case KHQR = 'khqr';
    case ABA_DEEPLINK = 'aba_deeplink';
    case BAKONG = 'bakong';
    case CARD = 'card';
    case CASH = 'cash';
}
