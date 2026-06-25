<?php

namespace Modules\Admin\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Admin\app\Models\Cities;
use Modules\Admin\app\Models\District;
use Modules\Admin\app\Models\Province;

class CitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFile = fopen(base_path("Modules/Admin/database/seeders/Data  for Seeders - DSD.csv"), 'r');
        $firstline = true;

        while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
            if (!$firstline) {
                Cities::create([
                    'province_id' => $data[0],
                    'district_id' => $data[2],
                    'city_name' => $data[5],
                    'city_code' => $data[4]
                ]);
            }
            $firstline = false;
        }
        fclose($csvFile);
    }
}
