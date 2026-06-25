<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Modules\Finance\app\Models\FinanceCategory;
use Modules\Finance\app\Models\FinanceChartOfAccount;

class FinanceLoanGlsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath1 = base_path('public/database/loans/category_loan.json');

        if (File::exists($jsonPath1)) {
            $json = File::get($jsonPath1);
            $financeCategories = json_decode($json, true);

            foreach ($financeCategories as $financeCategory) {
                FinanceCategory::create([
                    'sub_category_id' => $financeCategory['sub_category_id'],
                    'name' => $financeCategory['name'],
                    'code' => $financeCategory['code'],
                ]);
            }

            $this->command->info('FinanceLoanGlsSeeder: Category Seeding completed successfully.');
        } else {
            $this->command->error("The file does not exist at path: {$jsonPath1}");
        }

        $jsonPath2 = base_path('public/database/loans/chartsOfAccounts.json');

        if (File::exists($jsonPath2)) {
            $json = File::get($jsonPath2);
            $financeChartsOfAccounts = json_decode($json, true);

            foreach ($financeChartsOfAccounts as $financeChartsOfAccount) {
                FinanceChartOfAccount::create([
                    'main_category_id' => $financeChartsOfAccount['main_category_id'],
                    'sub_category_id' => $financeChartsOfAccount['sub_category_id'],
                    'category_id' => $financeChartsOfAccount['category_id'],
                    'gl_code' => $financeChartsOfAccount['gl_code'],
                    'name' => $financeChartsOfAccount['name'],
                    'is_cash_bank' => $financeChartsOfAccount['is_cash_bank'],
                    'show_to_branch' => $financeChartsOfAccount['show_to_branch'],
                ]);
            }

            $this->command->info('FinanceLoanGlsSeeder: Charts of Accounts Seeding completed successfully.');
        } else {
            $this->command->error("The file does not exist at path: {$jsonPath2}");
        }
    }
}
