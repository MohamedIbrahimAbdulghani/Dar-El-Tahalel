<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds default laboratory users and assigns their roles.
 */
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $owner = User::query()->firstOrCreate(
            ['email' => 'owner@dareltahalel.com'],
            [
                'name' => 'Dr. Salwa El-Sisi',
                'phone' => '01090696933',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $owner->syncRoles([UserRole::Owner->value]);

        $accountant = User::query()->firstOrCreate(
            ['email' => 'accountant@dareltahalel.com'],
            [
                'name' => 'Lab Accountant',
                'phone' => '01000000001',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $accountant->syncRoles([UserRole::Accountant->value]);

        $staff = User::query()->firstOrCreate(
            ['email' => 'staff@dareltahalel.com'],
            [
                'name' => 'Lab Staff',
                'phone' => '01000000002',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $staff->syncRoles([UserRole::Staff->value]);
    }
}
