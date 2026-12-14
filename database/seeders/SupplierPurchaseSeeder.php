<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Supplier;
use App\Models\SupplierPurchase;
use Illuminate\Database\Seeder;

/**
 * Seeds sample supplier purchase invoices.
 */
class SupplierPurchaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $supplier = Supplier::query()->first() ?? Supplier::factory()->create();

        SupplierPurchase::factory()->count(3)->create([
            'supplier_id' => $supplier->id,
        ]);
    }
}
