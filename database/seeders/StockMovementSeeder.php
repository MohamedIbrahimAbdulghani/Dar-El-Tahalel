<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\InventoryItem;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeds sample inventory stock movements.
 */
class StockMovementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $item = InventoryItem::query()->first() ?? InventoryItem::factory()->create();
        $user = User::query()->first() ?? User::factory()->create();

        StockMovement::factory()->count(5)->create([
            'inventory_item_id' => $item->id,
            'user_id' => $user->id,
        ]);
    }
}
