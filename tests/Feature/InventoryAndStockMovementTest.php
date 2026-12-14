<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\InventoryCategory;
use App\Enums\StockMovementType;
use App\Enums\UserRole;
use App\Models\InventoryItem;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests inventory items and stock movement operations.
 */
class InventoryAndStockMovementTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;

    /**
     * Seed roles and authenticate a staff user.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->staff = User::factory()->create();
        $this->staff->assignRole(UserRole::Staff->value);
    }

    /**
     * Verify inventory item creation with category enum and decimal quantities.
     */
    public function test_staff_can_create_inventory_item_and_record_stock_movements(): void
    {
        $this->actingAs($this->staff)->post(route('inventory-items.store'), [
            'category' => InventoryCategory::RawMaterials->value,
            'name' => 'Alcohol Swabs',
            'sku' => 'RAW-100',
            'unit' => 'box',
            'quantity' => 5.50,
            'min_quantity' => 1.50,
        ])->assertRedirect(route('inventory-items.index'));

        $item = InventoryItem::query()->where('sku', 'RAW-100')->firstOrFail();
        $this->assertSame(InventoryCategory::RawMaterials, $item->category);

        $this->actingAs($this->staff)->post(route('stock-movements.store'), [
            'inventory_item_id' => $item->id,
            'type' => StockMovementType::In->value,
            'quantity' => 2.25,
            'notes' => 'Restocked',
        ])->assertRedirect(route('stock-movements.index'));

        $this->assertSame('7.75', (string) $item->fresh()->quantity);
    }
}
