<?php

namespace Database\Seeders\HRM_Seeders;

use Mockery\Exception;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            // Permission::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            $csvFile = fopen(base_path("database/seeders/csv/hr_permissions.csv"), 'r');
            while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
                Permission::updateOrCreate([
                    'name' => $data[0],
                    'guard_name' => 'sanctum',
                ],[
                    'name' => $data[0],
                    'guard_name' => 'sanctum',
                ]);
            }
            fclose($csvFile);
        }
        catch (Exception $e){
            dd($e);
        }
    }
}
