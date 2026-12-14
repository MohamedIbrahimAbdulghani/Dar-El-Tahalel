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
        $prefix = fake()->randomElement(['010', '011', '012', '015']);

        return [
            'name' => fake()->company(),
            'phone' => fake()->numerify($prefix . '########'),
            'email' => fake()->optional()->companyEmail(),
            'address' => fake()->randomElement([
                'الزقازيق - شارع الجلاء، الشرقية',
                'ديرب نجم - شارع الثورة، الشرقية',
                'القاهرة - مدينة نصر، المنطقة الطبية',
                'المنصورة - شارع الجيش، الدقهلية',
            ]),
            'contact_person' => fake()->randomElement(['أ. كريم عادل', 'م. طارق نبيل', 'د. سلمى أشرف', 'أ. حسام الدين', 'أ. نادر شوقي']),
            'is_active' => true,
        ];
    }
}
