<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\HomeVisit;
use Illuminate\Notifications\Notification;

/**
 * Database notification sent to active owners when a new home visit booking arrives.
 */
class NewHomeVisitNotification extends Notification
{
    /**
     * Create a new notification instance.
     */
    public function __construct(
        public readonly HomeVisit $homeVisit,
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
        $customerName = $this->homeVisit->customer?->name ?? '—';
        $scheduledAt = $this->homeVisit->scheduled_at?->format('Y-m-d H:i') ?? '—';

        return [
            'home_visit_id' => $this->homeVisit->id,
            'customer_name' => $customerName,
            'scheduled_at' => $scheduledAt,
            'title' => __('ui.notifications.new_booking_title'),
            'message' => __('ui.notifications.new_booking_message', [
                'customer' => $customerName,
                'date' => $scheduledAt,
            ]),
            'url' => route('home-visits.show', $this->homeVisit),
        ];
    }
}
