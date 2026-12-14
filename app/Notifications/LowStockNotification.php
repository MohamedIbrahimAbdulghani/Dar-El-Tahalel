<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\InventoryItem;
use Illuminate\Notifications\Notification;

/**
 * Database notification for low-stock inventory items.
 */
class LowStockNotification extends Notification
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
        return [
            'type' => 'low_stock',
            'inventory_item_id' => $this->inventoryItem->id,
            'item_name' => $this->inventoryItem->name,
            'quantity' => (string) $this->inventoryItem->quantity,
            'min_quantity' => (string) $this->inventoryItem->min_quantity,
            'unit' => $this->inventoryItem->unit,
            'title' => __('ui.notifications.low_stock_title'),
            'message' => __('ui.notifications.low_stock_message', [
                'item' => $this->inventoryItem->name,
                'qty' => (string) $this->inventoryItem->quantity,
                'unit' => $this->inventoryItem->unit,
            ]),
            'url' => route('inventory-items.show', $this->inventoryItem),
        ];
    }
}
