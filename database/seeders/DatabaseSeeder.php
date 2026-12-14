<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Orchestrates all database seeders for Dar El-Tahalel.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            SettingSeeder::class,
            UserSeeder::class,
            CustomerSeeder::class,
            ServiceSeeder::class,
            HomeVisitSeeder::class,
            SupplierSeeder::class,
            SupplierPurchaseSeeder::class,
            InventoryItemSeeder::class,
            StockMovementSeeder::class,
            TransactionSeeder::class,
            CampaignSeeder::class,
            ContactMessageSeeder::class,
        ]);
    }
}
