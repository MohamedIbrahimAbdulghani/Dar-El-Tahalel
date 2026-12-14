<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\HomeVisitStatus;
use App\Enums\TransactionType;
use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\HomeVisit;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests linking completed home visits to financial income transactions,
 * duplicate prevention, zero-total warning, owner-only revert, and dashboard totals.
 */
class HomeVisitFinanceLinkTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $this->owner = User::factory()->create(['is_active' => true]);
        $this->owner->assignRole(UserRole::Owner->value);

        $this->staff = User::factory()->create(['is_active' => true]);
        $this->staff->assignRole(UserRole::Staff->value);
    }

    public function test_completing_visit_creates_one_income_transaction_and_prevents_duplicates(): void
    {
        $customer = Customer::factory()->create(['name' => 'Mahmoud']);
        $serviceA = Service::factory()->create(['price' => 120.00]);
        $serviceB = Service::factory()->create(['price' => 80.50]);

        $visit = HomeVisit::factory()->create([
            'customer_id' => $customer->id,
            'status' => HomeVisitStatus::Confirmed,
        ]);
        $visit->services()->attach([
            $serviceA->id => ['price' => '120.00'],
            $serviceB->id => ['price' => '80.50'],
        ]);

        // Completing via updateStatus creates exactly 1 income transaction
        $this->actingAs($this->staff)
            ->patch(route('home-visits.update-status', $visit), ['status' => HomeVisitStatus::Completed->value])
            ->assertRedirect();

        $this->assertDatabaseCount('transactions', 1);
        $tx = Transaction::query()->firstOrFail();
        $this->assertSame(TransactionType::Income, $tx->type);
        $this->assertSame('200.50', (string) $tx->amount);
        $this->assertSame('home_visit', $tx->category);
        $this->assertSame('cash', $tx->payment_method);
        $this->assertSame($visit->id, $tx->home_visit_id);
        $this->assertSame($customer->id, $tx->customer_id);
        $this->assertSame($this->staff->id, $tx->user_id);

        // Completing again (via edit form) does NOT duplicate
        $this->actingAs($this->owner)
            ->put(route('home-visits.update', $visit), [
                'customer_id' => $customer->id,
                'staff_id' => $this->staff->id,
                'address' => $visit->address,
                'scheduled_at' => $visit->scheduled_at->format('Y-m-d H:i:s'),
                'status' => HomeVisitStatus::Completed->value,
            ])
            ->assertRedirect(route('home-visits.index'));

        $this->assertSame(1, Transaction::query()->where('home_visit_id', $visit->id)->count());
    }

    public function test_non_completed_statuses_and_zero_total_create_no_transaction(): void
    {
        $customer = Customer::factory()->create();
        $paidService = Service::factory()->create(['price' => 150.00]);
        $freeService = Service::factory()->create(['price' => 0.00]);

        $visit = HomeVisit::factory()->create([
            'customer_id' => $customer->id,
            'status' => HomeVisitStatus::Pending,
        ]);
        $visit->services()->attach([$paidService->id => ['price' => '150.00']]);

        foreach ([HomeVisitStatus::Pending, HomeVisitStatus::Confirmed, HomeVisitStatus::Cancelled] as $status) {
            $this->actingAs($this->staff)
                ->patch(route('home-visits.update-status', $visit), ['status' => $status->value])
                ->assertRedirect();
        }
        $this->assertDatabaseCount('transactions', 0);

        // Zero-total visit completed -> no transaction + warning flash
        $zeroVisit = HomeVisit::factory()->create([
            'customer_id' => $customer->id,
            'status' => HomeVisitStatus::Pending,
        ]);
        $zeroVisit->services()->attach([$freeService->id => ['price' => '0.00']]);

        $this->actingAs($this->staff)
            ->patch(route('home-visits.update-status', $zeroVisit), ['status' => HomeVisitStatus::Completed->value])
            ->assertRedirect()
            ->assertSessionHas('warning');

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_staff_cannot_change_completed_visit_status_while_owner_can_and_soft_deletes_income(): void
    {
        $service = Service::factory()->create(['price' => 300.00]);
        $visit = HomeVisit::factory()->create(['status' => HomeVisitStatus::Confirmed]);
        $visit->services()->attach([$service->id => ['price' => '300.00']]);

        $this->actingAs($this->staff)
            ->patch(route('home-visits.update-status', $visit), ['status' => HomeVisitStatus::Completed->value])
            ->assertRedirect();

        $tx = Transaction::query()->where('home_visit_id', $visit->id)->firstOrFail();

        // Staff gets 403 trying to change status away from completed (both endpoints)
        $this->actingAs($this->staff)
            ->patch(route('home-visits.update-status', $visit), ['status' => HomeVisitStatus::Confirmed->value])
            ->assertForbidden();

        $this->actingAs($this->staff)
            ->put(route('home-visits.update', $visit), [
                'customer_id' => $visit->customer_id,
                'staff_id' => $visit->staff_id,
                'address' => $visit->address,
                'scheduled_at' => $visit->scheduled_at->format('Y-m-d H:i:s'),
                'status' => HomeVisitStatus::Cancelled->value,
            ])
            ->assertForbidden();

        $this->assertNull($tx->fresh()->deleted_at);

        // Owner can change status and auto-created income is soft-deleted
        $this->actingAs($this->owner)
            ->patch(route('home-visits.update-status', $visit), ['status' => HomeVisitStatus::Cancelled->value])
            ->assertRedirect();

        $this->assertSoftDeleted('transactions', ['id' => $tx->id]);
    }

    public function test_owner_dashboard_income_and_net_profit_reflect_completed_visits(): void
    {
        $service = Service::factory()->create(['price' => 425.00]);
        $visit = HomeVisit::factory()->create(['status' => HomeVisitStatus::Pending]);
        $visit->services()->attach([$service->id => ['price' => '425.00']]);

        $this->actingAs($this->owner)
            ->patch(route('home-visits.update-status', $visit), ['status' => HomeVisitStatus::Completed->value])
            ->assertRedirect();

        $this->actingAs($this->owner)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('425.00');
    }
}
