<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\HomeVisit;
use Illuminate\Notifications\Notification;

/**
 * Database notification sent to active owners when a home visit is marked completed.
 */
class HomeVisitCompletedNotification extends Notification
{
    /**
     * Create a new notification instance.
     */
    public function __construct(
        public readonly HomeVisit $homeVisit,
        public readonly string $completedByName,
        public readonly float $totalAmount,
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
     * Get the raw data representation of the notification for database storage.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'home_visit_completed',
            'home_visit_id' => $this->homeVisit->id,
            'completed_by_name' => $this->completedByName,
            'customer_name' => $this->homeVisit->customer?->name ?? '—',
            'scheduled_at' => $this->homeVisit->scheduled_at?->format('Y-m-d H:i') ?? '—',
            'total_amount' => number_format($this->totalAmount, 2),
            'url' => route('home-visits.show', $this->homeVisit),
        ];
    }
}
