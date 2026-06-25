<?php

namespace Database\Seeders\HRM_Seeders;

use App\Models\HRM\SalaryAddition;
use Illuminate\Database\Seeder;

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
