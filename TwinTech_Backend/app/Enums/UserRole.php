<?php

namespace App\Enums;

enum UserRole: string
{
    case Owner = 'owner';
    case Manager = 'manager';
    case Technician = 'technician';
    case Cashier = 'cashier';
    case Customer = 'customer';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
