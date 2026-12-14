<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\HomeVisitStatus;
use App\Models\Customer;
use App\Models\HomeVisit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Generates fake home visit records for testing and seeding.
 *
 * @extends Factory<HomeVisit>
 */
class HomeVisitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'staff_id' => User::factory(),
            'address' => fake()->address(),
            'scheduled_at' => fake()->dateTimeBetween('now', '+7 days'),
            'status' => fake()->randomElement(HomeVisitStatus::cases()),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
