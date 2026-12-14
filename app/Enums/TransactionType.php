<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Defines financial transaction types.
 */
enum TransactionType: string
{
    case Income = 'income';
    case Expense = 'expense';

    /**
     * Get the human-readable label for the transaction type.
     */
    public function label(): string
    {
        return match ($this) {
            self::Income => 'Income',
            self::Expense => 'Expense',
        };
    }
}
