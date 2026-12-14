<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\HomeVisit;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeds sample home blood-draw visits with attached services.
 */
class HomeVisitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customer = Customer::query()->first() ?? Customer::factory()->create();
        $staff = User::query()->first() ?? User::factory()->create();
        $services = Service::query()->take(2)->get();

        if ($services->isEmpty()) {
            $services = Service::factory()->count(2)->create();
        }

        $visit = HomeVisit::factory()->create([
            'customer_id' => $customer->id,
            'staff_id' => $staff->id,
        ]);

        $pivot = [];
        foreach ($services as $service) {
            $pivot[$service->id] = ['price' => (string) $service->price];
        }

        $visit->services()->sync($pivot);
    }
}
