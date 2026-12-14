<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\InventoryItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Handles database operations for laboratory inventory items.
 */
class InventoryItemRepository
{
    /**
     * Get paginated inventory items with supplier eager loaded.
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return InventoryItem::query()
            ->with('supplier')
            ->orderBy('name')
            ->paginate($perPage);
    }

    /**
     * Get all inventory items ordered by name.
     *
     * @return Collection<int, InventoryItem>
     */
    public function all(): Collection
    {
        return InventoryItem::query()
            ->with('supplier')
            ->orderBy('name')
            ->get();
    }

    /**
     * Find an inventory item by UUID with supplier and stock movements loaded.
     */
    public function findById(string $id): ?InventoryItem
    {
        return InventoryItem::query()
            ->with(['supplier', 'stockMovements.user'])
            ->find($id);
    }

    /**
     * Create a new inventory item.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): InventoryItem
    {
        return InventoryItem::query()
            ->create($data)
            ->load('supplier');
    }

    /**
     * Update an existing inventory item.
     *
     * @param array<string, mixed> $data
     */
    public function update(InventoryItem $inventoryItem, array $data): InventoryItem
    {
        $inventoryItem->update($data);

        return $inventoryItem->load('supplier');
    }

    /**
     * Delete an inventory item.
     */
    public function delete(InventoryItem $inventoryItem): bool
    {
        return (bool) $inventoryItem->delete();
    }
}
