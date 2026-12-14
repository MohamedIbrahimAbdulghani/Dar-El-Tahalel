<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Notifications\Notification;

/**
 * Database notification sent to active owners when a new contact message arrives.
 */
class NewContactMessageNotification extends Notification
{
    /**
     * Create a new notification instance.
     */
    public function __construct(
        public readonly ContactMessage $contactMessage,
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
            'type' => 'new_contact_message',
            'contact_message_id' => $this->contactMessage->id,
            'sender_name' => $this->contactMessage->name,
            'title' => __('ui.notifications.new_contact_message_title'),
            'message' => __('ui.notifications.new_contact_message_body', [
                'name' => $this->contactMessage->name,
            ]),
            'url' => route('contact-messages.show', $this->contactMessage),
        ];
    }
}
