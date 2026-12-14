<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use Illuminate\Notifications\DatabaseNotification;

/**
 * Ensures users can only view, update, and delete their own notifications.
 */
class DatabaseNotificationPolicy
{
    /**
     * Determine whether the user can view the notification.
     */
    public function view(User $user, DatabaseNotification $notification): bool
    {
        return $this->ownsNotification($user, $notification);
    }

    /**
     * Determine whether the user can update (mark read/unread) the notification.
     */
    public function update(User $user, DatabaseNotification $notification): bool
    {
        return $this->ownsNotification($user, $notification);
    }

    /**
     * Determine whether the user can delete the notification.
     */
    public function delete(User $user, DatabaseNotification $notification): bool
    {
        return $this->ownsNotification($user, $notification);
    }

    /**
     * Check whether the notification belongs to the given user.
     */
    private function ownsNotification(User $user, DatabaseNotification $notification): bool
    {
        return (string) $notification->notifiable_id === (string) $user->id
            && $notification->notifiable_type === User::class;
    }
}
