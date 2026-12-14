<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\HomeVisit;
use Illuminate\Notifications\Notification;

/**
 * Database notification sent to an assigned staff member for a home visit.
 */
class HomeVisitAssignedNotification extends Notification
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
     * Get the raw data representation of the notification for database storage.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $this->homeVisit->loadMissing(['customer', 'services']);

        $services = $this->homeVisit->services->map(fn ($service): array => [
            'name_ar' => $service->name_ar,
            'name_en' => $service->name_en,
            'price' => number_format((float) $service->pivot->price, 2),
        ])->values()->all();

        return [
            'type' => 'home_visit_assigned',
            'home_visit_id' => $this->homeVisit->id,
            'customer_name' => $this->homeVisit->customer?->name ?? '—',
            'customer_phone' => $this->homeVisit->customer?->phone ?? '—',
            'address' => $this->homeVisit->address,
            'scheduled_at' => $this->homeVisit->scheduled_at?->format('Y-m-d H:i') ?? '—',
            'services' => $services,
            'notes' => $this->homeVisit->notes,
            'url' => route('home-visits.show', $this->homeVisit),
        ];
    }
}
