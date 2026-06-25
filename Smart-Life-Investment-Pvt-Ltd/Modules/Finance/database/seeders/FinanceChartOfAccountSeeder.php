<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Modules\Finance\app\Models\FinanceChartOfAccount;

class FinanceChartOfAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('public/database/finance/chartsOfAccounts.json');

        if (File::exists($jsonPath)) {
            $json = File::get($jsonPath);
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

            $this->command->info('FinanceChartsOfAccountsSeeder: Seeding completed successfully.');
        } else {
            $this->command->error("The file does not exist at path: {$jsonPath}");
        }
    }
}
