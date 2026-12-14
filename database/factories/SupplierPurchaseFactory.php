<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Supplier;
use App\Models\SupplierPurchase;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Generates fake supplier purchase records for testing and seeding.
 *
 * @extends Factory<SupplierPurchase>
 */
class SupplierPurchaseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'supplier_id' => Supplier::factory(),
            'amount' => fake()->randomFloat(2, 500, 20000),
            'purchase_date' => fake()->date(),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
