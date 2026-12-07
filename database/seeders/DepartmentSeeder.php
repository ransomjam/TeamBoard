<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Seed the organisation's departments.
     */
    public function run(): void
    {
        $departments = [
            ['name' => 'Executive Office', 'code' => 'EXEC', 'description' => 'Senior leadership and strategic planning.'],
            ['name' => 'Human Resources', 'code' => 'HR', 'description' => 'Recruitment, staff welfare and employee relations.'],
            ['name' => 'Information Technology', 'code' => 'IT', 'description' => 'Systems, networks, intranet and user support.'],
            ['name' => 'Finance', 'code' => 'FIN', 'description' => 'Budgeting, payroll and financial reporting.'],
            ['name' => 'Marketing & Communications', 'code' => 'MKT', 'description' => 'Brand, campaigns and internal communications.'],
            ['name' => 'Operations', 'code' => 'OPS', 'description' => 'Facilities, logistics and day-to-day operations.'],
            ['name' => 'Academic Affairs', 'code' => 'ACA', 'description' => 'Curriculum, teaching quality and student programmes.'],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(['code' => $department['code']], $department);
        }
    }
}
