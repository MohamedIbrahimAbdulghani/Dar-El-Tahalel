<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\CampaignStatus;
use App\Enums\HomeVisitStatus;
use App\Enums\InventoryCategory;
use App\Enums\StockMovementType;
use App\Enums\TransactionType;
use App\Enums\UserRole;
use App\Models\Campaign;
use App\Models\Customer;
use App\Models\InventoryItem;
use App\Models\Service;
use App\Models\Supplier;
use App\Models\SupplierPurchase;
use App\Models\Transaction;
use App\Models\User;
use App\Repositories\ContactMessageRepository;
use App\Repositories\HomeVisitRepository;
use App\Repositories\StockMovementRepository;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * DEVELOPMENT ONLY — Comprehensive reproducible Faker sample data across all modules.
 *
 * Sample data to remove before production.
 * Do NOT call this seeder from DatabaseSeeder. Run manually with:
 * php artisan db:seed --class=DevFullSampleSeeder
 */
class DevFullSampleSeeder extends Seeder
{
    private const DEV_PASSWORD = 'password';

    /**
     * Run the development-only sample database seeds.
     */
    public function run(): void
    {
        // Sample data to remove before production.
        fake()->seed(20261214);
        mt_srand(20261214);

        $this->call([
            RoleSeeder::class,
            SettingSeeder::class,
            UserSeeder::class,
        ]);

        $owner = User::query()
            ->where('is_active', true)
            ->whereHas('roles', fn ($q) => $q->where('name', UserRole::Owner->value))
            ->firstOrFail();

        // 1. Sample Users (1 active accountant, 2 active staff, 1 inactive staff)
        $devAccounts = [
            [
                'email' => 'accountant.dev@dareltahalel.com',
                'name' => 'أ. محمود الشافعي',
                'phone' => '01011002201',
                'is_active' => true,
                'role' => UserRole::Accountant,
            ],
            [
                'email' => 'staff1.dev@dareltahalel.com',
                'name' => 'د. سارة منصور',
                'phone' => '01011002202',
                'is_active' => true,
                'role' => UserRole::Staff,
            ],
            [
                'email' => 'staff2.dev@dareltahalel.com',
                'name' => 'أ. عمر عبدالرحمن',
                'phone' => '01011002203',
                'is_active' => true,
                'role' => UserRole::Staff,
            ],
            [
                'email' => 'staff.inactive@dareltahalel.com',
                'name' => 'أ. كريم سامي (غير نشط)',
                'phone' => '01011002204',
                'is_active' => false,
                'role' => UserRole::Staff,
            ],
        ];

        $activeStaffUsers = collect();
        $accountantUser = null;

        foreach ($devAccounts as $acc) {
            $user = User::query()->firstOrCreate(
                ['email' => $acc['email']],
                [
                    'name' => $acc['name'],
                    'phone' => $acc['phone'],
                    'password' => Hash::make(self::DEV_PASSWORD),
                    'is_active' => $acc['is_active'],
                ]
            );
            $user->syncRoles([$acc['role']->value]);

            if ($acc['role'] === UserRole::Accountant) {
                $accountantUser = $user;
            } elseif ($acc['is_active']) {
                $activeStaffUsers->push($user);
            }
        }

        // 2. Realistic Lab Services (Arabic & English)
        $serviceCatalog = [
            ['category' => 'Hematology', 'name_ar' => 'صورة دم كاملة (CBC)', 'name_en' => 'Complete Blood Count (CBC)', 'code' => 'LAB-CBC', 'price' => 150.00],
            ['category' => 'Biochemistry', 'name_ar' => 'سكر صائم (FBS)', 'name_en' => 'Fasting Blood Sugar (FBS)', 'code' => 'LAB-FBS', 'price' => 80.00],
            ['category' => 'Biochemistry', 'name_ar' => 'سكر تراكمي (HbA1c)', 'name_en' => 'Hemoglobin A1c (HbA1c)', 'code' => 'LAB-HBA1C', 'price' => 220.00],
            ['category' => 'Biochemistry', 'name_ar' => 'وظائف كبد كاملة', 'name_en' => 'Liver Function Tests (LFT)', 'code' => 'LAB-LFT', 'price' => 320.00],
            ['category' => 'Biochemistry', 'name_ar' => 'وظائف كلى كاملة', 'name_en' => 'Kidney Function Tests (KFT)', 'code' => 'LAB-KFT', 'price' => 260.00],
            ['category' => 'Biochemistry', 'name_ar' => 'دهون كاملة (Lipid Profile)', 'name_en' => 'Lipid Profile', 'code' => 'LAB-LIPID', 'price' => 280.00],
            ['category' => 'Hormones', 'name_ar' => 'هرمون الغدة الدرقية (TSH)', 'name_en' => 'Thyroid Stimulating Hormone (TSH)', 'code' => 'LAB-TSH', 'price' => 240.00],
            ['category' => 'Vitamins', 'name_ar' => 'فيتامين د (Vitamin D)', 'name_en' => '25-OH Vitamin D', 'code' => 'LAB-VITD', 'price' => 450.00],
            ['category' => 'Microbiology', 'name_ar' => 'تحليل بول كامل', 'name_en' => 'Complete Urine Analysis', 'code' => 'LAB-URINE', 'price' => 70.00],
            ['category' => 'Hematology', 'name_ar' => 'سرعة ترسيب (ESR)', 'name_en' => 'Erythrocyte Sedimentation Rate (ESR)', 'code' => 'LAB-ESR', 'price' => 90.00],
            ['category' => 'Biochemistry', 'name_ar' => 'حديد ومخزون الحديد (Ferritin)', 'name_en' => 'Serum Iron & Ferritin', 'code' => 'LAB-FERR', 'price' => 360.00],
            ['category' => 'Coagulation', 'name_ar' => 'سيولة الدم (PT / INR)', 'name_en' => 'Prothrombin Time (PT/INR)', 'code' => 'LAB-PT', 'price' => 140.00],
        ];

        $services = collect();
        foreach ($serviceCatalog as $item) {
            $services->push(Service::query()->firstOrCreate(
                ['code' => $item['code']],
                [
                    'category' => $item['category'],
                    'name_ar' => $item['name_ar'],
                    'name_en' => $item['name_en'],
                    'price' => $item['price'],
                    'description' => $item['name_en'] . ' — ' . $item['name_ar'],
                    'is_active' => true,
                ]
            ));
        }

        // 3. 40 Customers
        $customers = Customer::factory()->count(40)->create();

        // 4. 80 Home Visits across the last 6 months in all 4 statuses
        $homeVisitRepo = app(HomeVisitRepository::class);
        $statuses = [
            HomeVisitStatus::Completed,
            HomeVisitStatus::Completed,
            HomeVisitStatus::Pending,
            HomeVisitStatus::Confirmed,
            HomeVisitStatus::Cancelled,
        ];

        for ($i = 0; $i < 80; $i++) {
            $customer = $customers->random();
            $status = $statuses[$i % count($statuses)];
            $daysAgo = $i < 4 ? 0 : fake()->numberBetween(1, 175);
            $scheduledAt = Carbon::now()->subDays($daysAgo)->setTime(fake()->numberBetween(9, 20), fake()->randomElement([0, 15, 30, 45]));
            $assignedStaff = $status === HomeVisitStatus::Pending && $i % 3 === 0
                ? null
                : $activeStaffUsers->random();

            $selectedServices = $services->random(fake()->numberBetween(1, 4))->pluck('id')->all();
            $actor = $activeStaffUsers->random();

            $homeVisitRepo->create(
                data: [
                    'customer_id' => $customer->id,
                    'staff_id' => $assignedStaff?->id,
                    'address' => $customer->address ?? 'ديرب نجم، الشرقية',
                    'scheduled_at' => $scheduledAt,
                    'status' => $status,
                    'notes' => fake()->optional(0.5)->randomElement([
                        'المريض صائم 12 ساعة.',
                        'يرجى الاتصال قبل الوصول بنصف ساعة.',
                        'عينة صباحية لكبار السن.',
                    ]),
                ],
                serviceIds: $selectedServices,
                actorUserId: $actor->id,
                transactionDate: $scheduledAt->toDateString(),
            );
        }

        // 5. 6 Suppliers, Supplier Purchases, Supplier Payments, and General Expenses
        $supplierNames = [
            'شركة الدلتا للمستلزمات الطبية',
            'مؤسسة النيل للكواشف المعملية',
            'الشرقية ميديكال للتجهيزات',
            'الأمل للتوريدات الطبية',
            'ميديكير إيجيبت',
            'المتحدة للأجهزة والتحاليل',
        ];

        $suppliers = collect();
        foreach ($supplierNames as $name) {
            $suppliers->push(Supplier::factory()->create(['name' => $name]));
        }

        $expenseUser = $accountantUser ?? $owner;

        foreach ($suppliers as $supplier) {
            $totalPurchases = 0.0;
            $purchaseCount = fake()->numberBetween(2, 3);
            for ($p = 0; $p < $purchaseCount; $p++) {
                $amount = fake()->randomFloat(2, 2000, 7500);
                $totalPurchases += $amount;
                SupplierPurchase::factory()->create([
                    'supplier_id' => $supplier->id,
                    'amount' => $amount,
                    'purchase_date' => Carbon::now()->subDays(fake()->numberBetween(5, 160))->toDateString(),
                    'notes' => 'توريد كواشف ومستلزمات معملية',
                ]);
            }

            // Pay 40% to 75% so every supplier retains a realistic remaining balance
            $paymentAmount = round($totalPurchases * fake()->randomFloat(2, 0.40, 0.75), 2);
            Transaction::query()->create([
                'user_id' => $expenseUser->id,
                'supplier_id' => $supplier->id,
                'type' => TransactionType::Expense,
                'amount' => $paymentAmount,
                'payment_method' => fake()->randomElement(['cash', 'bank_transfer']),
                'category' => 'supplier_payment',
                'description' => 'سداد جزئي للمورد: ' . $supplier->name,
                'transaction_date' => Carbon::now()->subDays(fake()->numberBetween(1, 30))->toDateString(),
            ]);
        }

        // General expense transactions across last 6 months (rent, electricity, salaries)
        $generalExpenses = [
            ['category' => 'rent', 'amount' => 4500.00, 'desc' => 'إيجار مقر المعمل'],
            ['category' => 'utilities', 'amount' => 950.00, 'desc' => 'فاتورة كهرباء ومياه'],
            ['category' => 'salaries', 'amount' => 9500.00, 'desc' => 'رواتب فريق العمل'],
        ];

        for ($monthOffset = 5; $monthOffset >= 0; $monthOffset--) {
            $txDate = Carbon::now()->startOfMonth()->subMonths($monthOffset)->addDays(10)->toDateString();
            foreach ($generalExpenses as $exp) {
                Transaction::query()->create([
                    'user_id' => $expenseUser->id,
                    'type' => TransactionType::Expense,
                    'amount' => $exp['amount'],
                    'payment_method' => 'cash',
                    'category' => $exp['category'],
                    'description' => $exp['desc'],
                    'transaction_date' => $txDate,
                ]);
            }
        }

        // 6. 30 Inventory Items across test_kits, equipment, raw_materials + matching StockMovements
        $stockRepo = app(StockMovementRepository::class);
        $categories = [
            InventoryCategory::TestKits,
            InventoryCategory::Equipment,
            InventoryCategory::RawMaterials,
        ];

        $itemNames = [
            'كيت تحليل CBC', 'كيت تحليل السكر', 'كيت الكوليسترول', 'كيت وظائف الكبد ALT',
            'كيت وظائف الكلى Creatinine', 'كيت TSH هرمونات', 'كيت فيتامين د', 'أنابيب EDTA بنفسجي',
            'أنابيب سيروم حمراء', 'أنابيب صوديوم سترات', 'سرنجات 5 مل', 'سرنجات 3 مل',
            'قفازات طبية لاتكس', 'شرائط تحليل بول', 'كحول طبي 70%', 'قطن طبي معقم',
            'أطراف ماصة زرقاء', 'أطراف ماصة صفراء', 'شرائح مجهرية زجاجية', 'أغطية شرائح ميكروسكوب',
            'جهاز طرد مركزي', 'ماصة أوتوماتيك 100-1000', 'كيت HbA1c', 'كيت Ferritin',
            'كيت CRP', 'كيت حمض البوليك', 'كيت البيليروبين', 'عبوات جمع عينات بول',
            'عبوات جمع عينات براز', 'بلاستر طبي لاصق',
        ];

        foreach ($itemNames as $index => $itemName) {
            $category = $categories[$index % 3];
            $isLowStock = $index < 5;
            $isExpiringSoon = $index >= 5 && $index < 10;

            $minQty = 15.0;
            $inQty = $isLowStock ? 18.0 : (float) fake()->numberBetween(40, 120);
            $outQty = $isLowStock ? (float) fake()->numberBetween(6, 12) : (float) fake()->numberBetween(5, 25);

            $item = InventoryItem::query()->create([
                'supplier_id' => $suppliers->random()->id,
                'category' => $category,
                'name' => $itemName,
                'sku' => sprintf('DEV-%04d', $index + 1),
                'unit' => $category === InventoryCategory::Equipment ? 'piece' : 'box',
                'quantity' => 0,
                'min_quantity' => $minQty,
                'expiry_date' => $isExpiringSoon
                    ? Carbon::now()->addDays(fake()->numberBetween(5, 28))->toDateString()
                    : ($category === InventoryCategory::Equipment ? null : Carbon::now()->addMonths(fake()->numberBetween(4, 18))->toDateString()),
            ]);

            $stockRepo->create([
                'inventory_item_id' => $item->id,
                'user_id' => $activeStaffUsers->random()->id,
                'type' => StockMovementType::In,
                'quantity' => $inQty,
                'notes' => 'رصيد توريد ابتدائي',
            ]);

            $stockRepo->create([
                'inventory_item_id' => $item->id,
                'user_id' => $activeStaffUsers->random()->id,
                'type' => StockMovementType::Out,
                'quantity' => $outQty,
                'notes' => 'صرف للاستخدام اليومي بالمعمل',
            ]);
        }

        // 7. 15 Contact Messages (mix of read and unread; also triggers NewContactMessageNotification)
        $contactRepo = app(ContactMessageRepository::class);
        for ($m = 0; $m < 15; $m++) {
            $contactRepo->create(
                \App\Models\ContactMessage::factory()->make([
                    'is_read' => $m < 6,
                ])->toArray()
            );
        }

        // 8. 2 Sample Campaigns
        Campaign::factory()->create([
            'created_by' => $owner->id,
            'title' => 'باقة الفحص الشامل الشتوية',
            'message' => 'خصم 20% على باقة التحاليل الشاملة طوال الشهر في معمل دار التحاليل.',
            'status' => CampaignStatus::Sent,
            'recipients_count' => 40,
            'sent_count' => 38,
            'failed_count' => 2,
            'sent_at' => Carbon::now()->subDays(12),
        ]);

        Campaign::factory()->create([
            'created_by' => $owner->id,
            'title' => 'تذكير متابعة مرضى السكري',
            'message' => 'احجز زيارة منزلية لتحليل السكر التراكمي والصائم بسهولة.',
            'status' => CampaignStatus::Draft,
            'recipients_count' => 25,
            'sent_count' => 0,
            'failed_count' => 0,
            'sent_at' => null,
        ]);

        if ($this->command !== null) {
            $this->command->info('DevFullSampleSeeder completed. Development accounts (password: ' . self::DEV_PASSWORD . '):');
            foreach ($devAccounts as $acc) {
                $statusText = $acc['is_active'] ? 'active' : 'inactive';
                $this->command->line(" - {$acc['email']} ({$acc['role']->value}, {$statusText})");
            }
        }
    }
}
