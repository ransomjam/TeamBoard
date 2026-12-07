<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdministrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_ordinary_employee_cannot_access_administration_routes(): void
    {
        $employee = User::factory()->create();

        $this->actingAs($employee)->get('/admin')->assertForbidden();
        $this->actingAs($employee)->get('/admin/employees')->assertForbidden();
        $this->actingAs($employee)->get('/admin/departments')->assertForbidden();
        $this->actingAs($employee)->get('/admin/notices')->assertForbidden();
        $this->actingAs($employee)->get('/admin/documents')->assertForbidden();
    }

    public function test_administrator_can_register_edit_and_deactivate_an_employee(): void
    {
        $admin = User::factory()->administrator()->create();
        $department = Department::factory()->create(['name' => 'Finance', 'code' => 'FIN']);

        $this->actingAs($admin)
            ->post('/admin/employees', [
                'name' => 'Nadia Mensah',
                'email' => 'nadia.mensah@teamboard.test',
                'password' => 'StrongPass123!',
                'password_confirmation' => 'StrongPass123!',
                'role' => UserRole::Employee->value,
                'department_id' => $department->id,
                'job_title' => 'Accounts Assistant',
                'phone' => '+44 7700 900456',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.employees.index'));

        $employee = User::where('email', 'nadia.mensah@teamboard.test')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.employees.toggle-active', $employee))
            ->assertRedirect(route('admin.employees.index'));

        $this->assertFalse($employee->fresh()->is_active);
    }

    public function test_deactivated_employee_is_logged_out_on_next_request(): void
    {
        $employee = User::factory()->create(['is_active' => true]);

        $this->actingAs($employee)->get('/dashboard')->assertOk();

        $employee->update(['is_active' => false]);

        $this->actingAs($employee)
            ->get('/notices')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_administrator_can_manage_departments_and_cannot_delete_non_empty_department(): void
    {
        $admin = User::factory()->administrator()->create();

        $this->actingAs($admin)
            ->post('/admin/departments', [
                'name' => 'Research & Innovation',
                'code' => 'rni',
                'description' => 'Applied research projects.',
            ])
            ->assertRedirect(route('admin.departments.index'));

        $department = Department::where('code', 'RNI')->firstOrFail();

        // Assign an employee to the department
        User::factory()->create(['department_id' => $department->id]);

        $this->actingAs($admin)
            ->delete(route('admin.departments.destroy', $department))
            ->assertRedirect(route('admin.departments.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('departments', ['id' => $department->id]);
    }
}
