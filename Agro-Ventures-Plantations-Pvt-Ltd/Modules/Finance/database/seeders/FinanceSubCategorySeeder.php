<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Modules\Finance\app\Models\FinanceSubCategory;

class FinanceSubCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('public/database/finance/subCategory.json');

        if (File::exists($jsonPath)) {
            $json = File::get($jsonPath);
            $financeSubCategories = json_decode($json, true);

            foreach ($financeSubCategories as $financeSubCategory) {
                FinanceSubCategory::create([
                    'main_category_id' => $financeSubCategory['main_category_id'],
                    'name' => $financeSubCategory['name'],
                    'code' => $financeSubCategory['code'],
                ]);
            }

            $this->command->info('FinanceSubCategorySeeder: Seeding completed successfully.');
        } else {
            $this->command->error("The file does not exist at path: {$jsonPath}");
        }
    }
}
