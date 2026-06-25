<?php

namespace Modules\Admin\database\seeders;

use Modules\Admin\app\Models\MainProducts;
use Illuminate\Database\Seeder;

class MainProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MainProducts::create(['main_product' => 'Leasing','status'=>'inactive']);
        MainProducts::create(['main_product' => 'PL','status'=>'inactive']);
        MainProducts::create(['main_product' => 'Business']);
        MainProducts::create(['main_product' => 'Micro']);
        MainProducts::create(['main_product' => 'Pawning','status'=>'inactive']);
    }
}
