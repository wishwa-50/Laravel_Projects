<?php
namespace Database\Seeders\HRM_Seeders;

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
            PermissionSeeder::class,
            EmployeeSeeder::class,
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
            RelationshipSeeder::class
        ]);
    }
}
