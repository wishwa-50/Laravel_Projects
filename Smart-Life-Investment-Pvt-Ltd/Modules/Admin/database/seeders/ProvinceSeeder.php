<?php

namespace Modules\Admin\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Admin\app\Models\Province;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Province::create(['province'=>'Western','created_by'=>1]);
        Province::create(['province'=>'Central','created_by'=>1]);
        Province::create(['province'=>'Southern','created_by'=>1]);
        Province::create(['province'=>'Northern','created_by'=>1]);
        Province::create(['province'=>'Eastern','created_by'=>1]);
        Province::create(['province'=>'North Western','created_by'=>1]);
        Province::create(['province'=>'North Central','created_by'=>1]);
        Province::create(['province'=>'Uva','created_by'=>1]);
        Province::create(['province'=>'Sabaragamuwa','created_by'=>1]);
    }
}
