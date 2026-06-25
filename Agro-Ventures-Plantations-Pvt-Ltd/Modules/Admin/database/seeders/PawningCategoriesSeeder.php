<?php

namespace Modules\Admin\database\seeders;

use Modules\Admin\app\Models\ArticleCondition;
use Illuminate\Database\Seeder;
use Modules\Admin\app\Models\PawningCategory;
use Modules\Admin\app\Models\PawningKT;

class PawningCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PawningCategory::create(['pawning_type' => '1','code'=>'01','name'=>'ANKLET']);
        PawningCategory::create(['pawning_type' => '1','code'=>'02','name'=>'GYPSYS']);
        PawningCategory::create(['pawning_type' => '1','code'=>'03','name'=>'NECKLASS']);
        PawningCategory::create(['pawning_type' => '1','code'=>'04','name'=>'PENDENT']);
        PawningCategory::create(['pawning_type' => '1','code'=>'05','name'=>'PANCHAYUDA']);
        PawningCategory::create(['pawning_type' => '1','code'=>'06','name'=>'THALI']);
        PawningCategory::create(['pawning_type' => '1','code'=>'07','name'=>'THALIKODI']);
        PawningCategory::create(['pawning_type' => '1','code'=>'08','name'=>'THALI KAAI']);
        PawningCategory::create(['pawning_type' => '1','code'=>'09','name'=>'COIN']);
        PawningCategory::create(['pawning_type' => '1','code'=>'10','name'=>'GOLD BISCUIT']);
    }
}
