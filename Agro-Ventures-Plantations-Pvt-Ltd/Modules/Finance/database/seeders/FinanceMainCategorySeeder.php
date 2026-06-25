<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Modules\Finance\app\Models\FinanceMainCategory;

class FinanceMainCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('public/database/finance/mainCategory.json');

        if (File::exists($jsonPath)) {
            $json = File::get($jsonPath);
            $financeMainCategories = json_decode($json, true);

            foreach ($financeMainCategories as $financeMainCategory) {
                FinanceMainCategory::create([
                    'main_category_type_id' => $financeMainCategory['main_category_type_id'],
                    'name' => $financeMainCategory['name'],
                    'code' => $financeMainCategory['code'],
                ]);
            }

            $this->command->info('FinanceMainCategorySeeder: Seeding completed successfully.');
        } else {
            $this->command->error("The file does not exist at path: {$jsonPath}");
        }
    }
}
