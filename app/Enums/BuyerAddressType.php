<?php

namespace App\Enums;

enum BuyerAddressType: string
{
    case Billing = 'billing';
    case Shipping = 'shipping';
    case Warehouse = 'warehouse';

    public function label(): string
    {
        return match ($this) {
            self::Billing => 'Billing',
            self::Shipping => 'Shipping',
            self::Warehouse => 'Warehouse',
        };
    }
}
