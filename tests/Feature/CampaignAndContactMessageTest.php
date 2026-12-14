<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\CampaignStatus;
use App\Enums\UserRole;
use App\Models\Campaign;
use App\Models\ContactMessage;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests bulk customer message campaigns and contact message management.
 */
class CampaignAndContactMessageTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;

    /**
     * Seed roles and authenticate a staff user.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->staff = User::factory()->create();
        $this->staff->assignRole(UserRole::Staff->value);
    }

    /**
     * Verify only owner can manage bulk message campaigns.
     */
    public function test_owner_can_manage_bulk_campaigns_while_staff_is_forbidden(): void
    {
        $owner = User::factory()->create();
        $owner->assignRole(UserRole::Owner->value);

        $this->actingAs($this->staff)->get(route('campaigns.index'))->assertForbidden();

        $this->actingAs($owner)->post(route('campaigns.store'), [
            'title' => 'Checkup Reminder',
            'message' => 'Book your annual lab checkup at Dar El-Tahalel.',
            'audience_type' => 'all_customers',
            'status' => CampaignStatus::Draft->value,
            'recipients_count' => 100,
        ])->assertRedirect(route('campaigns.index'));

        $campaign = Campaign::query()->where('title', 'Checkup Reminder')->firstOrFail();
        $this->assertSame($owner->id, $campaign->created_by);
        $this->assertSame(CampaignStatus::Draft, $campaign->status);

        $this->actingAs($owner)->put(route('campaigns.update', $campaign), [
            'title' => 'Checkup Reminder Updated',
            'message' => 'Updated message',
            'audience_type' => 'all_customers',
            'status' => CampaignStatus::Sent->value,
            'recipients_count' => 100,
            'sent_count' => 98,
            'failed_count' => 2,
        ])->assertRedirect(route('campaigns.index'));

        $this->assertSame(CampaignStatus::Sent, $campaign->fresh()->status);
    }

    /**
     * Verify only the owner can view, DataTable-query, mark as read, and delete contact messages,
     * while staff and accountant receive 403 Forbidden.
     */
    public function test_owner_can_view_and_delete_contact_messages_while_staff_and_accountant_are_forbidden(): void
    {
        $owner = User::factory()->create();
        $owner->assignRole(UserRole::Owner->value);

        $accountant = User::factory()->create();
        $accountant->assignRole(UserRole::Accountant->value);

        $message = ContactMessage::factory()->create([
            'name' => 'Test Inquiry',
            'is_read' => false,
        ]);

        // Staff and accountant are forbidden
        $this->actingAs($this->staff)->get(route('contact-messages.index'))->assertForbidden();
        $this->actingAs($this->staff)->get(route('contact-messages.show', $message))->assertForbidden();
        $this->actingAs($accountant)->get(route('contact-messages.index'))->assertForbidden();
        $this->actingAs($accountant)->delete(route('contact-messages.destroy', $message))->assertForbidden();

        // Owner can view index and Yajra DataTable AJAX response
        $this->actingAs($owner)->get(route('contact-messages.index'))->assertOk();
        $this->actingAs($owner)
            ->getJson(route('contact-messages.index'), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonFragment(['name' => 'Test Inquiry']);

        // Owner can mark as read via AJAX
        $this->actingAs($owner)
            ->patchJson(route('contact-messages.update', $message), ['is_read' => true], ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk();
        $this->assertTrue($message->fresh()->is_read);

        // Owner can view details and delete
        $this->actingAs($owner)->get(route('contact-messages.show', $message))->assertOk();
        $this->actingAs($owner)->delete(route('contact-messages.destroy', $message))
            ->assertRedirect(route('contact-messages.index'));
        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }
}
