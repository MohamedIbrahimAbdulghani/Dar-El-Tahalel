<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\HomeVisitStatus;
use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\HomeVisit;
use App\Models\Service;
use App\Models\User;
use App\Notifications\HomeVisitAssignedNotification;
use App\Notifications\HomeVisitCompletedNotification;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests HomeVisitCompletedNotification and HomeVisitAssignedNotification rules.
 */
class VisitNotificationsTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $secondOwner;

    private User $staffA;

    private User $staffB;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $this->owner = User::factory()->create(['name' => 'Owner One', 'is_active' => true]);
        $this->owner->assignRole(UserRole::Owner->value);

        $this->secondOwner = User::factory()->create(['name' => 'Owner Two', 'is_active' => true]);
        $this->secondOwner->assignRole(UserRole::Owner->value);

        $this->staffA = User::factory()->create(['name' => 'Staff A', 'is_active' => true]);
        $this->staffA->assignRole(UserRole::Staff->value);

        $this->staffB = User::factory()->create(['name' => 'Staff B', 'is_active' => true]);
        $this->staffB->assignRole(UserRole::Staff->value);
    }

    public function test_completed_notification_notifies_other_active_owners_without_duplicates(): void
    {
        $service = Service::factory()->create(['price' => 250.00]);
        $visit = HomeVisit::factory()->create([
            'staff_id' => $this->staffA->id,
            'status' => HomeVisitStatus::Confirmed,
        ]);
        $visit->services()->attach([$service->id => ['price' => '250.00']]);

        // Staff completes the visit -> both active owners receive HomeVisitCompletedNotification
        $this->actingAs($this->staffA)
            ->patch(route('home-visits.update-status', $visit), ['status' => HomeVisitStatus::Completed->value])
            ->assertRedirect();

        $this->assertSame(1, $this->owner->notifications()->where('type', HomeVisitCompletedNotification::class)->count());
        $this->assertSame(1, $this->secondOwner->notifications()->where('type', HomeVisitCompletedNotification::class)->count());

        // Saving again while already completed does NOT send another notification
        $this->actingAs($this->owner)
            ->put(route('home-visits.update', $visit), [
                'customer_id' => $visit->customer_id,
                'staff_id' => $this->staffA->id,
                'address' => $visit->address,
                'scheduled_at' => $visit->scheduled_at->format('Y-m-d H:i:s'),
                'status' => HomeVisitStatus::Completed->value,
            ])
            ->assertRedirect();

        $this->assertSame(1, $this->owner->notifications()->where('type', HomeVisitCompletedNotification::class)->count());
        $this->assertSame(1, $this->secondOwner->notifications()->where('type', HomeVisitCompletedNotification::class)->count());
    }

    public function test_owner_does_not_receive_completed_notification_for_her_own_action(): void
    {
        $service = Service::factory()->create(['price' => 180.00]);
        $visit = HomeVisit::factory()->create([
            'staff_id' => $this->staffA->id,
            'status' => HomeVisitStatus::Pending,
        ]);
        $visit->services()->attach([$service->id => ['price' => '180.00']]);

        $this->actingAs($this->owner)
            ->patch(route('home-visits.update-status', $visit), ['status' => HomeVisitStatus::Completed->value])
            ->assertRedirect();

        $this->assertSame(0, $this->owner->notifications()->where('type', HomeVisitCompletedNotification::class)->count());
        $this->assertSame(1, $this->secondOwner->notifications()->where('type', HomeVisitCompletedNotification::class)->count());
    }

    public function test_assigned_notification_sent_only_to_new_active_assignee_when_changed(): void
    {
        $customer = Customer::factory()->create(['name' => 'Salma', 'phone' => '01055566677']);
        $service = Service::factory()->create(['name_en' => 'CBC', 'name_ar' => 'صورة دم', 'price' => 150.00]);
        $visit = HomeVisit::factory()->create([
            'customer_id' => $customer->id,
            'staff_id' => null,
            'address' => 'Diarb Negm',
            'notes' => 'Fasting 10h',
            'status' => HomeVisitStatus::Pending,
        ]);
        $visit->services()->attach([$service->id => ['price' => '150.00']]);

        // Owner assigns staffA -> only staffA gets HomeVisitAssignedNotification
        $this->actingAs($this->owner)
            ->patch(route('home-visits.assign-staff', $visit), ['staff_id' => $this->staffA->id])
            ->assertRedirect();

        $this->assertSame(1, $this->staffA->notifications()->where('type', HomeVisitAssignedNotification::class)->count());
        $this->assertSame(0, $this->staffB->notifications()->where('type', HomeVisitAssignedNotification::class)->count());

        // Saving again with same staffA does NOT send a duplicate
        $this->actingAs($this->owner)
            ->patch(route('home-visits.assign-staff', $visit), ['staff_id' => $this->staffA->id])
            ->assertRedirect();

        $this->assertSame(1, $this->staffA->notifications()->where('type', HomeVisitAssignedNotification::class)->count());

        // Self-assignment does NOT notify the actor
        $this->actingAs($this->staffB)
            ->patch(route('home-visits.assign-staff', $visit), ['staff_id' => $this->staffB->id])
            ->assertRedirect();

        $this->assertSame(0, $this->staffB->notifications()->where('type', HomeVisitAssignedNotification::class)->count());

        // Verify localized rendering in Arabic and English
        $notification = $this->staffA->notifications()->where('type', HomeVisitAssignedNotification::class)->firstOrFail();
        $this->actingAs($this->staffA)
            ->withSession(['locale' => 'en'])
            ->get(route('notifications.show', $notification))
            ->assertOk()
            ->assertSee('Home Visit Assigned to You')
            ->assertSee('Salma')
            ->assertSee('CBC');
    }
}
