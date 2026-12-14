<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Generates fake supplier records for testing and seeding.
 *
 * @extends Factory<Supplier>
 */
class SupplierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'phone' => fake()->numerify('010########'),
            'email' => fake()->optional()->companyEmail(),
            'address' => fake()->address(),
            'contact_person' => fake()->name(),
            'is_active' => true,
        ];
    }
}
