<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\HomeVisitStatus;
use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\HomeVisit;
use App\Models\Service;
use App\Models\User;
use App\Notifications\NewHomeVisitNotification;
use App\Repositories\HomeVisitRepository;
use App\Repositories\UserRepository;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Unit tests for Bookings and Staff repositories and NewHomeVisitNotification.
 */
class BookingsAndStaffUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_visit_repository_datatable_query_filters_by_status_and_date(): void
    {
        HomeVisit::factory()->create([
            'status' => HomeVisitStatus::Pending,
            'scheduled_at' => '2026-12-22 09:00:00',
        ]);
        HomeVisit::factory()->create([
            'status' => HomeVisitStatus::Cancelled,
            'scheduled_at' => '2026-12-23 11:00:00',
        ]);

        $repo = new HomeVisitRepository();

        $pending = $repo->queryForDataTable(status: HomeVisitStatus::Pending->value)->get();
        $this->assertCount(1, $pending);
        $this->assertSame(HomeVisitStatus::Pending, $pending->first()->status);

        $byDate = $repo->queryForDataTable(date: '2026-12-23')->get();
        $this->assertCount(1, $byDate);
        $this->assertSame(HomeVisitStatus::Cancelled, $byDate->first()->status);
    }

    public function test_user_repository_datatable_query_filters_by_role_and_status(): void
    {
        $this->seed(RoleSeeder::class);

        $accountant = User::factory()->create(['is_active' => true]);
        $accountant->assignRole(UserRole::Accountant->value);

        $staff = User::factory()->create(['is_active' => false]);
        $staff->assignRole(UserRole::Staff->value);

        $repo = new UserRepository();

        $onlyAccountants = $repo->queryForDataTable(role: UserRole::Accountant->value)->get();
        $this->assertCount(1, $onlyAccountants);
        $this->assertSame($accountant->id, $onlyAccountants->first()->id);

        $onlyInactive = $repo->queryForDataTable(status: 'inactive')->get();
        $this->assertCount(1, $onlyInactive);
        $this->assertSame($staff->id, $onlyInactive->first()->id);
    }

    public function test_new_home_visit_notification_uses_database_channel_and_localized_payload(): void
    {
        $this->seed(RoleSeeder::class);

        $owner = User::factory()->create(['is_active' => true]);
        $owner->assignRole(UserRole::Owner->value);

        $customer = Customer::factory()->create(['name' => 'Hossam']);
        $service = Service::factory()->create(['price' => 200.00]);

        $repo = new HomeVisitRepository();
        $visit = $repo->create([
            'customer_id' => $customer->id,
            'address' => 'Cairo',
            'scheduled_at' => '2026-12-25 12:00:00',
            'status' => HomeVisitStatus::Pending,
        ], [$service->id]);

        $notification = new NewHomeVisitNotification($visit);
        $this->assertSame(['database'], $notification->via($owner));

        $payload = $notification->toArray($owner);
        $this->assertSame($visit->id, $payload['home_visit_id']);
        $this->assertSame(route('home-visits.show', $visit), $payload['url']);
        $this->assertSame(__('ui.notifications.new_booking_title'), $payload['title']);
    }
}
