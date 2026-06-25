<?php

namespace Modules\Admin\database\seeders;

use Mockery\Exception;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Modules\Admin\app\Models\Province;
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
            Permission::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            $csvFile = fopen(base_path("Modules/Admin/database/seeders/permissions.csv"), 'r');
            while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
                Permission::updateOrCreate([
                    'name' => $data[0],
                ],[
                    'name' => $data[0],
                ]);
            }
            fclose($csvFile);
        }
        catch (Exception $e){
            dd($e);
        }
    }
}
