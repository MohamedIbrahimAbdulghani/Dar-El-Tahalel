<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\ContactMessage;
use App\Models\InventoryItem;
use App\Models\User;
use App\Notifications\ExpiringSoonNotification;
use App\Notifications\LowStockNotification;
use App\Notifications\NewContactMessageNotification;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests the Notifications Center, header bell feed, filters, bulk actions,
 * policy isolation, and NewContactMessageNotification dispatch.
 */
class NotificationCenterTest extends TestCase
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

    public function test_header_bell_badge_and_feed_reflect_unread_count_and_nine_plus(): void
    {
        // 0 unread -> badge has d-none
        $this->actingAs($this->owner)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('id="notificationsBadge"', false)
            ->assertSee('d-none', false);

        // Create 10 unread notifications -> badge shows 9+ and feed returns latest 8
        $item = InventoryItem::factory()->create(['name' => 'Glucose Reagent', 'quantity' => 2, 'min_quantity' => 5]);
        for ($i = 0; $i < 10; $i++) {
            $this->owner->notify(new LowStockNotification($item));
        }

        $this->actingAs($this->owner)
            ->getJson(route('notifications.feed'))
            ->assertOk()
            ->assertJsonPath('unread_count', 10)
            ->assertJsonPath('badge_text', '9+')
            ->assertJsonCount(8, 'items');
    }

    public function test_opening_notification_marks_it_as_read_and_shows_details(): void
    {
        $item = InventoryItem::factory()->create([
            'name' => 'CBC Diluent',
            'expiry_date' => '2026-12-30',
        ]);
        $this->owner->notify(new ExpiringSoonNotification($item));

        $notification = $this->owner->notifications()->firstOrFail();
        $this->assertNull($notification->read_at);

        $this->actingAs($this->owner)
            ->withSession(['locale' => 'en'])
            ->get(route('notifications.show', $notification))
            ->assertOk()
            ->assertSee('Item Expiring Soon')
            ->assertSee('CBC Diluent')
            ->assertSee(route('inventory-items.show', $item));

        $this->assertNotNull($notification->fresh()->read_at);

        // Mark as unread and ensure redirect keeps it unread
        $this->actingAs($this->owner)
            ->patch(route('notifications.mark-unread', $notification), ['from_show' => 1])
            ->assertRedirect(route('notifications.show', ['notification' => $notification->id, 'keep_unread' => 1]));

        $this->assertNull($notification->fresh()->read_at);
    }

    public function test_notifications_index_filters_and_bulk_actions(): void
    {
        $item = InventoryItem::factory()->create(['name' => 'Test Kit']);
        $this->owner->notify(new LowStockNotification($item));
        $this->owner->notify(new ExpiringSoonNotification($item));

        $first = $this->owner->notifications()
            ->where('type', LowStockNotification::class)
            ->firstOrFail();
        $first->markAsRead();

        $this->actingAs($this->owner)
            ->withSession(['locale' => 'en'])
            ->get(route('notifications.index', ['filter' => 'unread']))
            ->assertOk()
            ->assertSee('Item Expiring Soon')
            ->assertDontSee('Low Stock Alert');

        $this->actingAs($this->owner)
            ->patch(route('notifications.mark-all-read'))
            ->assertRedirect();

        $this->assertSame(0, $this->owner->unreadNotifications()->count());

        $this->actingAs($this->owner)
            ->delete(route('notifications.delete-read'))
            ->assertRedirect();

        $this->assertSame(0, $this->owner->notifications()->count());
    }

    public function test_user_cannot_view_update_or_delete_another_users_notification(): void
    {
        $item = InventoryItem::factory()->create(['name' => 'Owner Only Item']);
        $this->owner->notify(new LowStockNotification($item));
        $ownerNotification = $this->owner->notifications()->firstOrFail();

        $this->actingAs($this->staff)
            ->get(route('notifications.show', $ownerNotification))
            ->assertForbidden();

        $this->actingAs($this->staff)
            ->patch(route('notifications.mark-read', $ownerNotification))
            ->assertForbidden();

        $this->actingAs($this->staff)
            ->patch(route('notifications.mark-unread', $ownerNotification))
            ->assertForbidden();

        $this->actingAs($this->staff)
            ->delete(route('notifications.destroy', $ownerNotification))
            ->assertForbidden();

        $this->assertDatabaseHas('notifications', ['id' => $ownerNotification->id]);
    }

    public function test_contact_message_creation_notifies_only_active_owners(): void
    {
        $inactiveOwner = User::factory()->create(['is_active' => false]);
        $inactiveOwner->assignRole(UserRole::Owner->value);

        $deletedOwner = User::factory()->create(['is_active' => true]);
        $deletedOwner->assignRole(UserRole::Owner->value);
        $deletedOwner->delete();

        $this->post(route('contact-messages.store'), [
            'name' => 'Khaled Mahmoud',
            'phone' => '01012345678',
            'email' => 'khaled@example.com',
            'message' => 'Do you offer home visits on Fridays?',
        ])->assertRedirect();

        $this->assertDatabaseCount('notifications', 1);
        $this->assertSame(1, $this->owner->notifications()->count());
        $this->assertSame(0, $inactiveOwner->notifications()->count());
        $this->assertSame(0, $deletedOwner->notifications()->count());
        $this->assertSame(0, $this->staff->notifications()->count());

        $notification = $this->owner->notifications()->firstOrFail();
        $this->assertSame(NewContactMessageNotification::class, $notification->type);

        $contactMessage = ContactMessage::query()->firstOrFail();
        $this->assertSame(route('contact-messages.show', $contactMessage), $notification->data['url']);
    }
}
