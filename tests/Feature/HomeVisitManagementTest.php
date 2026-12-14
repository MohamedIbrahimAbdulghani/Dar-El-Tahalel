<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\HomeVisitStatus;
use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\HomeVisit;
use App\Models\Service;
use App\Models\User;
use App\Notifications\NewHomeVisitNotification;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests Bookings (home-visits) DataTables, CRUD, status/staff assignment,
 * Arabic/English validation, and owner database notifications.
 */
class HomeVisitManagementTest extends TestCase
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

    public function test_datatable_supports_status_date_and_search_filters(): void
    {
        $customerA = Customer::factory()->create(['name' => 'Ahmed Ali', 'phone' => '01011112222']);
        $customerB = Customer::factory()->create(['name' => 'Sara Hassan', 'phone' => '01033334444']);

        HomeVisit::factory()->create([
            'customer_id' => $customerA->id,
            'address' => 'Street One',
            'scheduled_at' => '2026-12-20 10:00:00',
            'status' => HomeVisitStatus::Pending,
        ]);

        HomeVisit::factory()->create([
            'customer_id' => $customerB->id,
            'address' => 'Street Two',
            'scheduled_at' => '2026-12-21 14:00:00',
            'status' => HomeVisitStatus::Confirmed,
        ]);

        $this->actingAs($this->staff)
            ->getJson(route('home-visits.index', ['status' => 'confirmed']), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonFragment(['customer_name' => 'Sara Hassan'])
            ->assertJsonMissing(['customer_name' => 'Ahmed Ali']);

        $this->actingAs($this->staff)
            ->getJson(route('home-visits.index', ['date' => '2026-12-20']), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonFragment(['customer_name' => 'Ahmed Ali'])
            ->assertJsonMissing(['customer_name' => 'Sara Hassan']);

        $this->actingAs($this->staff)
            ->getJson(route('home-visits.index', ['search' => ['value' => '01033334444']]), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonFragment(['customer_name' => 'Sara Hassan'])
            ->assertJsonMissing(['customer_name' => 'Ahmed Ali']);
    }

    public function test_booking_details_page_shows_customer_tests_prices_total_and_notes(): void
    {
        $customer = Customer::factory()->create(['name' => 'Mona Samir']);
        $service1 = Service::factory()->create(['name_en' => 'CBC', 'price' => 120.00]);
        $service2 = Service::factory()->create(['name_en' => 'Lipid Profile', 'price' => 230.00]);

        $visit = HomeVisit::factory()->create([
            'customer_id' => $customer->id,
            'address' => 'Diarb Negm Center',
            'notes' => 'Morning fasting sample',
            'status' => HomeVisitStatus::Pending,
        ]);
        $visit->services()->attach([
            $service1->id => ['price' => '120.00'],
            $service2->id => ['price' => '230.00'],
        ]);

        $this->actingAs($this->staff)
            ->withSession(['locale' => 'en'])
            ->get(route('home-visits.show', $visit))
            ->assertOk()
            ->assertSee('Mona Samir')
            ->assertSee('Diarb Negm Center')
            ->assertSee('CBC')
            ->assertSee('120.00')
            ->assertSee('230.00')
            ->assertSee('350.00')
            ->assertSee('Morning fasting sample');
    }

    public function test_dashboard_booking_validation_works_in_english_and_arabic(): void
    {
        $this->actingAs($this->staff)
            ->withSession(['locale' => 'en'])
            ->post(route('home-visits.store'), [])
            ->assertSessionHasErrors([
                'customer_id' => 'Please select a customer.',
                'address' => 'Please enter the visit address.',
                'service_ids' => 'Please select at least one lab test.',
            ]);

        $this->actingAs($this->staff)
            ->withSession(['locale' => 'ar'])
            ->post(route('home-visits.store'), [])
            ->assertSessionHasErrors([
                'customer_id' => 'يرجى اختيار العميل.',
                'address' => 'يرجى إدخال عنوان الزيارة.',
                'service_ids' => 'يرجى اختيار تحليل واحد على الأقل.',
            ]);
    }

    public function test_status_update_staff_assignment_and_delete(): void
    {
        $visit = HomeVisit::factory()->create(['status' => HomeVisitStatus::Pending]);

        $this->actingAs($this->owner)
            ->patch(route('home-visits.update-status', $visit), ['status' => HomeVisitStatus::Completed->value])
            ->assertRedirect();

        $this->assertSame(HomeVisitStatus::Completed, $visit->fresh()->status);

        $this->actingAs($this->owner)
            ->patch(route('home-visits.assign-staff', $visit), ['staff_id' => $this->staff->id])
            ->assertRedirect();

        $this->assertSame($this->staff->id, $visit->fresh()->staff_id);

        $this->actingAs($this->owner)
            ->deleteJson(route('home-visits.destroy', $visit), [], ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk();

        $this->assertDatabaseMissing('home_visits', ['id' => $visit->id]);
    }

    public function test_new_booking_notifies_only_active_owners(): void
    {
        $inactiveOwner = User::factory()->create(['is_active' => false]);
        $inactiveOwner->assignRole(UserRole::Owner->value);

        $deletedOwner = User::factory()->create(['is_active' => true]);
        $deletedOwner->assignRole(UserRole::Owner->value);
        $deletedOwner->delete();

        $service = Service::factory()->create(['is_active' => true, 'price' => 100.00]);

        // Public booking
        $this->post(route('public.home-visit.store'), [
            'name' => 'Public Patient',
            'phone' => '01099887766',
            'address' => 'Main Street',
            'scheduled_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'service_ids' => [$service->id],
        ])->assertRedirect();

        $this->assertDatabaseCount('notifications', 1);
        $this->assertSame(1, $this->owner->notifications()->count());
        $this->assertSame(0, $inactiveOwner->notifications()->count());
        $this->assertSame(0, $deletedOwner->notifications()->count());
        $this->assertSame(0, $this->staff->notifications()->count());

        $notification = $this->owner->notifications()->firstOrFail();
        $this->assertSame(NewHomeVisitNotification::class, $notification->type);
        $visit = HomeVisit::query()->firstOrFail();
        $this->assertSame(route('home-visits.show', $visit), $notification->data['url']);
    }
}
