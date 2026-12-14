<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\UserRole;
use App\Models\ContactMessage;
use App\Models\User;
use App\Notifications\NewContactMessageNotification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Notification;

/**
 * Handles database operations for website contact messages.
 */
class ContactMessageRepository
{
    /**
     * Get paginated contact messages ordered by newest first.
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return ContactMessage::query()
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Find a contact message by UUID.
     */
    public function findById(string $id): ?ContactMessage
    {
        return ContactMessage::query()->find($id);
    }

    /**
     * Create a new contact message.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): ContactMessage
    {
        $message = ContactMessage::query()->create($data);

        $owners = User::query()
            ->where('is_active', true)
            ->whereHas('roles', fn (Builder $query): Builder => $query->where('name', UserRole::Owner->value))
            ->get();

        if ($owners->isNotEmpty()) {
            Notification::send($owners, new NewContactMessageNotification($message));
        }

        return $message;
    }

    /**
     * Update an existing contact message.
     *
     * @param array<string, mixed> $data
     */
    public function update(ContactMessage $contactMessage, array $data): ContactMessage
    {
        $contactMessage->update($data);

        return $contactMessage;
    }

    /**
     * Delete a contact message.
     */
    public function delete(ContactMessage $contactMessage): bool
    {
        return (bool) $contactMessage->delete();
    }
}
