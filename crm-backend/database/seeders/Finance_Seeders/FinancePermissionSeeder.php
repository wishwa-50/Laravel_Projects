<?php

namespace Database\Seeders\Finance_Seeders;

use Mockery\Exception;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class FinancePermissionSeeder extends Seeder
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
            $csvFile = fopen(base_path("database/seeders/csv/finance_permissions.csv"), 'r');
            while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
                Permission::updateOrCreate([
                    'name' => $data[0],
                    'guard_name' => 'web',
                ],[
                    'name' => $data[0],
                    'guard_name' => 'web',
                ]);
            }
            fclose($csvFile);
        }
        catch (Exception $e){
            dd($e);
        }
    }
}
