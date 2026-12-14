<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\StockMovementType;
use App\Models\InventoryItem;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Generates fake stock movement records for testing and seeding.
 *
 * @extends Factory<StockMovement>
 */
class StockMovementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'inventory_item_id' => InventoryItem::factory(),
            'user_id' => User::factory(),
            'type' => fake()->randomElement(StockMovementType::cases()),
            'quantity' => fake()->randomFloat(2, 1, 50),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
