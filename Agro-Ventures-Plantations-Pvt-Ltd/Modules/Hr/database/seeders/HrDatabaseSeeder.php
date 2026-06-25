<?php

namespace Modules\Hr\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Hr\Models\Module;

class HrDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            CompanySeeder::class,
            ModuleSeeder::class,
            CategorySeeder::class,
            EpfSeeder::class,
            EventTypeSeeder::class,
            FileTypeSeeder::class,
            GradeSeeder::class,
            HolidayTypeSeeder::class,
            InterviewTypeSeeder::class,
            LocationSeeder::class,
            SalaryAdditionSeeder::class,
            SalaryDeductionSeeder::class,
            SalaryTypeSeeder::class,
        ]);
    }
}
