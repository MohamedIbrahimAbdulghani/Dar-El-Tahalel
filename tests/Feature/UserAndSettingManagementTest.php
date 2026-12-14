<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests user and setting management and owner-only role restrictions.
 */
class UserAndSettingManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Seed roles and settings before each test.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, SettingSeeder::class]);
    }

    /**
     * Verify seeded settings match required laboratory data.
     */
    public function test_seeded_settings_match_laboratory_requirements(): void
    {
        $this->assertDatabaseHas('settings', ['key' => 'phone', 'value' => '01090696933']);
        $this->assertDatabaseHas('settings', ['key' => 'address_ar', 'value' => 'الشرقية، ديرب نجم، أمام مستشفى ديرب نجم']);
        $this->assertDatabaseHas('settings', ['key' => 'address_en', 'value' => 'Sharqia, Diarb Negm, in front of Diarb Negm Hospital']);
        $this->assertDatabaseHas('settings', ['key' => 'facebook_url', 'value' => 'https://www.facebook.com/dareltahalel']);
        $this->assertDatabaseHas('settings', ['key' => 'working_hours', 'value' => null]);
    }

    /**
     * Verify only owner can manage users and settings.
     */
    public function test_owner_can_manage_users_and_settings_while_staff_is_forbidden(): void
    {
        $owner = User::factory()->create();
        $owner->assignRole(UserRole::Owner->value);

        $staff = User::factory()->create();
        $staff->assignRole(UserRole::Staff->value);

        $this->actingAs($staff)->get(route('users.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('settings.index'))->assertForbidden();

        $this->actingAs($owner)->get(route('users.index'))->assertOk();
        $this->actingAs($owner)->post(route('users.store'), [
            'name' => 'New Staff',
            'email' => 'newstaff@dareltahalel.com',
            'phone' => '01055555555',
            'password' => 'password123',
            'is_active' => '1',
            'role' => UserRole::Staff->value,
        ])->assertRedirect(route('users.index'));

        $created = User::query()->where('email', 'newstaff@dareltahalel.com')->firstOrFail();
        $this->assertTrue($created->hasRole(UserRole::Staff->value));

        $this->actingAs($owner)->delete(route('users.destroy', $created))->assertRedirect(route('users.index'));
        $this->assertSoftDeleted('users', ['id' => $created->id]);

        $setting = Setting::query()->where('key', 'working_hours')->firstOrFail();
        $this->actingAs($owner)->put(route('settings.update', $setting), [
            'key' => 'working_hours',
            'value' => '9 AM - 11 PM',
        ])->assertRedirect(route('settings.index'));

        $this->assertDatabaseHas('settings', ['key' => 'working_hours', 'value' => '9 AM - 11 PM']);
    }
}
