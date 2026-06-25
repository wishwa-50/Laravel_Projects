<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Seeders\Finance_Seeders\FinanceCategorySeeder;
use Database\Seeders\Finance_Seeders\FinanceChartOfAccountSeeder;
use Database\Seeders\Finance_Seeders\FinanceEntryPostingCategorySeeder;
use Database\Seeders\Finance_Seeders\FinanceMainCategorySeeder;
use Database\Seeders\Finance_Seeders\FinanceModuleGlMappingSeeder;
use Database\Seeders\Finance_Seeders\FinanceNoteSeeder;
use Database\Seeders\Finance_Seeders\FinanceOtherChargeSeeder;
use Database\Seeders\Finance_Seeders\FinancePermissionSeeder;
use Database\Seeders\Finance_Seeders\FinanceReasonCategorySeeder;
use Database\Seeders\Finance_Seeders\FinanceReportDetailSeeder;
use Database\Seeders\Finance_Seeders\FinanceReportMasterSeeder;
use Database\Seeders\Finance_Seeders\FinanceShippingMethodSeeder;
use Database\Seeders\Finance_Seeders\FinanceSubCategorySeeder;
use Database\Seeders\Finance_Seeders\FinanceTermsOfPaymentSeeder;
use Database\Seeders\Finance_Seeders\MainCategoryTypeSeeder;
use Database\Seeders\HRM_Seeders\HrDatabaseSeeder;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            UserSeeder::class,
            ProvinceSeeder::class,
            DistrictSeeder::class,
            CitySeeder::class,
            VillageSeeder::class,
            HierarchySeeder::class,
            CommissionTypesSeeder::class,
            CommissionRatesSeeder::class,
            PlantPlanSeeder::class,
            PlantTypeSeeder::class,

            //Finance
            FinancePermissionSeeder::class,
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

            //HRM
            HrDatabaseSeeder::class
        ]);
    }
}
