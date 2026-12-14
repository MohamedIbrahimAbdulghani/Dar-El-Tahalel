<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Tests public website routes and session authentication.
 */
class PublicAndAuthTest extends TestCase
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
     * Verify home page loads with seeded settings.
     */
    public function test_public_home_page_displays_lab_settings(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Dar El-Tahalel');
        $response->assertSee('01090696933');
    }

    /**
     * Verify visitors can submit a contact message from the website.
     */
    public function test_visitor_can_submit_contact_message(): void
    {
        $response = $this->post(route('contact-messages.store'), [
            'name' => 'Kareem',
            'phone' => '01011223344',
            'email' => 'kareem@example.com',
            'message' => 'Need home visit tomorrow.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Kareem',
            'phone' => '01011223344',
            'is_read' => false,
        ]);
    }

    /**
     * Verify active users can log in and log out via session auth.
     */
    public function test_active_user_can_login_and_logout(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole(UserRole::Staff->value);

        $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    /**
     * Verify wrong email and wrong password return the exact same generic message.
     */
    public function test_wrong_email_and_wrong_password_return_same_generic_message(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole(UserRole::Staff->value);

        $wrongEmailResponse = $this->post(route('login.attempt'), [
            'email' => 'nonexistent@example.com',
            'password' => 'password',
        ]);
        $wrongEmailResponse->assertSessionHasErrors([
            'email' => __('ui.auth.invalid_credentials'),
        ]);

        $wrongPasswordResponse = $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);
        $wrongPasswordResponse->assertSessionHasErrors([
            'email' => __('ui.auth.invalid_credentials'),
        ]);

        $this->assertGuest();
    }

    /**
     * Verify inactive users with correct password see the inactive account message.
     */
    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->create(['is_active' => false]);
        $user->assignRole(UserRole::Staff->value);

        $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors([
            'email' => __('ui.auth.inactive_account'),
        ]);

        $this->assertGuest();
    }

    /**
     * Verify inactive users with wrong password see the generic credentials message.
     */
    public function test_inactive_user_with_wrong_password_sees_generic_message(): void
    {
        $user = User::factory()->create(['is_active' => false]);
        $user->assignRole(UserRole::Staff->value);

        $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors([
            'email' => __('ui.auth.invalid_credentials'),
        ]);

        $this->assertGuest();
    }

    /**
     * Verify login locks out after five failed attempts and clears on success.
     */
    public function test_login_locks_out_after_five_failed_attempts(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole(UserRole::Staff->value);

        $throttleKey = Str::transliterate(Str::lower($user->email) . '|127.0.0.1');
        RateLimiter::clear($throttleKey);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.attempt'), [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $lockoutResponse = $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $lockoutResponse->assertSessionHasErrors('email');
        $lockoutResponse->assertSessionHas('lockout_seconds');
        $this->assertGuest();

        RateLimiter::clear($throttleKey);

        $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertSame(0, RateLimiter::attempts($throttleKey));
    }
}
