<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Budget;
use App\Models\Department;
use App\Models\Projects;
use App\Models\User;

class BudgetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $creator = User::where('email', 'demo.financeadmin@example.com')->firstOrFail();
        $year = now()->year;

        foreach (Department::all() as $department) {
            $project = Projects::where('department_id', $department->id)->firstOrFail();
            $periodStart = now()->startOfYear()->toDateString();
            $periodEnd = now()->endOfYear()->toDateString();

            Budget::updateOrCreate(
                ['name' => "{$department->name} Operating Budget {$year}"],
                [
                    'department_id' => $department->id,
                    'project_id' => null,
                    'total_amount' => 75000,
                    'used_amount' => 0,
                    'period_start' => $periodStart,
                    'period_end' => $periodEnd,
                    'status' => 'active',
                    'created_by' => $creator->id,
                ]
            );

            Budget::updateOrCreate(
                ['name' => "{$department->name} Modernization Request {$year}"],
                [
                    'department_id' => $department->id,
                    'project_id' => $project->id,
                    'total_amount' => 25000,
                    'used_amount' => 0,
                    'period_start' => $periodStart,
                    'period_end' => $periodEnd,
                    'status' => 'pending',
                    'created_by' => $creator->id,
                ]
            );
        }
    }
}
