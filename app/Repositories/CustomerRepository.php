<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Handles database operations for laboratory customers.
 */
class CustomerRepository
{
    /**
     * Get paginated customers with visit counts.
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Customer::query()
            ->withCount('homeVisits')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get all customers ordered by name.
     *
     * @return Collection<int, Customer>
     */
    public function all(): Collection
    {
        return Customer::query()
            ->orderBy('name')
            ->get();
    }

    /**
     * Find a customer by UUID with home visits and transactions loaded.
     */
    public function findById(string $id): ?Customer
    {
        return Customer::query()
            ->with(['homeVisits.services', 'transactions'])
            ->find($id);
    }

    /**
     * Create a new customer record.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): Customer
    {
        return Customer::query()->create($data);
    }

    /**
     * Update an existing customer record.
     *
     * @param array<string, mixed> $data
     */
    public function update(Customer $customer, array $data): Customer
    {
        $customer->update($data);

        return $customer;
    }

    /**
     * Soft-delete a customer record.
     */
    public function delete(Customer $customer): bool
    {
        return (bool) $customer->delete();
    }
}
