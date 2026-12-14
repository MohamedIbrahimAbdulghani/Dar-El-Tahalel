<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Customer;
use App\Models\HomeVisit;
use App\Models\Service;
use App\Models\User;
use App\Notifications\HomeVisitAssignedNotification;
use App\Notifications\HomeVisitCompletedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Unit tests for HomeVisitCompletedNotification and HomeVisitAssignedNotification.
 */
class VisitNotificationsUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_visit_notifications_use_database_channel_are_not_queued_and_store_raw_data(): void
    {
        $user = User::factory()->create();
        $customer = Customer::factory()->create(['name' => 'Amina', 'phone' => '01099988877']);
        $service = Service::factory()->create(['name_ar' => 'سكر', 'name_en' => 'Glucose', 'price' => 90.00]);

        $visit = HomeVisit::factory()->create([
            'customer_id' => $customer->id,
            'address' => 'Diarb Negm',
            'notes' => 'Morning',
        ]);
        $visit->services()->attach([$service->id => ['price' => '90.00']]);

        $completed = new HomeVisitCompletedNotification($visit, 'Staff One', 90.00);
        $assigned = new HomeVisitAssignedNotification($visit);

        $this->assertNotInstanceOf(ShouldQueue::class, $completed);
        $this->assertNotInstanceOf(ShouldQueue::class, $assigned);
        $this->assertSame(['database'], $completed->via($user));
        $this->assertSame(['database'], $assigned->via($user));

        $completedData = $completed->toArray($user);
        $this->assertSame('home_visit_completed', $completedData['type']);
        $this->assertSame('Staff One', $completedData['completed_by_name']);
        $this->assertSame('90.00', $completedData['total_amount']);
        $this->assertArrayNotHasKey('title', $completedData);

        $assignedData = $assigned->toArray($user);
        $this->assertSame('home_visit_assigned', $assignedData['type']);
        $this->assertSame('Amina', $assignedData['customer_name']);
        $this->assertSame('01099988877', $assignedData['customer_phone']);
        $this->assertCount(1, $assignedData['services']);
        $this->assertArrayNotHasKey('title', $assignedData);
    }
}
