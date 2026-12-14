<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

/**
 * Seeds the Spatie Permission roles and permissions for the laboratory.
 */
class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'home-visits.view',
            'home-visits.create',
            'home-visits.edit',
            'home-visits.delete',

            'inventory.view',
            'inventory.create',
            'inventory.edit',
            'inventory.delete',

            'customers.view',
            'customers.create',
            'customers.edit',
            'customers.delete',

            'services.view',
            'services.create',
            'services.edit',
            'services.delete',

            'campaigns.view',
            'campaigns.create',
            'campaigns.edit',
            'campaigns.delete',

            'suppliers.view',
            'suppliers.create',
            'suppliers.edit',
            'suppliers.delete',

            'supplier-purchases.view',
            'supplier-purchases.create',
            'supplier-purchases.edit',
            'supplier-purchases.delete',

            'transactions.view',
            'transactions.create',
            'transactions.edit',
            'transactions.delete',

            'users.view',
            'users.create',
            'users.edit',
            'users.delete',

            'settings.view',
            'settings.create',
            'settings.edit',
            'settings.delete',

            'contact-messages.view',
            'contact-messages.edit',
            'contact-messages.delete',
        ];

        foreach ($permissions as $permissionName) {
            Permission::query()->firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
            ]);
        }

        $roles = [];
        foreach (UserRole::cases() as $role) {
            $roles[$role->value] = Role::query()->firstOrCreate([
                'name' => $role->value,
                'guard_name' => 'web',
            ]);
        }

        $roles[UserRole::Owner->value]->syncPermissions($permissions);

        $roles[UserRole::Accountant->value]->syncPermissions([
            'suppliers.view',
            'suppliers.create',
            'suppliers.edit',
            'suppliers.delete',
            'supplier-purchases.view',
            'supplier-purchases.create',
            'supplier-purchases.edit',
            'supplier-purchases.delete',
            'transactions.view',
            'transactions.create',
            'transactions.edit',
            'transactions.delete',
        ]);

        $roles[UserRole::Staff->value]->syncPermissions([
            'home-visits.view',
            'home-visits.create',
            'home-visits.edit',
            'home-visits.delete',
            'inventory.view',
            'inventory.create',
            'inventory.edit',
            'inventory.delete',
            'customers.view',
            'customers.create',
            'customers.edit',
            'services.view',
        ]);
    }
}
