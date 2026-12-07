<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    /**
     * Seed the development administrator and sample employee accounts.
     *
     * The password comes from the DEMO_USER_PASSWORD environment variable
     * (see config/app.php) so that no credentials live in application code.
     */
    public function run(): void
    {
        $demoPassword = config('app.demo_password');

        if (blank($demoPassword)) {
            throw new RuntimeException('Set DEMO_USER_PASSWORD in your .env file before seeding demonstration accounts.');
        }

        $password = Hash::make($demoPassword);
        $departmentIds = Department::pluck('id', 'code');

        $staff = [
            ['name' => 'Grace Mensah', 'email' => 'admin@teamboard.test', 'role' => UserRole::Administrator, 'department' => 'IT', 'job_title' => 'Intranet Administrator', 'date_joined' => '2019-03-04'],
            ['name' => 'Daniel Okafor', 'email' => 'daniel.okafor@teamboard.test', 'role' => UserRole::Employee, 'department' => 'EXEC', 'job_title' => 'Chief Operating Officer', 'date_joined' => '2017-09-11'],
            ['name' => 'Amelia Clarke', 'email' => 'amelia.clarke@teamboard.test', 'role' => UserRole::Employee, 'department' => 'HR', 'job_title' => 'HR Manager', 'date_joined' => '2020-01-13'],
            ['name' => 'Samuel Boateng', 'email' => 'samuel.boateng@teamboard.test', 'role' => UserRole::Employee, 'department' => 'IT', 'job_title' => 'Systems Engineer', 'date_joined' => '2021-06-01'],
            ['name' => 'Priya Sharma', 'email' => 'priya.sharma@teamboard.test', 'role' => UserRole::Employee, 'department' => 'FIN', 'job_title' => 'Finance Officer', 'date_joined' => '2022-02-21'],
            ['name' => 'Oliver Bennett', 'email' => 'oliver.bennett@teamboard.test', 'role' => UserRole::Employee, 'department' => 'MKT', 'job_title' => 'Communications Lead', 'date_joined' => '2018-11-05'],
            ['name' => 'Fatima Bello', 'email' => 'fatima.bello@teamboard.test', 'role' => UserRole::Employee, 'department' => 'OPS', 'job_title' => 'Operations Coordinator', 'date_joined' => '2023-04-17'],
            ['name' => 'Thomas Reid', 'email' => 'thomas.reid@teamboard.test', 'role' => UserRole::Employee, 'department' => 'ACA', 'job_title' => 'Programme Leader', 'date_joined' => '2016-08-29'],
            ['name' => 'Chloe Adeyemi', 'email' => 'chloe.adeyemi@teamboard.test', 'role' => UserRole::Employee, 'department' => 'HR', 'job_title' => 'Recruitment Officer', 'date_joined' => '2024-01-08'],
            ['name' => 'Kwame Asante', 'email' => 'kwame.asante@teamboard.test', 'role' => UserRole::Employee, 'department' => 'IT', 'job_title' => 'IT Support Analyst', 'date_joined' => '2025-05-12'],
        ];

        foreach ($staff as $member) {
            User::updateOrCreate(['email' => $member['email']], [
                'name' => $member['name'],
                'password' => $password,
                'role' => $member['role'],
                'department_id' => $departmentIds[$member['department']] ?? null,
                'job_title' => $member['job_title'],
                'phone' => fake()->numerify('+44 7### ######'),
                'date_joined' => $member['date_joined'],
                'email_verified_at' => now(),
                'is_active' => true,
            ]);
        }
    }
}
