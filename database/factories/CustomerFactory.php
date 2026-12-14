<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Generates fake customer records for testing and seeding.
 *
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $firstNames = ['أحمد', 'محمد', 'محمود', 'مصطفى', 'إبراهيم', 'خالد', 'طارق', 'يوسف', 'فاطمة', 'مريم', 'سارة', 'منى', 'هبة', 'نورا', 'آية', 'ياسمين'];
        $lastNames = ['حسن', 'إبراهيم', 'السيد', 'علي', 'عبدالله', 'محمود', 'سمير', 'سالم', 'فاروق', 'جمال', 'كمال', 'عادل'];
        $areas = [
            'ديرب نجم - شارع النصر، الشرقية',
            'ديرب نجم - أمام مستشفى ديرب نجم، الشرقية',
            'ديرب نجم - حي المطحن، الشرقية',
            'الإبراهيمية - شارع الجمهورية، الشرقية',
            'الزقازيق - القومية، الشرقية',
            'ههيا - شارع البحر، الشرقية',
            'ديرب نجم - عزبة الصفيح، الشرقية',
        ];

        $prefix = fake()->randomElement(['010', '011', '012', '015']);

        return [
            'name' => fake()->randomElement($firstNames) . ' ' . fake()->randomElement($lastNames) . ' ' . fake()->randomElement($lastNames),
            'phone' => fake()->unique()->numerify($prefix . '########'),
            'email' => fake()->optional(0.6)->safeEmail(),
            'address' => fake()->randomElement($areas),
            'notes' => fake()->optional(0.4)->sentence(),
        ];
    }
}
