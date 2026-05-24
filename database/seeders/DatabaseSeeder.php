<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles සාදා ගැනීම
        $adminRole = Role::create(['name' => 'Admin']);
        $managerRole = Role::create(['name' => 'Manager']);
        $employeeRole = Role::create(['name' => 'Employee']);

        // 2. Admin User කෙනෙක් හැදීම
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password123'),
        ]);
        $admin->assignRole($adminRole);

        // 3. Manager User කෙනෙක් හැදීම
        $manager = User::create([
            'name' => 'Manager User',
            'email' => 'manager@gmail.com',
            'password' => bcrypt('password123'),
        ]);
        $manager->assignRole($managerRole);

        // 4. Employee User කෙනෙක් හැදීම
        $employee = User::create([
            'name' => 'Employee User',
            'email' => 'employee@gmail.com',
            'password' => bcrypt('password123'),
        ]);
        $employee->assignRole($employeeRole);
    }
}
