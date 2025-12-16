<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $adminRole = \Spatie\Permission\Models\Role::create(['name' => 'Admin']);
        $managerRole = \Spatie\Permission\Models\Role::create(['name' => 'Manager']);
        $employeeRole = \Spatie\Permission\Models\Role::create(['name' => 'Employee']);
        $userRole = \Spatie\Permission\Models\Role::create(['name' => 'User']);

        // Create default admin user
        // Credentials: admin@erms.com / password123
        $admin = \App\Models\User::create([
            'name' => 'System Administrator',
            'email' => 'admin@erms.com',
            'password' => 'password123', // Auto-hashed by Laravel due to 'hashed' cast
        ]);
        $admin->assignRole('Admin');

        // Create sample manager
        $manager = \App\Models\User::create([
            'name' => 'John Manager',
            'email' => 'manager@erms.com',
            'password' => 'password123',
        ]);
        $manager->assignRole('Manager');

        // Create sample employee
        $employee = \App\Models\User::create([
            'name' => 'Jane Employee',
            'email' => 'employee@erms.com',
            'password' => 'password123',
        ]);
        $employee->assignRole('Employee');

        // Create sample user
        $user = \App\Models\User::create([
            'name' => 'Bob User',
            'email' => 'user@erms.com',
            'password' => 'password123',
        ]);
        $user->assignRole('User');
    }
}
