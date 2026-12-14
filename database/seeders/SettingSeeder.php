<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Seeds the laboratory contact and profile settings.
 */
class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'phone' => '01090696933',
            'address_ar' => 'الشرقية، ديرب نجم، أمام مستشفى ديرب نجم',
            'address_en' => 'Sharqia, Diarb Negm, in front of Diarb Negm Hospital',
            'facebook_url' => 'https://www.facebook.com/dareltahalel',
            'working_hours' => null,
        ];

        foreach ($settings as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
