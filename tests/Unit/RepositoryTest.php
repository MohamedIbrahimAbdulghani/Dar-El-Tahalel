<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\CampaignStatus;
use App\Enums\HomeVisitStatus;
use App\Enums\InventoryCategory;
use App\Enums\StockMovementType;
use App\Enums\TransactionType;
use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\InventoryItem;
use App\Models\Service;
use App\Models\Supplier;
use App\Models\User;
use App\Repositories\CampaignRepository;
use App\Repositories\ContactMessageRepository;
use App\Repositories\CustomerRepository;
use App\Repositories\HomeVisitRepository;
use App\Repositories\InventoryItemRepository;
use App\Repositories\ServiceRepository;
use App\Repositories\SettingRepository;
use App\Repositories\StockMovementRepository;
use App\Repositories\SupplierPurchaseRepository;
use App\Repositories\SupplierRepository;
use App\Repositories\TransactionRepository;
use App\Repositories\UserRepository;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Verifies repository operations, UUID primary keys, soft deletes, and calculations.
 */
class RepositoryTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Seed Spatie roles before each test.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    /**
     * Verify user repository creates UUID users with roles and soft-deletes them.
     */
    public function test_user_repository_creates_and_soft_deletes_user(): void
    {
        $repo = new UserRepository();

        $user = $repo->create([
            'name' => 'Dr. Salwa',
            'email' => 'salwa@example.com',
            'phone' => '01090696933',
            'password' => 'secret123',
            'is_active' => true,
        ], UserRole::Owner);

        $this->assertTrue(Str::isUuid($user->id));
        $this->assertTrue($user->hasRole(UserRole::Owner->value));

        $repo->delete($user);
        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }

    /**
     * Verify customer repository and soft delete.
     */
    public function test_customer_repository_crud_and_soft_delete(): void
    {
        $repo = new CustomerRepository();
        $customer = $repo->create([
            'name' => 'Ahmed Ali',
            'phone' => '01012345678',
        ]);

        $this->assertTrue(Str::isUuid($customer->id));
        $repo->update($customer, ['name' => 'Ahmed Hassan']);
        $this->assertSame('Ahmed Hassan', $customer->fresh()->name);

        $repo->delete($customer);
        $this->assertSoftDeleted('customers', ['id' => $customer->id]);
    }

    /**
     * Verify home visit repository attaches services with booking-time prices.
     */
    public function test_home_visit_repository_attaches_services_with_price(): void
    {
        $customer = Customer::factory()->create();
        $service = Service::factory()->create(['price' => 250.50]);

        $repo = new HomeVisitRepository();
        $visit = $repo->create([
            'customer_id' => $customer->id,
            'address' => 'Diarb Negm',
            'scheduled_at' => now()->addDay(),
            'status' => HomeVisitStatus::Pending,
        ], [$service->id]);

        $this->assertCount(1, $visit->services);
        $this->assertSame('250.50', (string) $visit->services->first()->pivot->price);
    }

    /**
     * Verify supplier balance is calculated as purchases minus expense payments.
     */
    public function test_supplier_balance_calculation_and_purchase_repository(): void
    {
        $supplier = Supplier::factory()->create();
        $user = User::factory()->create();

        $purchaseRepo = new SupplierPurchaseRepository();
        $purchaseRepo->create([
            'supplier_id' => $supplier->id,
            'amount' => 1500.00,
            'purchase_date' => now()->toDateString(),
        ]);

        $txRepo = new TransactionRepository();
        $txRepo->create([
            'user_id' => $user->id,
            'supplier_id' => $supplier->id,
            'type' => TransactionType::Expense,
            'amount' => 500.00,
            'payment_method' => 'cash',
            'category' => 'supplier_payment',
            'transaction_date' => now()->toDateString(),
        ]);

        $this->assertSame(1000.0, $supplier->calculateBalance());
    }

    /**
     * Verify stock movement repository updates inventory item decimal quantity.
     */
    public function test_stock_movement_updates_inventory_quantity(): void
    {
        $user = User::factory()->create();
        $itemRepo = new InventoryItemRepository();
        $item = $itemRepo->create([
            'category' => InventoryCategory::TestKits,
            'name' => 'CBC Reagent',
            'unit' => 'kit',
            'quantity' => 10.50,
            'min_quantity' => 2.00,
        ]);

        $movementRepo = new StockMovementRepository();
        $movementRepo->create([
            'inventory_item_id' => $item->id,
            'user_id' => $user->id,
            'type' => StockMovementType::In,
            'quantity' => 4.25,
        ]);

        $this->assertSame('14.75', (string) $item->fresh()->quantity);

        $movementRepo->create([
            'inventory_item_id' => $item->id,
            'user_id' => $user->id,
            'type' => StockMovementType::Out,
            'quantity' => 2.00,
        ]);

        $this->assertSame('12.75', (string) $item->fresh()->quantity);
    }

    /**
     * Verify transaction summary, campaign, contact message, service, and setting repositories.
     */
    public function test_remaining_repositories(): void
    {
        $user = User::factory()->create();

        $serviceRepo = new ServiceRepository();
        $service = $serviceRepo->create([
            'category' => 'Hematology',
            'name_ar' => 'صورة دم',
            'name_en' => 'CBC',
            'price' => 120.00,
            'is_active' => true,
        ]);
        $this->assertCount(1, $serviceRepo->getActive());
        $this->assertSame($service->id, $serviceRepo->findById($service->id)?->id);

        $txRepo = new TransactionRepository();
        $tx = $txRepo->create([
            'user_id' => $user->id,
            'type' => TransactionType::Income,
            'amount' => 300.00,
            'payment_method' => 'cash',
            'category' => 'lab_test',
            'transaction_date' => now()->toDateString(),
        ]);
        $this->assertSame(300.0, $txRepo->getSummary()['income']);
        $txRepo->delete($tx);
        $this->assertSoftDeleted('transactions', ['id' => $tx->id]);

        $campaignRepo = new CampaignRepository();
        $campaign = $campaignRepo->create([
            'created_by' => $user->id,
            'title' => 'Ramadan Offer',
            'message' => '20% discount on all tests',
            'audience_type' => 'all_customers',
            'status' => CampaignStatus::Draft,
        ]);
        $this->assertSame(CampaignStatus::Draft, $campaign->status);

        $contactRepo = new ContactMessageRepository();
        $message = $contactRepo->create([
            'name' => 'Mona',
            'phone' => '01099999999',
            'message' => 'What are your hours?',
        ]);
        $this->assertFalse($message->is_read);

        $settingRepo = new SettingRepository();
        $settingRepo->create(['key' => 'phone', 'value' => '01090696933']);
        $this->assertSame(['phone' => '01090696933'], $settingRepo->getAllAsMap());

        $supplierRepo = new SupplierRepository();
        $this->assertCount(0, $supplierRepo->getActive());
    }
}
