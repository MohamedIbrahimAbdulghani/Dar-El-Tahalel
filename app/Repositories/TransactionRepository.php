<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\TransactionType;
use App\Models\Transaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Handles database operations for financial transactions.
 */
class TransactionRepository
{
    /**
     * Get paginated transactions with related models eager loaded.
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Transaction::query()
            ->with(['user', 'customer', 'supplier', 'homeVisit'])
            ->latest('transaction_date')
            ->paginate($perPage);
    }

    /**
     * Find a transaction by UUID with related models loaded.
     */
    public function findById(string $id): ?Transaction
    {
        return Transaction::query()
            ->with(['user', 'customer', 'supplier', 'homeVisit'])
            ->find($id);
    }

    /**
     * Create a new financial transaction.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): Transaction
    {
        return Transaction::query()
            ->create($data)
            ->load(['user', 'customer', 'supplier', 'homeVisit']);
    }

    /**
     * Update an existing financial transaction.
     *
     * @param array<string, mixed> $data
     */
    public function update(Transaction $transaction, array $data): Transaction
    {
        $transaction->update($data);

        return $transaction->load(['user', 'customer', 'supplier', 'homeVisit']);
    }

    /**
     * Soft-delete a financial transaction.
     */
    public function delete(Transaction $transaction): bool
    {
        return (bool) $transaction->delete();
    }

    /**
     * Calculate total income, total expense, and net balance.
     *
     * @return array{income: float, expense: float, net: float}
     */
    public function getSummary(): array
    {
        $income = (float) Transaction::query()
            ->where('type', TransactionType::Income->value)
            ->sum('amount');

        $expense = (float) Transaction::query()
            ->where('type', TransactionType::Expense->value)
            ->sum('amount');

        return [
            'income' => round($income, 2),
            'expense' => round($expense, 2),
            'net' => round($income - $expense, 2),
        ];
    }
}
