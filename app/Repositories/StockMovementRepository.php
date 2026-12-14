<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\StockMovementType;
use App\Models\InventoryItem;
use App\Models\StockMovement;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Handles database operations for inventory stock movements.
 */
class StockMovementRepository
{
    /**
     * Get paginated stock movements with item and user eager loaded.
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return StockMovement::query()
            ->with(['inventoryItem', 'user'])
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Find a stock movement by UUID with related models loaded.
     */
    public function findById(string $id): ?StockMovement
    {
        return StockMovement::query()
            ->with(['inventoryItem', 'user'])
            ->find($id);
    }

    /**
     * Record a stock movement and update the inventory item quantity.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): StockMovement
    {
        return DB::transaction(function () use ($data): StockMovement {
            $movement = StockMovement::query()->create($data);
            $item = InventoryItem::query()->lockForUpdate()->findOrFail($movement->inventory_item_id);

            $delta = match ($movement->type) {
                StockMovementType::In => (float) $movement->quantity,
                StockMovementType::Out => -((float) $movement->quantity),
                StockMovementType::Adjustment => (float) $movement->quantity - (float) $item->quantity,
            };

            $item->update([
                'quantity' => max(0, (float) $item->quantity + $delta),
            ]);

            return $movement->load(['inventoryItem', 'user']);
        });
    }

    /**
     * Update an existing stock movement record.
     *
     * @param array<string, mixed> $data
     */
    public function update(StockMovement $stockMovement, array $data): StockMovement
    {
        $stockMovement->update($data);

        return $stockMovement->load(['inventoryItem', 'user']);
    }

    /**
     * Delete a stock movement record.
     */
    public function delete(StockMovement $stockMovement): bool
    {
        return (bool) $stockMovement->delete();
    }
}
