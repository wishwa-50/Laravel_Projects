<?php

namespace Modules\Admin\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Admin\app\Models\Designation;
use Modules\Admin\app\Models\District;
use Modules\Admin\app\Models\Province;

class DesignationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Designation::create(['code'=>'CEO','designation' => 'Chief Executive Officer']);
        Designation::create(['code'=>'COO','designation' => 'Chief Operating Officer']);
        Designation::create(['code'=>'EX','designation' => 'Executive']);
        Designation::create(['code'=>'BM','designation' => 'Branch Manager']);
        Designation::create(['code'=>'RM','designation' => 'Regional Manager']);
        Designation::create(['code'=>'FDO','designation' => 'Field Development Officer']);
        Designation::create(['code'=>'CCO','designation' => 'Call Center Officer']);
        Designation::create(['code'=>'CO','designation' => 'Clark Officer']);
        Designation::create(['code'=>'FM','designation' => 'Finance Manager']);
        Designation::create(['code'=>'HR','designation' => 'Human Resources']);
    }
}
