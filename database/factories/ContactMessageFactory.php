<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Generates fake contact message records for testing and seeding.
 *
 * @extends Factory<ContactMessage>
 */
class ContactMessageFactory extends Factory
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
            'name' => fake()->randomElement(['أحمد سعيد', 'منى عبدالحميد', 'هشام فؤاد', 'ريم مصطفى', 'ياسر كمال', 'نهى صلاح']),
            'phone' => fake()->numerify($prefix . '########'),
            'email' => fake()->optional()->safeEmail(),
            'message' => fake()->randomElement([
                'هل تتوفر خدمة سحب العينات المنزلية صباحاً في ديرب نجم؟',
                'أرغب في الاستفسار عن سعر تحليل صورة الدم الكاملة ووظائف الكبد.',
                'متى تظهر نتائج تحليل السكر التراكمي؟',
                'هل يوجد باقة تحاليل شاملة لكبار السن؟',
                'نحتاج زيارة منزلية غداً الساعة العاشرة صباحاً لوالدتي.',
            ]),
            'is_read' => false,
        ];
    }
}
