<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\HomeVisitStatus;
use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\HomeVisit;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests CRUD operations for customers, services, and home visits.
 */
class CustomerServiceAndHomeVisitTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;

    /**
     * Seed roles and authenticate a staff user.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->staff = User::factory()->create();
        $this->staff->assignRole(UserRole::Staff->value);
    }

    /**
     * Verify staff can view, create, and update customers, while only owner can delete.
     */
    public function test_staff_can_manage_customers_except_delete(): void
    {
        $owner = User::factory()->create();
        $owner->assignRole(UserRole::Owner->value);

        $this->actingAs($this->staff)->get(route('customers.index'))->assertOk();

        $this->actingAs($this->staff)->post(route('customers.store'), [
            'name' => 'Fatma Mohamed',
            'phone' => '01022223333',
            'email' => 'fatma@example.com',
            'address' => 'Diarb Negm',
        ])->assertRedirect(route('customers.index'));

        $customer = Customer::query()->where('phone', '01022223333')->firstOrFail();

        $this->actingAs($this->staff)->put(route('customers.update', $customer), [
            'name' => 'Fatma M.',
            'phone' => '01022223333',
        ])->assertRedirect(route('customers.index'));

        $this->assertDatabaseHas('customers', ['id' => $customer->id, 'name' => 'Fatma M.']);

        $this->actingAs($this->staff)->delete(route('customers.destroy', $customer))->assertForbidden();

        $this->actingAs($owner)->delete(route('customers.destroy', $customer))->assertRedirect(route('customers.index'));
        $this->assertSoftDeleted('customers', ['id' => $customer->id]);
    }

    /**
     * Verify owner can manage services while staff can only view them.
     */
    public function test_owner_can_manage_services_and_staff_is_view_only(): void
    {
        $owner = User::factory()->create();
        $owner->assignRole(UserRole::Owner->value);

        $this->actingAs($this->staff)->post(route('services.store'), [
            'category' => 'Biochemistry',
            'name_ar' => 'سكر صائم',
            'name_en' => 'Fasting Blood Sugar',
            'code' => 'FBS-01',
            'price' => 80.00,
            'is_active' => '1',
        ])->assertForbidden();

        $this->actingAs($owner)->post(route('services.store'), [
            'category' => 'Biochemistry',
            'name_ar' => 'سكر صائم',
            'name_en' => 'Fasting Blood Sugar',
            'code' => 'FBS-01',
            'price' => 80.00,
            'is_active' => '1',
        ])->assertRedirect(route('services.index'));

        $service = Service::query()->where('code', 'FBS-01')->firstOrFail();
        $this->assertSame('Biochemistry', $service->category);

        $this->actingAs($this->staff)->get(route('services.index'))->assertOk();
        $this->actingAs($this->staff)->get(route('services.show', $service))->assertOk();
        $this->actingAs($this->staff)->get(route('services.edit', $service))->assertForbidden();
        $this->actingAs($this->staff)->put(route('services.update', $service), [
            'category' => 'Biochemistry',
            'name_ar' => 'سكر صائم',
            'name_en' => 'Fasting Blood Sugar',
            'code' => 'FBS-01',
            'price' => 90.00,
        ])->assertForbidden();
        $this->actingAs($this->staff)->delete(route('services.destroy', $service))->assertForbidden();

        $this->actingAs($owner)->delete(route('services.destroy', $service))->assertRedirect(route('services.index'));
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    /**
     * Verify home visit booking stores requested services with booking-time prices.
     */
    public function test_staff_can_book_and_update_home_visit_with_services(): void
    {
        $customer = Customer::factory()->create();
        $service = Service::factory()->create(['price' => 150.00]);

        $this->actingAs($this->staff)->post(route('home-visits.store'), [
            'customer_id' => $customer->id,
            'staff_id' => $this->staff->id,
            'address' => 'In front of Diarb Negm Hospital',
            'scheduled_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'status' => HomeVisitStatus::Pending->value,
            'service_ids' => [$service->id],
        ])->assertRedirect(route('home-visits.index'));

        $visit = HomeVisit::query()->firstOrFail();
        $this->assertDatabaseHas('home_visit_service', [
            'home_visit_id' => $visit->id,
            'service_id' => $service->id,
            'price' => '150.00',
        ]);

        $this->actingAs($this->staff)->put(route('home-visits.update', $visit), [
            'customer_id' => $customer->id,
            'staff_id' => $this->staff->id,
            'address' => 'Updated Address',
            'scheduled_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'status' => HomeVisitStatus::Confirmed->value,
        ])->assertRedirect(route('home-visits.index'));

        $this->assertSame(HomeVisitStatus::Confirmed, $visit->fresh()->status);
    }
}
