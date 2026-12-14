<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Campaign;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Handles database operations for bulk customer message campaigns.
 */
class CampaignRepository
{
    /**
     * Get paginated campaigns with creator eager loaded.
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Campaign::query()
            ->with('creator')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Find a campaign by UUID with creator loaded.
     */
    public function findById(string $id): ?Campaign
    {
        return Campaign::query()
            ->with('creator')
            ->find($id);
    }

    /**
     * Create a new bulk message campaign.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): Campaign
    {
        return Campaign::query()
            ->create($data)
            ->load('creator');
    }

    /**
     * Update an existing campaign.
     *
     * @param array<string, mixed> $data
     */
    public function update(Campaign $campaign, array $data): Campaign
    {
        $campaign->update($data);

        return $campaign->load('creator');
    }

    /**
     * Delete a campaign.
     */
    public function delete(Campaign $campaign): bool
    {
        return (bool) $campaign->delete();
    }
}
