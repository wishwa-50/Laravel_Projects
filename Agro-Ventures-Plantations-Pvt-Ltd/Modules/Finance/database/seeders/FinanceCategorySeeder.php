<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Modules\Finance\app\Models\FinanceCategory;

class FinanceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('public/database/finance/category.json');

        if (File::exists($jsonPath)) {
            $json = File::get($jsonPath);
            $financeCategories = json_decode($json, true);

            foreach ($financeCategories as $financeCategory) {
                FinanceCategory::create([
                    'sub_category_id' => $financeCategory['sub_category_id'],
                    'name' => $financeCategory['name'],
                    'code' => $financeCategory['code'],
                ]);
            }

            $this->command->info('FinanceCategorySeeder: Seeding completed successfully.');
        } else {
            $this->command->error("The file does not exist at path: {$jsonPath}");
        }
    }
}
