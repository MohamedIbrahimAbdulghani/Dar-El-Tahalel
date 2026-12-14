<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Generates fake financial transaction records for testing and seeding.
 *
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'customer_id' => null,
            'supplier_id' => null,
            'home_visit_id' => null,
            'type' => fake()->randomElement(TransactionType::cases()),
            'amount' => fake()->randomFloat(2, 50, 5000),
            'payment_method' => fake()->randomElement(['cash', 'bank_transfer', 'vodafone_cash', 'card']),
            'category' => fake()->randomElement(['lab_test', 'home_visit', 'supplier_payment', 'utilities']),
            'description' => fake()->optional()->sentence(),
            'transaction_date' => fake()->date(),
        ];
    }
}
