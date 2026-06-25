<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Modules\Finance\app\Models\FinanceModuleGlMapping;

class FinanceModuleGlMappingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('public/database/finance/moduleGlMapping.json');

        if (File::exists($jsonPath)) {
            $json = File::get($jsonPath);
            $moduleGlMappings = json_decode($json, true);

            FinanceModuleGlMapping::truncate();

            foreach ($moduleGlMappings as $moduleGlMapping) {
                FinanceModuleGlMapping::create([
                    'module' => $moduleGlMapping['module'],
                    'type' => $moduleGlMapping['type'],
                    'main_category_ids' => $moduleGlMapping['main_category_ids'],
                    'sub_category_ids' => $moduleGlMapping['sub_category_ids'],
                    'category_ids' => $moduleGlMapping['category_ids'],
                    'is_default' => 1,
                    'created_by' => 1,
                ]);
            }

            $this->command->info('FinanceModuleGlMapping: Seeding completed successfully.');
        } else {
            $this->command->error("The file does not exist at path: {$jsonPath}");
        }
    }
}
