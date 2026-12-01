<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            'Finance' => 'Handles all financial matters.',
            'Human Resources' => 'Manages employee relations and recruitment.',
            'Information Technology' => 'Manages IT infrastructure and support.',
            'Marketing' => 'Responsible for marketing and advertising.',
            'Sales' => 'Drives business and sales operations.',
            'Operations' => 'Oversees the production of goods and services.',
        ];

        foreach ($departments as $name => $description) {
            Department::updateOrCreate(
                ['name' => $name],
                ['description' => $description]
            );
        }
    }
}