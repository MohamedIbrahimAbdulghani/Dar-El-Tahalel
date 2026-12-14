<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\InventoryCategory;
use App\Models\InventoryItem;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Generates fake inventory item records for testing and seeding.
 *
 * @extends Factory<InventoryItem>
 */
class InventoryItemFactory extends Factory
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
            'category' => fake()->randomElement(InventoryCategory::cases()),
            'name' => fake()->words(2, true),
            'sku' => strtoupper(fake()->unique()->bothify('INV-####??')),
            'unit' => fake()->randomElement(['box', 'kit', 'bottle', 'piece']),
            'quantity' => fake()->randomFloat(2, 10, 500),
            'min_quantity' => fake()->randomFloat(2, 5, 20),
            'expiry_date' => fake()->optional()->dateTimeBetween('+1 month', '+2 years'),
        ];
    }
}
