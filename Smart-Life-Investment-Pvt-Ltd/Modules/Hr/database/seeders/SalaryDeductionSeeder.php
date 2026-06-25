<?php

namespace Modules\Hr\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Hr\app\Models\SalaryAddition;

class SalaryDeductionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $salary_deductions = [
            "Income Tax",
            "Social Security Contribution",
            "Health Insurance Premium",
            "Life Insurance Premium",
            "Loan Repayment",
            "Absenteeism Penalty",
            "Union Dues",
            "Retirement Fund Contribution",
            "Gratuity Deduction",
            "Miscellaneous Deductions",
        ];

        foreach ($salary_deductions as $item) {
            if (!SalaryAddition::where('name', $item)->exists()) {
                SalaryAddition::create([
                    'name' => $item,
                    'type' => 2,
                    'company_id' => 1,
                ]);
            }
        }
    }
}
