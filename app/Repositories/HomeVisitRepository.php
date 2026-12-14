<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\HomeVisit;
use App\Models\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Handles database operations for home blood-draw visits.
 */
class HomeVisitRepository
{
    /**
     * Get paginated home visits with customer, staff, and services eager loaded.
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return HomeVisit::query()
            ->with(['customer', 'staff', 'services'])
            ->latest('scheduled_at')
            ->paginate($perPage);
    }

    /**
     * Find a home visit by UUID with related models loaded.
     */
    public function findById(string $id): ?HomeVisit
    {
        return HomeVisit::query()
            ->with(['customer', 'staff', 'services', 'transactions'])
            ->find($id);
    }

    /**
     * Create a home visit and attach requested services with booking prices.
     *
     * @param array<string, mixed> $data
     * @param list<string> $serviceIds
     */
    public function create(array $data, array $serviceIds = []): HomeVisit
    {
        return DB::transaction(function () use ($data, $serviceIds): HomeVisit {
            $homeVisit = HomeVisit::query()->create($data);

            if ($serviceIds !== []) {
                $homeVisit->services()->sync($this->buildServicePivot($serviceIds));
            }

            return $homeVisit->load(['customer', 'staff', 'services']);
        });
    }

    /**
     * Update a home visit and optionally sync its requested services.
     *
     * @param array<string, mixed> $data
     * @param list<string>|null $serviceIds
     */
    public function update(HomeVisit $homeVisit, array $data, ?array $serviceIds = null): HomeVisit
    {
        return DB::transaction(function () use ($homeVisit, $data, $serviceIds): HomeVisit {
            $homeVisit->update($data);

            if ($serviceIds !== null) {
                $homeVisit->services()->sync($this->buildServicePivot($serviceIds));
            }

            return $homeVisit->load(['customer', 'staff', 'services']);
        });
    }

    /**
     * Delete a home visit record.
     */
    public function delete(HomeVisit $homeVisit): bool
    {
        return (bool) $homeVisit->delete();
    }

    /**
     * Build pivot payload mapping service IDs to their current price.
     *
     * @param list<string> $serviceIds
     * @return array<string, array{price: string}>
     */
    private function buildServicePivot(array $serviceIds): array
    {
        $services = Service::query()
            ->whereIn('id', $serviceIds)
            ->get(['id', 'price']);

        $pivot = [];
        foreach ($services as $service) {
            $pivot[$service->id] = ['price' => (string) $service->price];
        }

        return $pivot;
    }
}
