<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Handles database operations for laboratory test services.
 */
class ServiceRepository
{
    /**
     * Get paginated lab services.
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Service::query()
            ->orderBy('category')
            ->orderBy('name_en')
            ->paginate($perPage);
    }

    /**
     * Get all active lab services.
     *
     * @return Collection<int, Service>
     */
    public function getActive(): Collection
    {
        return Service::query()
            ->where('is_active', true)
            ->orderBy('category')
            ->orderBy('name_en')
            ->get();
    }

    /**
     * Find a lab service by UUID.
     */
    public function findById(string $id): ?Service
    {
        return Service::query()->find($id);
    }

    /**
     * Create a new lab service.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): Service
    {
        return Service::query()->create($data);
    }

    /**
     * Update an existing lab service.
     *
     * @param array<string, mixed> $data
     */
    public function update(Service $service, array $data): Service
    {
        $service->update($data);

        return $service;
    }

    /**
     * Delete a lab service.
     */
    public function delete(Service $service): bool
    {
        return (bool) $service->delete();
    }
}
