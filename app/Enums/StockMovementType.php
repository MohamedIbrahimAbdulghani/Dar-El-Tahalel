<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Defines types of inventory stock movements.
 */
enum StockMovementType: string
{
    case In = 'in';
    case Out = 'out';
    case Adjustment = 'adjustment';

    /**
     * Get the human-readable label for the movement type.
     */
    public function label(): string
    {
        return match ($this) {
            self::In => 'Stock In',
            self::Out => 'Stock Out',
            self::Adjustment => 'Adjustment',
        };
    }
}
