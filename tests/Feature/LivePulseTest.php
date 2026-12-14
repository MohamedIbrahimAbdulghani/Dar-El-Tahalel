<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\InventoryItem;
use App\Models\User;
use App\Notifications\LowStockNotification;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests the live pulse endpoint, role-based markers, notification cursor,
 * and owner-only dashboard overview endpoint.
 */
class LivePulseTest extends TestCase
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

    public function test_pulse_returns_only_permitted_resource_markers_per_role(): void
    {
        $ownerMarkers = $this->actingAs($this->owner)
            ->getJson(route('dashboard.pulse'))
            ->assertOk()
            ->json('markers');

        $this->assertArrayHasKey('notifications', $ownerMarkers);
        $this->assertArrayHasKey('home_visits', $ownerMarkers);
        $this->assertArrayHasKey('transactions', $ownerMarkers);
        $this->assertArrayHasKey('contact_messages', $ownerMarkers);
        $this->assertArrayHasKey('users', $ownerMarkers);
        $this->assertArrayHasKey('owner_overview', $ownerMarkers);

        $accountantMarkers = $this->actingAs($this->accountant)
            ->getJson(route('dashboard.pulse'))
            ->assertOk()
            ->json('markers');

        $this->assertArrayHasKey('notifications', $accountantMarkers);
        $this->assertArrayHasKey('transactions', $accountantMarkers);
        $this->assertArrayNotHasKey('home_visits', $accountantMarkers);
        $this->assertArrayNotHasKey('users', $accountantMarkers);
        $this->assertArrayNotHasKey('owner_overview', $accountantMarkers);

        $staffMarkers = $this->actingAs($this->staff)
            ->getJson(route('dashboard.pulse'))
            ->assertOk()
            ->json('markers');

        $this->assertArrayHasKey('notifications', $staffMarkers);
        $this->assertArrayHasKey('home_visits', $staffMarkers);
        $this->assertArrayHasKey('inventory_items', $staffMarkers);
        $this->assertArrayNotHasKey('transactions', $staffMarkers);
        $this->assertArrayNotHasKey('users', $staffMarkers);
        $this->assertArrayNotHasKey('owner_overview', $staffMarkers);
    }

    public function test_pulse_cursor_does_not_repeat_seen_notifications(): void
    {
        $item = InventoryItem::factory()->create(['name' => 'Reagent X']);
        $this->owner->notify(new LowStockNotification($item));

        $firstPulse = $this->actingAs($this->owner)
            ->getJson(route('dashboard.pulse'))
            ->assertOk();

        $cursor = $firstPulse->json('cursor');
        $this->assertSame([], $firstPulse->json('new_notifications'));

        // Same cursor returns no new notifications
        $this->actingAs($this->owner)
            ->getJson(route('dashboard.pulse', ['since' => $cursor]))
            ->assertOk()
            ->assertJsonCount(0, 'new_notifications');

        // Advance clock by 2 seconds and send a new notification
        $this->travel(2)->seconds();
        $this->owner->notify(new LowStockNotification($item));

        $afterNew = $this->actingAs($this->owner)
            ->getJson(route('dashboard.pulse', ['since' => $cursor]))
            ->assertOk()
            ->assertJsonCount(1, 'new_notifications');

        $newCursor = $afterNew->json('cursor');
        $this->actingAs($this->owner)
            ->getJson(route('dashboard.pulse', ['since' => $newCursor]))
            ->assertOk()
            ->assertJsonCount(0, 'new_notifications');
    }

    public function test_owner_overview_endpoint_is_owner_only(): void
    {
        $this->actingAs($this->owner)->getJson(route('dashboard.owner-overview'))->assertOk();
        $this->actingAs($this->accountant)->getJson(route('dashboard.owner-overview'))->assertForbidden();
        $this->actingAs($this->staff)->getJson(route('dashboard.owner-overview'))->assertForbidden();
    }
}
