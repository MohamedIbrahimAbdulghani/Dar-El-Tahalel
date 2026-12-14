<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\InventoryItem;
use Illuminate\Notifications\Notification;

/**
 * Database notification for inventory items expiring soon.
 */
class ExpiringSoonNotification extends Notification
{
    /**
     * Create a new notification instance.
     */
    public function __construct(
        public readonly InventoryItem $inventoryItem,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification for database storage.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $expiryDate = $this->inventoryItem->expiry_date?->format('Y-m-d') ?? '—';

        return [
            'type' => 'expiring_soon',
            'inventory_item_id' => $this->inventoryItem->id,
            'item_name' => $this->inventoryItem->name,
            'expiry_date' => $expiryDate,
            'title' => __('ui.notifications.expiring_soon_title'),
            'message' => __('ui.notifications.expiring_soon_message', [
                'item' => $this->inventoryItem->name,
                'date' => $expiryDate,
            ]),
            'url' => route('inventory-items.show', $this->inventoryItem),
        ];
    }
}
