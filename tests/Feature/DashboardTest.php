<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Document;
use App\Models\Notice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_dashboard_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_authenticated_employee_sees_live_database_counts_on_dashboard(): void
    {
        $department = Department::factory()->create(['name' => 'Engineering', 'code' => 'ENG']);
        $employee = User::factory()->create(['department_id' => $department->id]);
        User::factory()->count(2)->create(['department_id' => $department->id]);
        User::factory()->inactive()->create();

        Notice::factory()->for($employee, 'author')->create([
            'title' => 'Intranet Launch Notice',
        ]);
        Notice::factory()->for($employee, 'author')->draft()->create([
            'title' => 'Hidden Draft Notice',
        ]);
        Document::factory()->for($employee, 'uploader')->create([
            'title' => 'Staff Handbook',
        ]);

        $response = $this->actingAs($employee)->get('/dashboard');

        $response->assertOk()
            ->assertSee($employee->name)
            ->assertSee('Engineering')
            ->assertSee('Intranet Launch Notice')
            ->assertDontSee('Hidden Draft Notice')
            ->assertSee('Staff Handbook')
            ->assertDontSee('Administration');
    }

    public function test_administrator_sees_administration_link_on_dashboard(): void
    {
        $admin = User::factory()->administrator()->create();

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Administration')
            ->assertSee(route('admin.dashboard'), false);
    }

    public function test_dashboard_quick_navigation_links_to_upload_document(): void
    {
        $employee = User::factory()->create();

        $this->actingAs($employee)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Upload Document')
            ->assertSee(route('documents.create'), false)
            ->assertDontSee(route('admin.dashboard'), false);
    }
}
