<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Generates fake laboratory service records for testing and seeding.
 *
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category' => fake()->randomElement(['Hematology', 'Biochemistry', 'Microbiology', 'Hormones']),
            'name_ar' => 'تحليل ' . fake()->word(),
            'name_en' => fake()->words(2, true) . ' Test',
            'code' => strtoupper(fake()->unique()->bothify('LAB-###??')),
            'price' => fake()->randomFloat(2, 50, 1500),
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }
}
