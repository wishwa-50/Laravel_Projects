<?php

namespace Modules\Admin\database\seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Villages;

class VillageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Villages::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $csvFile = fopen(base_path("public/database/villages/villages.csv"), 'r');
        $firstline = true;

        while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
            if (!$firstline) {
                Villages::create([
                    'province_id' => $data[1],
                    'district_id' => $data[2],
                    'city_id' => $data[3],
                    'branch_id' => $data[4],
                    'village_name' => $data[5],
                    'village_code' => $data[6],
                    'created_by' => 1,
                    'created_at' => Carbon::now()->timestamp,
                ]);
            }
            $firstline = false;
        }
        fclose($csvFile);
    }
}
