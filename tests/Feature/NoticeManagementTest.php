<?php

namespace Tests\Feature;

use App\Enums\NoticeCategory;
use App\Enums\NoticePriority;
use App\Enums\NoticeStatus;
use App\Models\Notice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoticeManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_announcements(): void
    {
        $this->get('/notices')->assertRedirect('/login');
        $this->get('/notices/create')->assertRedirect('/login');
    }

    public function test_employee_can_create_edit_and_delete_their_own_announcement(): void
    {
        $employee = User::factory()->create();

        $createResponse = $this->actingAs($employee)->post('/notices', [
            'title' => 'Server Upgrade Schedule',
            'body' => 'Systems will be upgraded on Saturday morning.',
            'category' => NoticeCategory::IT->value,
            'priority' => NoticePriority::Important->value,
            'status' => NoticeStatus::Published->value,
            'expires_at' => now()->addWeek()->toDateString(),
        ]);

        $notice = Notice::where('title', 'Server Upgrade Schedule')->firstOrFail();
        $createResponse->assertRedirect(route('notices.show', $notice));

        $this->actingAs($employee)
            ->put(route('notices.update', $notice), [
                'title' => 'Server Upgrade Rescheduled',
                'body' => 'Systems will now be upgraded on Sunday.',
                'category' => NoticeCategory::IT->value,
                'priority' => NoticePriority::Urgent->value,
                'status' => NoticeStatus::Published->value,
                'expires_at' => now()->addWeeks(2)->toDateString(),
            ])
            ->assertRedirect(route('notices.show', $notice));

        $this->assertDatabaseHas('notices', [
            'id' => $notice->id,
            'title' => 'Server Upgrade Rescheduled',
            'priority' => NoticePriority::Urgent->value,
        ]);

        $this->actingAs($employee)
            ->delete(route('notices.destroy', $notice))
            ->assertRedirect(route('notices.index'));

        $this->assertDatabaseMissing('notices', ['id' => $notice->id]);
    }

    public function test_employee_cannot_edit_or_delete_another_employees_announcement(): void
    {
        $author = User::factory()->create();
        $otherEmployee = User::factory()->create();
        $notice = Notice::factory()->for($author, 'author')->create();

        $this->actingAs($otherEmployee)
            ->get(route('notices.edit', $notice))
            ->assertForbidden();

        $this->actingAs($otherEmployee)
            ->put(route('notices.update', $notice), [
                'title' => 'Hijacked Title',
                'body' => 'Hijacked Body',
                'category' => NoticeCategory::General->value,
                'priority' => NoticePriority::Normal->value,
                'status' => NoticeStatus::Published->value,
            ])
            ->assertForbidden();

        $this->actingAs($otherEmployee)
            ->delete(route('notices.destroy', $notice))
            ->assertForbidden();
    }

    public function test_administrator_can_manage_any_employees_announcement(): void
    {
        $author = User::factory()->create();
        $admin = User::factory()->administrator()->create();
        $notice = Notice::factory()->for($author, 'author')->create();

        $this->actingAs($admin)
            ->put(route('notices.update', $notice), [
                'title' => 'Updated By Admin',
                'body' => 'Reviewed and clarified by admin.',
                'category' => NoticeCategory::Policy->value,
                'priority' => NoticePriority::Important->value,
                'status' => NoticeStatus::Published->value,
            ])
            ->assertRedirect(route('notices.show', $notice));

        $this->assertDatabaseHas('notices', [
            'id' => $notice->id,
            'title' => 'Updated By Admin',
        ]);

        $this->actingAs($admin)
            ->delete(route('notices.destroy', $notice))
            ->assertRedirect(route('notices.index'));

        $this->assertDatabaseMissing('notices', ['id' => $notice->id]);
    }

    public function test_announcements_can_be_searched_and_filtered_and_hide_expired_or_draft_items(): void
    {
        $viewer = User::factory()->create();
        $author = User::factory()->create();

        Notice::factory()->for($author, 'author')->urgent()->create([
            'title' => 'Emergency Network Notice',
            'category' => NoticeCategory::IT,
        ]);
        Notice::factory()->for($author, 'author')->create([
            'title' => 'Annual Picnic',
            'category' => NoticeCategory::Events,
            'priority' => NoticePriority::Normal,
        ]);
        Notice::factory()->for($author, 'author')->expired()->create([
            'title' => 'Expired Notice',
            'category' => NoticeCategory::IT,
            'priority' => NoticePriority::Urgent,
        ]);
        Notice::factory()->for($author, 'author')->draft()->create([
            'title' => 'Secret Draft Notice',
            'category' => NoticeCategory::IT,
        ]);

        $this->actingAs($viewer)
            ->get('/notices?search=Network&category=it&priority=urgent')
            ->assertOk()
            ->assertSee('Emergency Network Notice')
            ->assertDontSee('Annual Picnic')
            ->assertDontSee('Expired Notice')
            ->assertDontSee('Secret Draft Notice');
    }

    public function test_announcement_validation_rejects_missing_fields_and_past_expiry_date(): void
    {
        $employee = User::factory()->create();

        $this->actingAs($employee)
            ->post('/notices', [
                'title' => '',
                'body' => '',
                'category' => 'invalid-category',
                'priority' => 'invalid-priority',
                'status' => 'published',
                'expires_at' => now()->subDay()->toDateString(),
            ])
            ->assertSessionHasErrors(['title', 'body', 'category', 'priority', 'expires_at']);
    }

    public function test_announcement_empty_state_reflects_scope_and_active_filters(): void
    {
        $employee = User::factory()->create();

        $this->actingAs($employee)
            ->get('/notices')
            ->assertOk()
            ->assertSee('No published announcements yet')
            ->assertDontSee('No announcements match your filters');

        $this->actingAs($employee)
            ->get('/notices?scope=mine')
            ->assertOk()
            ->assertSee('You have not created any announcements yet')
            ->assertDontSee('No announcements match your filters');

        $this->actingAs($employee)
            ->get('/notices?search=nonexistent')
            ->assertOk()
            ->assertSee('No announcements match your filters');
    }
}
