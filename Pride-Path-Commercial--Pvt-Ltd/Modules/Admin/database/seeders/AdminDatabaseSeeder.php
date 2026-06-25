<?php

namespace Modules\Admin\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Finance\database\seeders\FinanceDatabaseSeeder;
use Modules\Hr\database\seeders\HrDatabaseSeeder;

class AdminDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call(class: [
            MainProductSeeder::class,
            ProvinceSeeder::class,
            DistrictsSeeder::class,
            CitiesSeeder::class,
            GSDSeeder::class,
            TitleSeeder::class,
            OccupationsSeeder::class,
            RelationshipSeeder::class,
            // VillageSeeder::class,
            PermissionSeeder::class,
            UserSeeder::class,
            RoleSeeder::class,
            EducationSeeder::class,
            BranchSeeder::class,
            BankSeeder::class,
            Bank_BranchSeeder::class,
            // ConditionSeeder::class,
            DesignationSeeder::class,
            // PawningTypeSeeder::class,
            // KTsSeeder::class,
            // PawningCategoriesSeeder::class,
            // PawningSubCategoriesSeeder::class,
            FinanceDatabaseSeeder::class,
            // HrDatabaseSeeder::class,
        ]);
    }
}
