<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Department;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $examples = [
            ['category' => 'Travel', 'amount' => 680.00, 'status' => 'approved', 'month' => 10],
            ['category' => 'Software', 'amount' => 1240.00, 'status' => 'approved', 'month' => 7],
            ['category' => 'Office Supplies', 'amount' => 315.50, 'status' => 'pending', 'month' => 4],
            ['category' => 'Training', 'amount' => 890.00, 'status' => 'approved', 'month' => 2],
            ['category' => 'Meals', 'amount' => 145.75, 'status' => 'rejected', 'month' => 1],
        ];

        $staff = User::where('email', 'demo.staff@example.com')->firstOrFail();

        foreach (Department::all() as $department) {
            $budget = Budget::where('name', $department->name . ' Operating Budget ' . now()->year)->firstOrFail();

            foreach ($examples as $index => $example) {
                $transactionDate = now()->subMonths($example['month'])->startOfMonth()->addDays(11);
                $description = $department->name . ' demo ' . strtolower($example['category']) . ' expense';

                Expense::updateOrCreate(
                    ['description' => $description],
                    [
                        'user_id' => $staff->id,
                        'department_id' => $department->id,
                        'budget_id' => $budget->id,
                        'amount' => $example['amount'] + ($index * 10),
                        'category' => $example['category'],
                        'status' => $example['status'],
                        'transaction_date' => $transactionDate->toDateString(),
                        'payment_method' => ['Corporate Card', 'Bank Transfer', 'Personal Card', 'Bank Transfer', 'Cash'][$index],
                        'created_at' => $transactionDate,
                        'updated_at' => $transactionDate,
                    ]
                );
            }

            $budget->update([
                'used_amount' => $budget->expenses()->where('status', 'approved')->sum('amount'),
            ]);
        }
    }
}
