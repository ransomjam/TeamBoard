<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with demonstration data.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('Demonstration data must not be seeded in production.');
        }

        $this->call([
            DepartmentSeeder::class,
            UserSeeder::class,
            NoticeSeeder::class,
            DocumentSeeder::class,
        ]);
    }
}
