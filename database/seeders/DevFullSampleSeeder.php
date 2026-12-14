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
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\HomeVisit;
use App\Models\InventoryItem;
use App\Models\Service;
use App\Models\Setting;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\SupplierPurchase;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\ExpiringSoonNotification;
use App\Notifications\HomeVisitAssignedNotification;
use App\Notifications\HomeVisitCompletedNotification;
use App\Notifications\LowStockNotification;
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

        // 2. ~45 Realistic Lab Services across 10 categories + 3 inactive services
        $serviceCatalog = [
            // Hematology
            ['hematology', 'صورة دم كاملة (CBC)', 'Complete Blood Count (CBC)', 'LAB-HEM-01', 150.00, true],
            ['hematology', 'سرعة ترسيب (ESR)', 'Erythrocyte Sedimentation Rate (ESR)', 'LAB-HEM-02', 90.00, true],
            ['hematology', 'خلايا شبكية (Reticulocytes)', 'Reticulocyte Count', 'LAB-HEM-03', 140.00, true],
            ['hematology', 'فصيلة الدم وعامل ريساس', 'Blood Group & Rh Factor', 'LAB-HEM-04', 80.00, true],
            ['hematology', 'فصل كهربائي للهيموجلوبين', 'Hemoglobin Electrophoresis', 'LAB-HEM-05', 450.00, false],
            // Biochemistry
            ['biochemistry', 'وظائف كبد كاملة (ALT/AST/Bilirubin)', 'Liver Function Tests (LFT)', 'LAB-BIO-01', 320.00, true],
            ['biochemistry', 'وظائف كلى كاملة (Urea/Creatinine)', 'Kidney Function Tests (KFT)', 'LAB-BIO-02', 260.00, true],
            ['biochemistry', 'دهون كاملة (Lipid Profile)', 'Lipid Profile', 'LAB-BIO-03', 280.00, true],
            ['biochemistry', 'حمض البوليك (Uric Acid)', 'Serum Uric Acid', 'LAB-BIO-04', 100.00, true],
            ['biochemistry', 'إنزيمات القلب (CK-MB / LDH)', 'Cardiac Enzymes', 'LAB-BIO-05', 350.00, true],
            ['biochemistry', 'بروتين كلي وألبيومين', 'Total Protein & Albumin', 'LAB-BIO-06', 160.00, true],
            ['biochemistry', 'أملاح الدم (Na / K / Cl)', 'Serum Electrolytes', 'LAB-BIO-07', 240.00, true],
            // Hormones
            ['hormones', 'هرمون الغدة الدرقية (TSH)', 'Thyroid Stimulating Hormone (TSH)', 'LAB-HOR-01', 240.00, true],
            ['hormones', 'هرمون الغدة الدرقية الحر (FT3 / FT4)', 'Free T3 & Free T4', 'LAB-HOR-02', 360.00, true],
            ['hormones', 'هرمون الحليب (Prolactin)', 'Serum Prolactin', 'LAB-HOR-03', 250.00, true],
            ['hormones', 'هرمون الذكورة (Testosterone)', 'Total Testosterone', 'LAB-HOR-04', 320.00, true],
            ['hormones', 'هرمونات الخصوبة (FSH / LH)', 'FSH & LH Panel', 'LAB-HOR-05', 420.00, true],
            ['hormones', 'كورتيزول الصباح', 'Morning Cortisol', 'LAB-HOR-06', 340.00, false],
            // Vitamins and Minerals
            ['vitamins_and_minerals', 'فيتامين د (Vitamin D)', '25-OH Vitamin D', 'LAB-VIT-01', 450.00, true],
            ['vitamins_and_minerals', 'فيتامين ب12 (Vitamin B12)', 'Vitamin B12', 'LAB-VIT-02', 380.00, true],
            ['vitamins_and_minerals', 'حديد ومخزون الحديد (Ferritin)', 'Serum Iron & Ferritin', 'LAB-VIT-03', 360.00, true],
            ['vitamins_and_minerals', 'كالسيوم كلي ومتأين', 'Total & Ionized Calcium', 'LAB-VIT-04', 180.00, true],
            ['vitamins_and_minerals', 'ماغنيسيوم وزنك', 'Serum Magnesium & Zinc', 'LAB-VIT-05', 290.00, true],
            // Immunology and Serology
            ['immunology_and_serology', 'بروتين سي التفاعلي (CRP)', 'C-Reactive Protein (CRP)', 'LAB-IMM-01', 150.00, true],
            ['immunology_and_serology', 'معامل الروماتويد (RF)', 'Rheumatoid Factor (RF)', 'LAB-IMM-02', 140.00, true],
            ['immunology_and_serology', 'مضاد الميكروب السبحي (ASOT)', 'Anti-Streptolysin O Titer', 'LAB-IMM-03', 140.00, true],
            ['immunology_and_serology', 'فيروس بي وسي (HBsAg / HCV)', 'Hepatitis B & C Screening', 'LAB-IMM-04', 320.00, true],
            ['immunology_and_serology', 'الأجسام المضادة للنواة (ANA)', 'Antinuclear Antibody (ANA)', 'LAB-IMM-05', 420.00, true],
            // Diabetes
            ['diabetes', 'سكر صائم (FBS)', 'Fasting Blood Sugar (FBS)', 'LAB-DIA-01', 80.00, true],
            ['diabetes', 'سكر فاطر بعد ساعتين (2hPP)', '2-Hour Postprandial Glucose', 'LAB-DIA-02', 80.00, true],
            ['diabetes', 'سكر تراكمي (HbA1c)', 'Hemoglobin A1c (HbA1c)', 'LAB-DIA-03', 220.00, true],
            ['diabetes', 'مقاومة الأنسولين (HOMA-IR)', 'Insulin Resistance (HOMA-IR)', 'LAB-DIA-04', 390.00, true],
            // Urine and Stool
            ['urine_and_stool', 'تحليل بول كامل', 'Complete Urine Analysis', 'LAB-URS-01', 70.00, true],
            ['urine_and_stool', 'تحليل براز كامل', 'Complete Stool Analysis', 'LAB-URS-02', 80.00, true],
            ['urine_and_stool', 'ميكروألبيومين في البول', 'Urine Microalbumin', 'LAB-URS-03', 190.00, true],
            ['urine_and_stool', 'جرثومة المعدة في البراز (H. Pylori)', 'H. Pylori Stool Antigen', 'LAB-URS-04', 250.00, true],
            // Coagulation
            ['coagulation', 'سيولة الدم (PT / INR)', 'Prothrombin Time (PT/INR)', 'LAB-COA-01', 140.00, true],
            ['coagulation', 'تجلط الدم الجزئي (PTT)', 'Activated Partial Thromboplastin Time', 'LAB-COA-02', 150.00, true],
            ['coagulation', 'دي دايمر (D-Dimer)', 'D-Dimer Quantitative', 'LAB-COA-03', 480.00, true],
            // Tumor Markers
            ['tumor_markers', 'دلالات أورام البروستاتا (PSA)', 'Total & Free PSA', 'LAB-TUM-01', 420.00, true],
            ['tumor_markers', 'دلالات أورام القولون (CEA)', 'Carcinoembryonic Antigen (CEA)', 'LAB-TUM-02', 450.00, true],
            ['tumor_markers', 'دلالات أورام المبيض (CA-125)', 'CA-125 Tumor Marker', 'LAB-TUM-03', 480.00, false],
            // Microbiology
            ['microbiology', 'مزرعة بول وحساسية', 'Urine Culture & Sensitivity', 'LAB-MIC-01', 260.00, true],
            ['microbiology', 'مزرعة دم وحساسية', 'Blood Culture & Sensitivity', 'LAB-MIC-02', 420.00, true],
            ['microbiology', 'مزرعة مسحة حلق', 'Throat Swab Culture', 'LAB-MIC-03', 240.00, true],
        ];

        $activeServices = collect();
        foreach ($serviceCatalog as [$cat, $ar, $en, $code, $price, $isActive]) {
            $svc = Service::query()->firstOrCreate(
                ['code' => $code],
                [
                    'category' => $cat,
                    'name_ar' => $ar,
                    'name_en' => $en,
                    'price' => $price,
                    'description' => $en . ' — ' . $ar,
                    'is_active' => $isActive,
                ]
            );
            if ($isActive) {
                $activeServices->push($svc);
            }
        }

        // 3. 60 Customers
        $customers = Customer::factory()->count(60)->create();

        // 4. 120 Home Visits across 6 months + today + upcoming days
        $homeVisitRepo = app(HomeVisitRepository::class);
        $pastStatuses = [
            HomeVisitStatus::Completed,
            HomeVisitStatus::Completed,
            HomeVisitStatus::Completed,
            HomeVisitStatus::Pending,
            HomeVisitStatus::Confirmed,
            HomeVisitStatus::Cancelled,
        ];

        for ($i = 0; $i < 120; $i++) {
            $customer = $customers->random();

            if ($i < 6) {
                // Today's bookings
                $status = $i < 3 ? HomeVisitStatus::Pending : HomeVisitStatus::Confirmed;
                $scheduledAt = Carbon::today()->setTime(10 + $i, 30);
            } elseif ($i < 14) {
                // Coming days bookings
                $status = $i % 2 === 0 ? HomeVisitStatus::Pending : HomeVisitStatus::Confirmed;
                $scheduledAt = Carbon::now()->addDays(fake()->numberBetween(1, 7))->setTime(fake()->numberBetween(9, 19), 0);
            } else {
                // Last 6 months bookings
                $status = $pastStatuses[$i % count($pastStatuses)];
                $scheduledAt = Carbon::now()->subDays(fake()->numberBetween(1, 175))->setTime(fake()->numberBetween(9, 20), fake()->randomElement([0, 15, 30, 45]));
            }

            $assignedStaff = ($status === HomeVisitStatus::Pending && $i % 3 === 0)
                ? null
                : $activeStaffUsers->random();

            $selectedServices = $activeServices->random(fake()->numberBetween(1, 4))->pluck('id')->all();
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

        // 5. 8 Suppliers + Purchases + Partial Expense Payments + Manual Lab Income + General Expenses
        $supplierNames = [
            'شركة الدلتا للمستلزمات الطبية',
            'مؤسسة النيل للكواشف المعملية',
            'الشرقية ميديكال للتجهيزات',
            'الأمل للتوريدات الطبية',
            'ميديكير إيجيبت',
            'المتحدة للأجهزة والتحاليل',
            'الرواد للكيماويات المعملية',
            'مصر للتشخيص المعملي',
        ];

        $suppliers = collect();
        foreach ($supplierNames as $name) {
            $suppliers->push(Supplier::factory()->create(['name' => $name]));
        }

        $financeUser = $accountantUser ?? $owner;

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

            $paymentAmount = round($totalPurchases * fake()->randomFloat(2, 0.40, 0.75), 2);
            Transaction::query()->create([
                'user_id' => $financeUser->id,
                'supplier_id' => $supplier->id,
                'type' => TransactionType::Expense,
                'amount' => $paymentAmount,
                'payment_method' => fake()->randomElement(['cash', 'bank_transfer']),
                'category' => 'supplier_payment',
                'description' => 'سداد جزئي للمورد: ' . $supplier->name,
                'transaction_date' => Carbon::now()->subDays(fake()->numberBetween(1, 30))->toDateString(),
            ]);
        }

        // Manual walk-in lab income transactions across 6 months
        for ($w = 0; $w < 18; $w++) {
            $monthOffset = $w % 6;
            $txDate = Carbon::now()->startOfMonth()->subMonths($monthOffset)->addDays(fake()->numberBetween(1, 25))->toDateString();
            Transaction::query()->create([
                'user_id' => $financeUser->id,
                'customer_id' => $customers->random()->id,
                'type' => TransactionType::Income,
                'amount' => fake()->randomFloat(2, 180, 950),
                'payment_method' => fake()->randomElement(['cash', 'card', 'vodafone_cash', 'bank_transfer']),
                'category' => 'lab_test',
                'description' => 'تحاليل داخل مقر المعمل',
                'transaction_date' => $txDate,
            ]);
        }

        // General expense transactions across 6 months
        $generalExpenses = [
            ['category' => 'rent', 'amount' => 4500.00, 'desc' => 'إيجار مقر المعمل'],
            ['category' => 'utilities', 'amount' => 950.00, 'desc' => 'فاتورة كهرباء ومياه'],
            ['category' => 'salaries', 'amount' => 9500.00, 'desc' => 'رواتب فريق العمل'],
            ['category' => 'supplies', 'amount' => 1200.00, 'desc' => 'مستلزمات تعقيم ونظافة'],
        ];

        for ($monthOffset = 5; $monthOffset >= 0; $monthOffset--) {
            $txDate = Carbon::now()->startOfMonth()->subMonths($monthOffset)->addDays(10)->toDateString();
            foreach ($generalExpenses as $exp) {
                Transaction::query()->create([
                    'user_id' => $financeUser->id,
                    'type' => TransactionType::Expense,
                    'amount' => $exp['amount'],
                    'payment_method' => 'cash',
                    'category' => $exp['category'],
                    'description' => $exp['desc'],
                    'transaction_date' => $txDate,
                ]);
            }
        }

        // 6. 40 Inventory Items across 3 categories + ~300 Stock Movements across 6 months
        $stockRepo = app(StockMovementRepository::class);
        $categories = [
            InventoryCategory::TestKits,
            InventoryCategory::Equipment,
            InventoryCategory::RawMaterials,
        ];

        for ($idx = 0; $idx < 40; $idx++) {
            $category = $categories[$idx % 3];
            $isLowStock = $idx < 6;
            $isExpiringSoon = $idx >= 6 && $idx < 12;
            $isExpired = $idx >= 12 && $idx < 15;

            $expiryDate = match (true) {
                $isExpired => Carbon::now()->subDays(fake()->numberBetween(3, 25))->toDateString(),
                $isExpiringSoon => Carbon::now()->addDays(fake()->numberBetween(4, 28))->toDateString(),
                $category === InventoryCategory::Equipment => null,
                default => Carbon::now()->addMonths(fake()->numberBetween(4, 18))->toDateString(),
            };

            $item = InventoryItem::query()->create([
                'supplier_id' => $suppliers->random()->id,
                'category' => $category,
                'name' => 'صنف معملي #' . ($idx + 1) . ' — ' . $category->label(),
                'sku' => sprintf('DEV-%04d', $idx + 1),
                'unit' => $category === InventoryCategory::Equipment ? 'piece' : 'box',
                'quantity' => 0,
                'min_quantity' => 15.0,
                'expiry_date' => $expiryDate,
            ]);

            // Record ~7-8 movements per item (~300 total)
            $inBase = $isLowStock ? 18.0 : 80.0;
            $stockRepo->create([
                'inventory_item_id' => $item->id,
                'user_id' => $activeStaffUsers->random()->id,
                'type' => StockMovementType::In,
                'quantity' => $inBase,
                'notes' => 'توريد رصيد افتتاحي',
            ]);

            for ($m = 0; $m < 6; $m++) {
                $outQty = $isLowStock ? 2.0 : (float) fake()->numberBetween(2, 6);
                $stockRepo->create([
                    'inventory_item_id' => $item->id,
                    'user_id' => $activeStaffUsers->random()->id,
                    'type' => StockMovementType::Out,
                    'quantity' => $outQty,
                    'notes' => 'صرف تشغيلي دوري',
                ]);
            }

            // Include an adjustment movement on a few items
            if ($idx % 10 === 0 && ! $isLowStock) {
                $stockRepo->create([
                    'inventory_item_id' => $item->id,
                    'user_id' => $owner->id,
                    'type' => StockMovementType::Adjustment,
                    'quantity' => 45.0,
                    'notes' => 'تسوية جرد فعلي',
                ]);
            }
        }

        // 7. 8 Message Campaigns across all statuses
        $campaignTemplates = [
            [CampaignStatus::Sent, 'باقة الفحص الشامل الشتوية', 'خصم 20% على باقة التحاليل الشاملة طوال الشهر.', 60, 56, 4, Carbon::now()->subDays(25)],
            [CampaignStatus::Sent, 'عرض تحاليل الغدة والفيتامينات', 'باقة TSH وفيتامين د بسعر خاص في فرع ديرب نجم.', 50, 48, 2, Carbon::now()->subDays(14)],
            [CampaignStatus::Sent, 'خدمة السحب المنزلي المجاني', 'اطلب زيارة منزلية لأسرتك مجاناً عند طلب باقة كبار السن.', 45, 43, 2, Carbon::now()->subDays(6)],
            [CampaignStatus::Sending, 'باقة متابعة السكري الشهرية', 'تحليل السكر التراكمي والصائم بسعر مخفض هذا الأسبوع.', 40, 22, 1, null],
            [CampaignStatus::Sending, 'فحص ما قبل الزواج', 'باقة تحاليل شاملة ومعتمدة بأحدث الأجهزة.', 30, 15, 0, null],
            [CampaignStatus::Draft, 'عرض تحاليل الأنيميا والحديد', 'صورة دم كاملة ومخزون الحديد بخصم 15%.', 35, 0, 0, null],
            [CampaignStatus::Draft, 'باقة صحة المرأة', 'تحاليل الهرمونات والفيتامينات بأسعار تنافسية.', 30, 0, 0, null],
            [CampaignStatus::Failed, 'تذكير نتائج التحاليل', 'تنبيه استلام النتائج عبر الواتساب.', 20, 4, 16, null],
        ];

        foreach ($campaignTemplates as [$status, $title, $msg, $recipients, $sent, $failed, $sentAt]) {
            Campaign::factory()->create([
                'created_by' => $owner->id,
                'title' => $title,
                'message' => $msg,
                'status' => $status,
                'recipients_count' => $recipients,
                'sent_count' => $sent,
                'failed_count' => $failed,
                'sent_at' => $sentAt,
            ]);
        }

        // 8. 25 Contact Messages (mix of read and unread)
        $contactRepo = app(ContactMessageRepository::class);
        for ($c = 0; $c < 25; $c++) {
            $contactRepo->create(
                ContactMessage::factory()->make([
                    'is_read' => $c < 10,
                ])->toArray()
            );
        }

        // 9. Additional notifications (low stock, expiring soon, and read/unread mix for owner & staff)
        $lowItem = InventoryItem::query()->whereColumn('quantity', '<=', 'min_quantity')->first();
        if ($lowItem !== null) {
            $owner->notify(new LowStockNotification($lowItem));
            foreach ($activeStaffUsers as $staffUser) {
                $staffUser->notify(new LowStockNotification($lowItem));
            }
        }

        $expiringItem = InventoryItem::query()->whereNotNull('expiry_date')->first();
        if ($expiringItem !== null) {
            $owner->notify(new ExpiringSoonNotification($expiringItem));
            foreach ($activeStaffUsers as $staffUser) {
                $staffUser->notify(new ExpiringSoonNotification($expiringItem));
            }
        }

        // Mark half of owner & staff notifications as read for a realistic mix
        $owner->notifications()->limit((int) floor($owner->notifications()->count() / 2))->update(['read_at' => now()]);
        foreach ($activeStaffUsers as $staffUser) {
            $staffUser->notifications()->limit(1)->update(['read_at' => now()]);
        }

        if ($this->command !== null) {
            $this->command->info('DevFullSampleSeeder completed. Development accounts (password: ' . self::DEV_PASSWORD . '):');
            foreach ($devAccounts as $acc) {
                $statusText = $acc['is_active'] ? 'active' : 'inactive';
                $this->command->line(" - {$acc['email']} ({$acc['role']->value}, {$statusText})");
            }

            $this->command->table(
                ['Table', 'Count'],
                [
                    ['users', User::query()->count()],
                    ['services', Service::query()->count()],
                    ['customers', Customer::query()->count()],
                    ['home_visits', HomeVisit::query()->count()],
                    ['suppliers', Supplier::query()->count()],
                    ['supplier_purchases', SupplierPurchase::query()->count()],
                    ['inventory_items', InventoryItem::query()->count()],
                    ['stock_movements', StockMovement::query()->count()],
                    ['transactions', Transaction::query()->count()],
                    ['campaigns', Campaign::query()->count()],
                    ['contact_messages', ContactMessage::query()->count()],
                    ['settings', Setting::query()->count()],
                    ['notifications', \Illuminate\Notifications\DatabaseNotification::query()->count()],
                ]
            );
        }
    }
}
