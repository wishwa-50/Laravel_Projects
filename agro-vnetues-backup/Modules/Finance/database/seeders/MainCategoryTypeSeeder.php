<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Modules\Finance\app\Models\FinanceMainCategoryType;

class MainCategoryTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('public/database/finance/mainCategoryType.json');

        if (File::exists($jsonPath)) {
            $json = File::get($jsonPath);
            $financeMainCategoryTypes = json_decode($json, true);

            foreach ($financeMainCategoryTypes as $financeMainCategoryType) {
                FinanceMainCategoryType::create([
                    'code' => $financeMainCategoryType['code'],
                    'name' => $financeMainCategoryType['name']
                ]);
            }

            $this->command->info('MainCategoryTypeSeeder: Seeding completed successfully.');
        } else {
            $this->command->error("The file does not exist at path: {$jsonPath}");
        }
    }
}
