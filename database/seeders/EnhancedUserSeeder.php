<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EnhancedUserSeeder extends Seeder
{
    public function run(): void
    {
        // Superadmin
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@usaha.com',
            'password' => Hash::make('password'),
            'employee_id' => 'EMP001',
            'phone' => '081234567890',
            'address' => 'Jakarta, Indonesia',
            'birth_date' => '1990-01-01',
            'salary' => 15000000,
            'join_date' => '2020-01-01',
            'role' => 'superadmin',
            'is_active' => true,
            'permissions' => ['*'],
        ]);

        // Manager
        User::create([
            'name' => 'Manager Operation',
            'email' => 'manager@usaha.com',
            'password' => Hash::make('password'),
            'employee_id' => 'EMP002',
            'phone' => '081234567891',
            'address' => 'Jakarta, Indonesia',
            'birth_date' => '1985-05-15',
            'salary' => 12000000,
            'join_date' => '2020-02-01',
            'role' => 'manager',
            'is_active' => true,
            'permissions' => ['products.*', 'categories.*', 'warehouses.*', 'users.view'],
        ]);

        // Finance
        User::create([
            'name' => 'Finance Manager',
            'email' => 'finance@usaha.com',
            'password' => Hash::make('password'),
            'employee_id' => 'EMP003',
            'phone' => '081234567892',
            'address' => 'Jakarta, Indonesia',
            'birth_date' => '1988-08-20',
            'salary' => 10000000,
            'join_date' => '2020-03-01',
            'role' => 'finance',
            'is_active' => true,
            'permissions' => ['financial.*', 'invoices.*', 'payrolls.*', 'reports.*'],
        ]);

        // Employee
        User::create([
            'name' => 'Employee Staff',
            'email' => 'employee@usaha.com',
            'password' => Hash::make('password'),
            'employee_id' => 'EMP004',
            'phone' => '081234567893',
            'address' => 'Jakarta, Indonesia',
            'birth_date' => '1992-12-10',
            'salary' => 5000000,
            'join_date' => '2021-01-15',
            'role' => 'employee',
            'is_active' => true,
            'permissions' => ['products.view', 'categories.view', 'sales.view'],
        ]);

        // Supplier
        User::create([
            'name' => 'Supplier Partner',
            'email' => 'supplier@usaha.com',
            'password' => Hash::make('password'),
            'employee_id' => 'SUP001',
            'phone' => '081234567894',
            'address' => 'Surabaya, Indonesia',
            'birth_date' => '1980-03-25',
            'salary' => 0,
            'join_date' => '2020-01-01',
            'role' => 'supplier',
            'is_active' => true,
            'permissions' => ['purchases.*', 'products.view'],
        ]);
    }
}
