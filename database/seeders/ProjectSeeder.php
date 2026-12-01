<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Projects;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Department::all() as $department) {
            Projects::updateOrCreate(
                ['name' => $department->name . ' Modernization'],
                [
                    'department_id' => $department->id,
                    'description' => 'A sample initiative to improve ' . strtolower($department->name) . ' systems and services.',
                ]
            );
        }
    }
}
