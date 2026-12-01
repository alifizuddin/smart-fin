<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $departmentId = Department::value('id');

        $users = [
            ['name' => 'Admin User', 'email' => 'demo.admin@example.com', 'role' => 'Admin'],
            ['name' => 'Finance Admin User', 'email' => 'demo.financeadmin@example.com', 'role' => 'Finance Admin'],
            ['name' => 'Manager User', 'email' => 'demo.manager@example.com', 'role' => 'Manager'],
            ['name' => 'Staff User', 'email' => 'demo.staff@example.com', 'role' => 'Staff'],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'department_id' => $departmentId,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'status' => 'active',
                ]
            );

            $user->syncRoles([$data['role']]);
        }
    }
}