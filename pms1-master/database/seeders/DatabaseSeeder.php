<?php

namespace Database\Seeders;

use App\Models\User;
use App\Enums\Role; // Make sure you have this enum
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Admin (using User model)
        User::create([
            'name' => 'ines',
            'email' => 'ines@gmail.com',
            'password' => Hash::make('1108ines'),
            'role' => Role::ADMIN->value
        ]);

        // Create Client (using User model)
        User::create([
            'name' => 'hadil',
            'email' => 'hadil@gmail.com',
            'password' => Hash::make('hadil2505'),
            'role' => Role::CLIENT->value
        ]);

        // Create Manager (using User model)
        User::create([
            'name' => 'afnane',
            'email' => 'afnane@gmail.com',
            'password' => Hash::make('afnane1708'),
            'role' => Role::MANAGER->value
        ]);

        // Create Employee (using User model)
        User::create([
            'name' => 'rihab',
            'email' => 'rihab@gmail.com',
            'password' => Hash::make('rihab2006'),
            'role' => Role::EMPLOYEE->value
        ]);
    }
}