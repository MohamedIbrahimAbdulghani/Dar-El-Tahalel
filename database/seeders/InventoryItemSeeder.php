<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\InventoryItem;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

/**
 * Seeds sample inventory items.
 */
class InventoryItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $supplier = Supplier::query()->first() ?? Supplier::factory()->create();

        InventoryItem::factory()->count(8)->create([
            'supplier_id' => $supplier->id,
        ]);
    }
}
