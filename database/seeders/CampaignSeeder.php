<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeds sample bulk customer message campaigns.
 */
class CampaignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::query()->first() ?? User::factory()->create();

        Campaign::factory()->count(3)->create([
            'created_by' => $user->id,
        ]);
    }
}
