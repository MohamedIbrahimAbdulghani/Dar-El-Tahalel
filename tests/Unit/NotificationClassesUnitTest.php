<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\ContactMessage;
use App\Models\InventoryItem;
use App\Models\User;
use App\Notifications\ExpiringSoonNotification;
use App\Notifications\LowStockNotification;
use App\Notifications\NewContactMessageNotification;
use App\Policies\DatabaseNotificationPolicy;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;
use Tests\TestCase;

/**
 * Unit tests for notification classes and DatabaseNotificationPolicy.
 */
class NotificationClassesUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_classes_use_database_channel_only_and_are_not_queued(): void
    {
        $user = User::factory()->create();
        $contactMessage = ContactMessage::factory()->create(['name' => 'Layla']);
        $item = InventoryItem::factory()->create([
            'name' => 'EDTA Tubes',
            'quantity' => 4,
            'unit' => 'box',
            'expiry_date' => '2026-12-28',
        ]);

        $contactNotif = new NewContactMessageNotification($contactMessage);
        $lowStockNotif = new LowStockNotification($item);
        $expiringNotif = new ExpiringSoonNotification($item);

        $this->assertNotInstanceOf(ShouldQueue::class, $contactNotif);
        $this->assertNotInstanceOf(ShouldQueue::class, $lowStockNotif);
        $this->assertNotInstanceOf(ShouldQueue::class, $expiringNotif);

        $this->assertSame(['database'], $contactNotif->via($user));
        $this->assertSame(['database'], $lowStockNotif->via($user));
        $this->assertSame(['database'], $expiringNotif->via($user));

        $this->assertSame('new_contact_message', $contactNotif->toArray($user)['type']);
        $this->assertSame('low_stock', $lowStockNotif->toArray($user)['type']);
        $this->assertSame('expiring_soon', $expiringNotif->toArray($user)['type']);
    }

    public function test_database_notification_policy_enforces_ownership(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $item = InventoryItem::factory()->create();

        $owner->notify(new LowStockNotification($item));
        /** @var DatabaseNotification $notification */
        $notification = $owner->notifications()->firstOrFail();

        $policy = new DatabaseNotificationPolicy();

        $this->assertTrue($policy->view($owner, $notification));
        $this->assertTrue($policy->update($owner, $notification));
        $this->assertTrue($policy->delete($owner, $notification));

        $this->assertFalse($policy->view($otherUser, $notification));
        $this->assertFalse($policy->update($otherUser, $notification));
        $this->assertFalse($policy->delete($otherUser, $notification));
    }
}
