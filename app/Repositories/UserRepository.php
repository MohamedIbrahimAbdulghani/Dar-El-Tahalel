<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Handles database operations for laboratory users.
 */
class UserRepository
{
    /**
     * Build the base query for the staff DataTable with optional role and status filters.
     */
    public function queryForDataTable(?string $role = null, ?string $status = null): Builder
    {
        return User::query()
            ->with('roles')
            ->when(
                filled($role),
                fn (Builder $query): Builder => $query->whereHas('roles', fn (Builder $roleQuery): Builder => $roleQuery->where('name', $role))
            )
            ->when(
                $status === 'active' || $status === 'inactive',
                fn (Builder $query): Builder => $query->where('is_active', $status === 'active')
            )
            ->latest();
    }

    /**
     * Get paginated users with their assigned roles.
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return User::query()
            ->with('roles')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get all active staff members.
     *
     * @return Collection<int, User>
     */
    public function getActiveStaff(): Collection
    {
        return User::query()
            ->with('roles')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Find a user by UUID with roles loaded.
     */
    public function findById(string $id): ?User
    {
        return User::query()
            ->with('roles')
            ->find($id);
    }

    /**
     * Create a new user and assign a role.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data, ?UserRole $role = null): User
    {
        $user = User::query()->create($data);

        if ($role !== null) {
            $user->assignRole($role->value);
        }

        return $user->load('roles');
    }

    /**
     * Update an existing user and optionally sync their role.
     *
     * @param array<string, mixed> $data
     */
    public function update(User $user, array $data, ?UserRole $role = null): User
    {
        $user->update($data);

        if ($role !== null) {
            $user->syncRoles([$role->value]);
        }

        return $user->load('roles');
    }

    /**
     * Soft-delete a user.
     */
    public function delete(User $user): bool
    {
        return (bool) $user->delete();
    }
}
