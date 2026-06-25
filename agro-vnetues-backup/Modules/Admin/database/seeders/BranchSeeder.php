<?php

namespace Modules\Admin\database\seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Branch::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $csvFile = fopen(base_path("public/database/branches/branches.csv"), 'r');
        $firstline = true;
        while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
            if(!$firstline) {
                Branch::create([
                    'province_id' => $data[1],
                    'district_id' => $data[2],
                    'city_id' => $data[3],
                    'code' => $data[4],
                    'name' => $data[5],
                    'branch_manager_id' => $data[6],
                    'contact_no' => $data[7],
                    'latitude' => $data[8],
                    'longitude' => $data[9],
                    'address' => $data[10],
                    'created_by' => 1,
                    'created_at' => Carbon::now()->timestamp,
                ]);
            }
            $firstline = false;
        }
        fclose($csvFile);
    }
}
