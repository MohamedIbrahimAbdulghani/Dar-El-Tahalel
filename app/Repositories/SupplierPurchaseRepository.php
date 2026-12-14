<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\SupplierPurchase;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Handles database operations for supplier purchase invoices.
 */
class SupplierPurchaseRepository
{
    /**
     * Get paginated supplier purchases with supplier eager loaded.
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return SupplierPurchase::query()
            ->with('supplier')
            ->latest('purchase_date')
            ->paginate($perPage);
    }

    /**
     * Find a supplier purchase by UUID.
     */
    public function findById(string $id): ?SupplierPurchase
    {
        return SupplierPurchase::query()
            ->with('supplier')
            ->find($id);
    }

    /**
     * Create a new supplier purchase record.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): SupplierPurchase
    {
        return SupplierPurchase::query()
            ->create($data)
            ->load('supplier');
    }

    /**
     * Update an existing supplier purchase record.
     *
     * @param array<string, mixed> $data
     */
    public function update(SupplierPurchase $supplierPurchase, array $data): SupplierPurchase
    {
        $supplierPurchase->update($data);

        return $supplierPurchase->load('supplier');
    }

    /**
     * Delete a supplier purchase record.
     */
    public function delete(SupplierPurchase $supplierPurchase): bool
    {
        return (bool) $supplierPurchase->delete();
    }
}
