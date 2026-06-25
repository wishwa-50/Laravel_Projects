<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Seeder;

class FinanceDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            MainCategoryTypeSeeder::class,
            FinanceMainCategorySeeder::class,
            FinanceSubCategorySeeder::class,
            FinanceCategorySeeder::class,
            FinanceChartOfAccountSeeder::class,
            FinanceReasonCategorySeeder::class,
            FinanceOtherChargeSeeder::class,
            FinanceShippingMethodSeeder::class,
            FinanceTermsOfPaymentSeeder::class,
            FinanceReportMasterSeeder::class,
            FinanceReportDetailSeeder::class,
            FinanceNoteSeeder::class,
            FinanceEntryPostingCategorySeeder::class,
            FinanceModuleGlMappingSeeder::class,
        ]);
    }
}
