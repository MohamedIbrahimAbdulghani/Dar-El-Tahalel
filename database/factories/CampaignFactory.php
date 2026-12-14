<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\CampaignStatus;
use App\Models\Campaign;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Generates fake bulk message campaign records for testing and seeding.
 *
 * @extends Factory<Campaign>
 */
class CampaignFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'created_by' => User::factory(),
            'title' => fake()->sentence(3),
            'message' => fake()->paragraph(),
            'audience_type' => fake()->randomElement(['all_customers', 'recent_visitors', 'home_visit_customers']),
            'status' => fake()->randomElement(CampaignStatus::cases()),
            'recipients_count' => fake()->numberBetween(10, 500),
            'sent_count' => 0,
            'failed_count' => 0,
            'sent_at' => null,
        ];
    }
}
