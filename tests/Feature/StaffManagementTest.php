<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Tests Staff Management DataTables, CRUD, soft-deleted validation,
 * self-protection, activation toggle, password reset, and login blocking.
 */
class StaffManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $this->owner = User::factory()->create(['is_active' => true]);
        $this->owner->assignRole(UserRole::Owner->value);
    }

    public function test_owner_can_query_staff_datatable_with_filters_and_search(): void
    {
        $accountant = User::factory()->create(['name' => 'Nadia Accountant', 'is_active' => true]);
        $accountant->assignRole(UserRole::Accountant->value);

        $inactiveStaff = User::factory()->create(['name' => 'Karim Inactive', 'is_active' => false]);
        $inactiveStaff->assignRole(UserRole::Staff->value);

        $this->actingAs($this->owner)
            ->getJson(route('users.index', ['role' => 'accountant']), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonFragment(['name' => 'Nadia Accountant'])
            ->assertJsonMissing(['name' => 'Karim Inactive']);

        $this->actingAs($this->owner)
            ->getJson(route('users.index', ['status' => 'inactive']), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonFragment(['name' => 'Karim Inactive'])
            ->assertJsonMissing(['name' => 'Nadia Accountant']);

        $this->actingAs($this->owner)
            ->getJson(route('users.index', ['search' => ['value' => 'Nadia']]), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonFragment(['name' => 'Nadia Accountant'])
            ->assertJsonMissing(['name' => 'Karim Inactive']);
    }

    public function test_soft_deleted_email_or_phone_shows_clear_validation_and_does_not_restore(): void
    {
        $deleted = User::factory()->create([
            'email' => 'deleted@dareltahalel.com',
            'phone' => '01077778888',
        ]);
        $deleted->assignRole(UserRole::Staff->value);
        $deleted->delete();

        $this->actingAs($this->owner)
            ->withSession(['locale' => 'en'])
            ->post(route('users.store'), [
                'name' => 'Attempt Restore',
                'email' => 'deleted@dareltahalel.com',
                'phone' => '01077778888',
                'password' => 'password123',
                'role' => UserRole::Staff->value,
            ])
            ->assertSessionHasErrors([
                'email' => __('ui.users.validation.email_soft_deleted', [], 'en'),
                'phone' => __('ui.users.validation.phone_soft_deleted', [], 'en'),
            ]);

        $this->actingAs($this->owner)
            ->withSession(['locale' => 'ar'])
            ->post(route('users.store'), [
                'name' => 'محاولة استعادة',
                'email' => 'deleted@dareltahalel.com',
                'phone' => '01077778888',
                'password' => 'password123',
                'role' => UserRole::Staff->value,
            ])
            ->assertSessionHasErrors([
                'email' => __('ui.users.validation.email_soft_deleted', [], 'ar'),
                'phone' => __('ui.users.validation.phone_soft_deleted', [], 'ar'),
            ]);

        $this->assertSoftDeleted('users', ['id' => $deleted->id]);
    }

    public function test_owner_can_edit_change_role_reset_password_and_toggle_active(): void
    {
        $staff = User::factory()->create([
            'is_active' => true,
            'password' => Hash::make('oldpassword'),
        ]);
        $staff->assignRole(UserRole::Staff->value);

        $this->actingAs($this->owner)
            ->put(route('users.update', $staff), [
                'name' => 'Updated Staff Name',
                'email' => $staff->email,
                'phone' => $staff->phone,
                'role' => UserRole::Accountant->value,
                'is_active' => '1',
            ])
            ->assertRedirect(route('users.index'));

        $this->assertTrue($staff->fresh()->hasRole(UserRole::Accountant->value));

        $this->actingAs($this->owner)
            ->patch(route('users.reset-password', $staff), [
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect();

        $this->assertTrue(Hash::check('newpassword123', $staff->fresh()->password));

        $this->actingAs($this->owner)
            ->patchJson(route('users.toggle-active', $staff), [], ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk();

        $this->assertFalse($staff->fresh()->is_active);

        // Inactive account cannot log in
        auth()->logout();

        $this->post(route('login.attempt'), [
            'email' => $staff->email,
            'password' => 'newpassword123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_owner_cannot_delete_or_deactivate_own_account(): void
    {
        $this->actingAs($this->owner)
            ->deleteJson(route('users.destroy', $this->owner), [], ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(422);

        $this->assertDatabaseHas('users', [
            'id' => $this->owner->id,
            'deleted_at' => null,
        ]);

        $this->actingAs($this->owner)
            ->patchJson(route('users.toggle-active', $this->owner), [], ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(422);

        $this->assertTrue($this->owner->fresh()->is_active);
    }
}
