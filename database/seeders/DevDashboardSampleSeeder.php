<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\HomeVisitStatus;
use App\Enums\InventoryCategory;
use App\Enums\TransactionType;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\HomeVisit;
use App\Models\InventoryItem;
use App\Models\Service;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * DEVELOPMENT ONLY — Sample data for reviewing Stage D dashboard & contact messages.
 *
 * Sample data to remove before production.
 * Do NOT call this seeder from DatabaseSeeder unless explicitly requested.
 */
class DevDashboardSampleSeeder extends Seeder
{
    /**
     * Run the development-only sample database seeds.
     */
    public function run(): void
    {
        // Sample data to remove before production.
        $user = User::query()->first() ?? User::factory()->create();
        $supplier = Supplier::query()->first() ?? Supplier::factory()->create([
            'name' => 'Delta Medical Supplies',
        ]);

        $customers = Customer::query()->take(2)->get();
        if ($customers->isEmpty()) {
            $customers = collect([
                Customer::query()->create([
                    'name' => 'Ahmed Hassan',
                    'phone' => '01012345678',
                    'email' => 'ahmed.sample@example.com',
                    'address' => 'Diarb Negm, Sharqia',
                ]),
                Customer::query()->create([
                    'name' => 'Mona El-Sayed',
                    'phone' => '01098765432',
                    'email' => 'mona.sample@example.com',
                    'address' => 'Al-Ibrahimiya, Sharqia',
                ]),
            ]);
        }

        $services = Service::query()->where('is_active', true)->take(2)->get();
        if ($services->isEmpty()) {
            $services = Service::factory()->count(2)->create(['is_active' => true]);
        }

        // Sample bookings (including today's bookings)
        $bookingDates = [
            Carbon::today()->setTime(10, 30),
            Carbon::today()->setTime(14, 0),
            Carbon::now()->subDays(2)->setTime(11, 0),
        ];
        $statuses = [
            HomeVisitStatus::Pending,
            HomeVisitStatus::Confirmed,
            HomeVisitStatus::Completed,
        ];

        foreach ($bookingDates as $index => $scheduledAt) {
            $customer = $customers[$index % $customers->count()];
            $visit = HomeVisit::query()->create([
                'customer_id' => $customer->id,
                'staff_id' => $user->id,
                'address' => $customer->address ?? 'Diarb Negm, Sharqia',
                'scheduled_at' => $scheduledAt,
                'status' => $statuses[$index],
                'notes' => 'Sample home visit booking for review.',
            ]);

            $pivot = [];
            foreach ($services as $service) {
                $pivot[$service->id] = ['price' => (string) $service->price];
            }
            $visit->services()->sync($pivot);
        }

        // Sample income and expense transactions across the last 6 months
        for ($offset = 5; $offset >= 0; $offset--) {
            $date = Carbon::now()->startOfMonth()->subMonths($offset)->addDays(5);

            Transaction::query()->create([
                'user_id' => $user->id,
                'type' => TransactionType::Income,
                'amount' => 4500 + ($offset * 350),
                'payment_method' => 'cash',
                'category' => 'lab_test',
                'description' => 'Sample monthly lab income',
                'transaction_date' => $date->toDateString(),
            ]);

            Transaction::query()->create([
                'user_id' => $user->id,
                'type' => TransactionType::Expense,
                'amount' => 1800 + ($offset * 150),
                'payment_method' => 'bank_transfer',
                'category' => 'supplier_payment',
                'description' => 'Sample monthly reagent expense',
                'transaction_date' => $date->copy()->addDays(2)->toDateString(),
            ]);
        }

        // Sample low-stock and healthy inventory items
        InventoryItem::query()->create([
            'supplier_id' => $supplier->id,
            'category' => InventoryCategory::TestKits,
            'name' => 'CBC Diluent Solution',
            'sku' => 'DEV-LOW-001',
            'unit' => 'bottle',
            'quantity' => 2,
            'min_quantity' => 5,
            'expiry_date' => Carbon::now()->addMonths(6)->toDateString(),
        ]);

        InventoryItem::query()->create([
            'supplier_id' => $supplier->id,
            'category' => InventoryCategory::RawMaterials,
            'name' => 'EDTA Blood Tubes',
            'sku' => 'DEV-LOW-002',
            'unit' => 'box',
            'quantity' => 3,
            'min_quantity' => 10,
            'expiry_date' => Carbon::now()->addMonths(10)->toDateString(),
        ]);

        InventoryItem::query()->create([
            'supplier_id' => $supplier->id,
            'category' => InventoryCategory::RawMaterials,
            'name' => 'Sterile Alcohol Swabs',
            'sku' => 'DEV-OK-003',
            'unit' => 'box',
            'quantity' => 40,
            'min_quantity' => 10,
            'expiry_date' => Carbon::now()->addMonths(12)->toDateString(),
        ]);

        // Sample contact messages (unread and read)
        ContactMessage::query()->create([
            'name' => 'Khaled Mahmoud',
            'phone' => '01011122233',
            'email' => 'khaled.sample@example.com',
            'message' => 'Hello, I would like to ask about fasting hours for a lipid profile test.',
            'is_read' => false,
        ]);

        ContactMessage::query()->create([
            'name' => 'Nourhan Ali',
            'phone' => '01122334455',
            'email' => null,
            'message' => 'Can I book a home blood-draw visit for tomorrow morning in Diarb Negm?',
            'is_read' => false,
        ]);

        ContactMessage::query()->create([
            'name' => 'Tarek Ibrahim',
            'phone' => '01233445566',
            'email' => 'tarek.sample@example.com',
            'message' => 'Thank you for the fast CBC test results.',
            'is_read' => true,
        ]);
    }
}
