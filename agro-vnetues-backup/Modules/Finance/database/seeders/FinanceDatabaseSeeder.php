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
            //?For some reason when you run php artisan module:seed Finance Finance note seeder table get populated twice after that comman ran so 
            //even if you clear the data in the finance notes it wont work, since you came here after the error you on the right path now comment below line and
            //run hp artisan module:seed Finance command then it will work 
            //? TODO: find from where does table get seeded before this seeder
            FinanceNoteSeeder::class,
            FinanceEntryPostingCategorySeeder::class,
            FinanceModuleGlMappingSeeder::class,
        ]);
    }
}
