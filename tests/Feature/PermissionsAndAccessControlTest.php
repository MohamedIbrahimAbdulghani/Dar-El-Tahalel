<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Campaign;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Verifies Spatie Permission route blocking, styled 403 page, and sidebar/dashboard visibility.
 */
class PermissionsAndAccessControlTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $accountant;

    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $this->owner = User::factory()->create(['is_active' => true]);
        $this->owner->assignRole(UserRole::Owner->value);

        $this->accountant = User::factory()->create(['is_active' => true]);
        $this->accountant->assignRole(UserRole::Accountant->value);

        $this->staff = User::factory()->create(['is_active' => true]);
        $this->staff->assignRole(UserRole::Staff->value);
    }

    public function test_staff_permissions_and_restrictions(): void
    {
        $customer = Customer::factory()->create();
        $service = Service::factory()->create();
        $campaign = Campaign::factory()->create();

        // Allowed for staff
        $this->actingAs($this->staff)->get(route('home-visits.index'))->assertOk();
        $this->actingAs($this->staff)->get(route('inventory-items.index'))->assertOk();
        $this->actingAs($this->staff)->get(route('stock-movements.index'))->assertOk();
        $this->actingAs($this->staff)->get(route('customers.index'))->assertOk();
        $this->actingAs($this->staff)->get(route('services.index'))->assertOk();
        $this->actingAs($this->staff)->get(route('services.show', $service))->assertOk();

        // Forbidden for staff with styled 403 page
        $this->actingAs($this->staff)->delete(route('customers.destroy', $customer))
            ->assertForbidden()
            ->assertSee('403');
        $this->actingAs($this->staff)->get(route('services.create'))->assertForbidden();
        $this->actingAs($this->staff)->post(route('services.store'), [])->assertForbidden();
        $this->actingAs($this->staff)->get(route('services.edit', $service))->assertForbidden();
        $this->actingAs($this->staff)->delete(route('services.destroy', $service))->assertForbidden();
        $this->actingAs($this->staff)->get(route('campaigns.index'))->assertForbidden();
        $this->actingAs($this->staff)->get(route('campaigns.show', $campaign))->assertForbidden();
        $this->actingAs($this->staff)->get(route('suppliers.index'))->assertForbidden();
        $this->actingAs($this->staff)->get(route('supplier-purchases.index'))->assertForbidden();
        $this->actingAs($this->staff)->get(route('transactions.index'))->assertForbidden();
        $this->actingAs($this->staff)->get(route('users.index'))->assertForbidden();
    }

    public function test_accountant_permissions_restrictions_and_dashboard_visibility(): void
    {
        // Allowed for accountant
        $this->actingAs($this->accountant)->get(route('suppliers.index'))->assertOk();
        $this->actingAs($this->accountant)->get(route('supplier-purchases.index'))->assertOk();
        $this->actingAs($this->accountant)->get(route('transactions.index'))->assertOk();

        // Forbidden for accountant
        $this->actingAs($this->accountant)->get(route('home-visits.index'))->assertForbidden()->assertSee('403');
        $this->actingAs($this->accountant)->get(route('inventory-items.index'))->assertForbidden();
        $this->actingAs($this->accountant)->get(route('stock-movements.index'))->assertForbidden();
        $this->actingAs($this->accountant)->get(route('customers.index'))->assertForbidden();
        $this->actingAs($this->accountant)->get(route('services.index'))->assertForbidden();
        $this->actingAs($this->accountant)->get(route('campaigns.index'))->assertForbidden();
        $this->actingAs($this->accountant)->get(route('users.index'))->assertForbidden();

        // Accountant dashboard shows only welcome banner and permitted module cards
        $this->actingAs($this->accountant)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('suppliers.index'))
            ->assertSee(route('supplier-purchases.index'))
            ->assertSee(route('transactions.index'))
            ->assertDontSee(route('home-visits.index'))
            ->assertDontSee(route('inventory-items.index'))
            ->assertDontSee(route('users.index'));
    }
}
