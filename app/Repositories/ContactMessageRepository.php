<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\ContactMessage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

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
        return ContactMessage::query()->create($data);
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
