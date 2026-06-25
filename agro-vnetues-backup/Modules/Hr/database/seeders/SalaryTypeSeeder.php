<?php

namespace Modules\Hr\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Hr\app\Models\SalaryType;

class SalaryTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $salary_types = [
            "Basic Salary",
            "Gross Salary",
            "Net Salary",
            "Hourly Wage",
            "Overtime Pay",
            "Performance Bonus",
            "Commission",
            "Project Completion Bonus",
            "Allowances",
        ];

        foreach ($salary_types as $item) {
            if (!SalaryType::where('name', $item)->exists()) {
                SalaryType::create([
                    'name' => $item,
                    'company_id' => 1,
                    'status' => true,
                    'created_by' => 1,
                ]);
            }
        }
    }
}
