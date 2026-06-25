<?php

namespace Modules\Admin\database\seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Modules\Admin\app\Models\District;
use Modules\Admin\app\Models\Province;

class   DistrictsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFile = fopen(base_path("Modules/Admin/database/seeders/Districts.csv"), 'r');
        $firstline = true;

        while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
            if (!$firstline) {
                District::create([
                    'province_id' => $data[0],
                    'district_name' => $data[3],
                    'district_code' => $data[2],
                    'created_by' => 1
                ]);
            }
            $firstline = false;
        }
        fclose($csvFile);
    }
}
