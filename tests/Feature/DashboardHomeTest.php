<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\HomeVisitStatus;
use App\Enums\InventoryCategory;
use App\Enums\TransactionType;
use App\Enums\UserRole;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\HomeVisit;
use App\Models\InventoryItem;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests the role-aware dashboard home page and 403 error handling.
 */
class DashboardHomeTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $accountant;

    private User $staff;

    /**
     * Seed roles and create users for each role.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $this->owner = User::factory()->create();
        $this->owner->assignRole(UserRole::Owner->value);

        $this->accountant = User::factory()->create();
        $this->accountant->assignRole(UserRole::Accountant->value);

        $this->staff = User::factory()->create();
        $this->staff->assignRole(UserRole::Staff->value);
    }

    /**
     * Verify the owner sees empty states when no data exists.
     */
    public function test_owner_sees_empty_states_when_database_has_no_data(): void
    {
        $response = $this->actingAs($this->owner)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee(__('ui.dashboard_home.empty_today_bookings'), false);
        $response->assertSee(__('ui.dashboard_home.empty_month_income'), false);
        $response->assertSee(__('ui.dashboard_home.empty_month_expenses'), false);
        $response->assertSee(__('ui.dashboard_home.chart_empty_title'), false);
        $response->assertSee(__('ui.dashboard_home.no_bookings_title'), false);
        $response->assertSee(__('ui.dashboard_home.no_low_stock_title'), false);
    }

    /**
     * Verify the owner sees real database metrics, chart, latest bookings, and low-stock items.
     */
    public function test_owner_sees_real_database_stats_and_lists(): void
    {
        $customer = Customer::factory()->create(['name' => 'Salma Patient']);

        HomeVisit::query()->create([
            'customer_id' => $customer->id,
            'address' => 'Diarb Negm',
            'scheduled_at' => Carbon::today()->setTime(12, 0),
            'status' => HomeVisitStatus::Confirmed,
        ]);

        Transaction::query()->create([
            'user_id' => $this->owner->id,
            'type' => TransactionType::Income,
            'amount' => 3200,
            'payment_method' => 'cash',
            'category' => 'lab_test',
            'transaction_date' => Carbon::now()->toDateString(),
        ]);

        Transaction::query()->create([
            'user_id' => $this->owner->id,
            'type' => TransactionType::Expense,
            'amount' => 1100,
            'payment_method' => 'cash',
            'category' => 'supplier_payment',
            'transaction_date' => Carbon::now()->toDateString(),
        ]);

        InventoryItem::query()->create([
            'category' => InventoryCategory::TestKits,
            'name' => 'Glucose Reagent Kit',
            'sku' => 'TEST-LOW-01',
            'unit' => 'kit',
            'quantity' => 2,
            'min_quantity' => 5,
        ]);

        ContactMessage::factory()->create(['is_read' => false]);

        $response = $this->actingAs($this->owner)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('3,200.00', false);
        $response->assertSee('1,100.00', false);
        $response->assertSee('2,100.00', false);
        $response->assertSee('Salma Patient', false);
        $response->assertSee('Glucose Reagent Kit', false);
        $response->assertSee('incomeExpensesChart', false);
    }

    /**
     * Verify accountant and staff do not see financial stats, chart, or contact messages on /dashboard.
     */
    public function test_accountant_and_staff_cannot_see_owner_stats_chart_or_contact_messages(): void
    {
        Transaction::query()->create([
            'user_id' => $this->owner->id,
            'type' => TransactionType::Income,
            'amount' => 9876,
            'payment_method' => 'cash',
            'category' => 'lab_test',
            'transaction_date' => Carbon::now()->toDateString(),
        ]);

        foreach ([$this->accountant, $this->staff] as $user) {
            $response = $this->actingAs($user)->get(route('dashboard'));
            $response->assertOk();
            $response->assertViewMissing('ownerStats');
            $response->assertDontSee('incomeExpensesChart', false);
            $response->assertDontSee('9,876.00', false);
            $response->assertDontSee(route('contact-messages.index'), false);
        }
    }

    /**
     * Verify unauthorized users receive the styled 403 page.
     */
    public function test_unauthorized_user_receives_styled_403_page(): void
    {
        $response = $this->actingAs($this->staff)->get(route('contact-messages.index'));

        $response->assertForbidden();
        $response->assertSee('403', false);
        $response->assertSee(__('ui.errors.403_title'), false);
        $response->assertSee(route('dashboard'), false);
    }
}
