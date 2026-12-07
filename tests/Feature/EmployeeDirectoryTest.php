<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_directory_shows_active_employees_and_hides_inactive_employees(): void
    {
        $viewer = User::factory()->create(['name' => 'Viewer Staff']);
        $active = User::factory()->create(['name' => 'Alice Active']);
        $inactive = User::factory()->inactive()->create(['name' => 'Bob Inactive']);

        $this->actingAs($viewer)
            ->get('/employees')
            ->assertOk()
            ->assertSee('Alice Active')
            ->assertDontSee('Bob Inactive');

        $this->actingAs($viewer)
            ->get(route('employees.show', $active))
            ->assertOk()
            ->assertSee('Alice Active');

        $this->actingAs($viewer)
            ->get(route('employees.show', $inactive))
            ->assertForbidden();
    }

    public function test_directory_supports_name_search_and_department_filtering(): void
    {
        $hr = Department::factory()->create(['name' => 'Human Resources', 'code' => 'HR']);
        $it = Department::factory()->create(['name' => 'Information Technology', 'code' => 'IT']);

        $viewer = User::factory()->create(['department_id' => $it->id]);
        User::factory()->create(['name' => 'Clara HR', 'department_id' => $hr->id]);
        User::factory()->create(['name' => 'David IT', 'department_id' => $it->id]);

        $this->actingAs($viewer)
            ->get('/employees?search=Clara&department='.$hr->id)
            ->assertOk()
            ->assertSee('Clara HR')
            ->assertDontSee('David IT');
    }

    public function test_regular_employee_cannot_modify_other_employees(): void
    {
        $employee = User::factory()->create();
        $colleague = User::factory()->create();

        $this->actingAs($employee)
            ->get(route('admin.employees.edit', $colleague))
            ->assertForbidden();

        $this->actingAs($employee)
            ->put(route('admin.employees.update', $colleague), [
                'name' => 'Changed Name',
                'email' => $colleague->email,
                'role' => 'employee',
            ])
            ->assertForbidden();
    }
}
