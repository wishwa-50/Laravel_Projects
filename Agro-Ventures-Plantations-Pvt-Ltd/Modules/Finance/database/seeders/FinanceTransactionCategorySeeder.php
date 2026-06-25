<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Modules\Finance\app\Models\FinanceTransactionCategory;

class FinanceTransactionCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('public/database/finance/transactioncategory.json');

        if (File::exists($jsonPath)) {
            $json = File::get($jsonPath);
            $financeTransactionCategories = json_decode($json, true);

            foreach ($financeTransactionCategories as $financeTransactionCategory) {
                FinanceTransactionCategory::firstOrCreate(
                    [
                        'code' => $financeTransactionCategory['code'],
                    ],
                    [
                        'name' => $financeTransactionCategory['name'],
                        'description' => $financeTransactionCategory['description'],
                        'status' => $financeTransactionCategory['status'] ?? 1,
                    ]
                );
            }

            $this->command->info('FinanceTransactionCategorySeeder: Seeding completed successfully.');
        } else {
            $this->command->error("The file does not exist at path: {$jsonPath}");
        }
    }
}
