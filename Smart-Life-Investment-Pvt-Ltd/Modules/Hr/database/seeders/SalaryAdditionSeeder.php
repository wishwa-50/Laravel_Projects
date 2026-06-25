<?php

namespace Modules\Hr\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Hr\app\Models\SalaryAddition;

class SalaryAdditionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $salary_additions = [
            "Housing Allowance",
            "Transport Allowance",
            "Medical Allowance",
            "Food Allowance",
            "Education Allowance",
            "Performance Bonus",
            "Overtime Pay",
            "Commission",
            "Project Completion Bonus",
            "Special Allowance",
            "Profit Sharing",
        ];

        foreach ($salary_additions as $item) {
            if (!SalaryAddition::where('name', $item)->exists()) {
                SalaryAddition::create([
                    'name' => $item,
                    'type' => 1,
                    'company_id' => 1,
                ]);
            }
        }
    }
}
