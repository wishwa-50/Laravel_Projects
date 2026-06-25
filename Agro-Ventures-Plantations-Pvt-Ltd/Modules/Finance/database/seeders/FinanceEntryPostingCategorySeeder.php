<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Finance\app\Models\FinanceEntryPostingCategory;

class FinanceEntryPostingCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['name' => 'Loan Stock (Curr Asset)', 'main_category_id' => null, 'sub_category_id' => 1, 'category_id' => null, 'is_npl' => 0],
            ['name' => 'Due Capital (Curr Asset)', 'main_category_id' => null, 'sub_category_id' => 1, 'category_id' => null, 'is_npl' => 0],
            ['name' => 'Due Interest income Receivable (Curr Asset)', 'main_category_id' => null, 'sub_category_id' => 1, 'category_id' => null, 'is_npl' => 0],
            ['name' => 'Due Income (Income)', 'main_category_id' => 4, 'sub_category_id' => null, 'category_id' => null, 'is_npl' => 0],
            // ['name' => 'Installment Payment to Cashier (Curr Asset)', 'main_category_id' => null, 'sub_category_id' => 1, 'category_id' => null, 'is_npl' => 0],
            // ['name' => 'Installment Payment to Field officer (Curr Asset)', 'main_category_id' => null, 'sub_category_id' => 1, 'category_id' => null, 'is_npl' => 0],
            ['name' => 'Penalty income (Other income)', 'main_category_id' => null, 'sub_category_id' => 9, 'category_id' => null, 'is_npl' => 0],
            ['name' => 'Compulsory Saving (Other income)', 'main_category_id' => null, 'sub_category_id' => 3, 'category_id' => null, 'is_npl' => 0],
            ['name' => 'Document Fee', 'main_category_id' => 4, 'sub_category_id' => null, 'category_id' => null, 'is_npl' => 0],
            ['name' => 'Service Charge', 'main_category_id' => 4, 'sub_category_id' => null, 'category_id' => null, 'is_npl' => 0],
            ['name' => 'Other Charges', 'main_category_id' => 4, 'sub_category_id' => null, 'category_id' => null, 'is_npl' => 0],
            ['name' => 'Excessly paid than cumulative due rental', 'main_category_id' => 2, 'sub_category_id' => null, 'category_id' => null, 'is_npl' => 0],
            ['name' => 'Rebate Expense (Expense)', 'main_category_id' => 5, 'sub_category_id' => null, 'category_id' => null, 'is_npl' => 0],
            ['name' => 'Write-Off Expense (Expense)', 'main_category_id' => 5, 'sub_category_id' => null, 'category_id' => null, 'is_npl' => 0],
        ];

        $npl_items = [
            ['name' => 'NPL Impairment (Expenses)', 'main_category_id' => 5, 'sub_category_id' => null, 'category_id' => null, 'is_npl' => 1],
            ['name' => 'NPL Provision (Curr Liabilities)', 'main_category_id' => null, 'sub_category_id' => 3, 'category_id' => null, 'is_npl' => 1],
            ['name' => 'NPL Interest (Curr Liabilities cat)', 'main_category_id' => null, 'sub_category_id' => 3, 'category_id' => null, 'is_npl' => 1],
            ['name' => 'NPL Rental Capital future/arrears dues Over due', 'main_category_id' => 1, 'sub_category_id' => null, 'category_id' => null, 'is_npl' => 1],
            ['name' => 'NPL Rental Capital future/arrears dues Substandard', 'main_category_id' => 1, 'sub_category_id' => null, 'category_id' => null, 'is_npl' => 1]
        ];

        $savings = [
            ['name' => 'Savings (Curr Liabilities)', 'main_category_id' => null, 'sub_category_id' => 3, 'category_id' => null, 'is_npl' => 0, 'is_saving' => 1],
            ['name' => 'Interest Expense (Expense)', 'main_category_id' => 5, 'sub_category_id' => null, 'category_id' => null, 'is_npl' => 0, 'is_saving' => 1],
            ['name' => 'Cashier (Curr Asset)', 'main_category_id' => null, 'sub_category_id' => 1, 'category_id' => null, 'is_npl' => 0, 'is_saving' => 1]
        ];

        foreach (array_merge($items, $npl_items, $savings) as $item) {
            FinanceEntryPostingCategory::create($item);
        }
    }
}
