<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Setting;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Handles database operations for laboratory settings.
 */
class SettingRepository
{
    /**
     * Get paginated settings ordered by key.
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Setting::query()
            ->orderBy('key')
            ->paginate($perPage);
    }

    /**
     * Get all settings as a key-value associative array.
     *
     * @return array<string, string|null>
     */
    public function getAllAsMap(): array
    {
        return Setting::query()
            ->pluck('value', 'key')
            ->all();
    }

    /**
     * Get all setting models ordered by key.
     *
     * @return Collection<int, Setting>
     */
    public function all(): Collection
    {
        return Setting::query()
            ->orderBy('key')
            ->get();
    }

    /**
     * Find a setting by UUID.
     */
    public function findById(string $id): ?Setting
    {
        return Setting::query()->find($id);
    }

    /**
     * Create a new setting record.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): Setting
    {
        return Setting::query()->create($data);
    }

    /**
     * Update an existing setting record.
     *
     * @param array<string, mixed> $data
     */
    public function update(Setting $setting, array $data): Setting
    {
        $setting->update($data);

        return $setting;
    }

    /**
     * Delete a setting record.
     */
    public function delete(Setting $setting): bool
    {
        return (bool) $setting->delete();
    }
}
