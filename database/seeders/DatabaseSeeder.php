<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'manager@example.com'],
            ['name' => 'Manager', 'password' => bcrypt('password'), 'role' => 'manager']
        );

        User::updateOrCreate(
            ['email' => 'employee@example.com'],
            ['name' => 'Employee', 'password' => bcrypt('password'), 'role' => 'employee']
        );

        User::updateOrCreate(
            ['email' => 'client@example.com'],
            ['name' => 'Client', 'password' => bcrypt('password'), 'role' => 'client']
        );
    }
}
