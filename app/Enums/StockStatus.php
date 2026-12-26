<?php

namespace App\Enums;

enum StockStatus: string
{
    case Unknown = 'unknown';
    case InStock = 'in_stock';
    case OutOfStock = 'out_of_stock';
    case PreOrder = 'pre_order';

    public function label(): string
    {
        return match ($this) {
            self::Unknown => 'Stock to be confirmed',
            self::InStock => 'In Stock',
            self::OutOfStock => 'Out of Stock',
            self::PreOrder => 'Pre-order',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Unknown => 'bg-secondary',
            self::InStock => 'bg-success',
            self::OutOfStock => 'bg-danger',
            self::PreOrder => 'bg-info text-dark',
        };
    }

    /**
     * What the stored status really means for a quantity: nothing can be "in stock" with no units.
     */
    public static function resolve(?string $status, ?int $quantity): self
    {
        $stored = self::tryFrom((string) $status) ?? self::Unknown;

        if ($stored !== self::InStock || $quantity >= 1) {
            return $stored;
        }

        return $quantity === null ? self::Unknown : self::OutOfStock;
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
