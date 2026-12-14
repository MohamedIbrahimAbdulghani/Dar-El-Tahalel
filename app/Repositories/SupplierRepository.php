<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\TransactionType;
use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Handles database operations for laboratory suppliers.
 */
class SupplierRepository
{
    /**
     * Get paginated suppliers with purchase and payment aggregates.
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Supplier::query()
            ->withSum('purchases', 'amount')
            ->withSum([
                'transactions as payments_sum_amount' => fn ($query) => $query->where('type', TransactionType::Expense->value),
            ], 'amount')
            ->orderBy('name')
            ->paginate($perPage);
    }

    /**
     * Get all active suppliers ordered by name.
     *
     * @return Collection<int, Supplier>
     */
    public function getActive(): Collection
    {
        return Supplier::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Find a supplier by UUID with purchases, items, and transactions loaded.
     */
    public function findById(string $id): ?Supplier
    {
        return Supplier::query()
            ->with(['purchases', 'inventoryItems', 'transactions'])
            ->find($id);
    }

    /**
     * Create a new supplier.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): Supplier
    {
        return Supplier::query()->create($data);
    }

    /**
     * Update an existing supplier.
     *
     * @param array<string, mixed> $data
     */
    public function update(Supplier $supplier, array $data): Supplier
    {
        $supplier->update($data);

        return $supplier;
    }

    /**
     * Delete a supplier.
     */
    public function delete(Supplier $supplier): bool
    {
        return (bool) $supplier->delete();
    }
}
