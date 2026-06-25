<?php

namespace Modules\Admin\database\seeders;

use Modules\Admin\app\Models\ArticleCondition;
use Illuminate\Database\Seeder;
use Modules\Admin\app\Models\PawningKT;

class KTsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PawningKT::create(['pawning_type_id' => '1','code'=>'01','name'=>'16']);
        PawningKT::create(['pawning_type_id' => '1','code'=>'02','name'=>'18']);
        PawningKT::create(['pawning_type_id' => '1','code'=>'03','name'=>'19']);
        PawningKT::create(['pawning_type_id' => '1','code'=>'04','name'=>'20']);
        PawningKT::create(['pawning_type_id' => '1','code'=>'05','name'=>'21']);
        PawningKT::create(['pawning_type_id' => '1','code'=>'06','name'=>'22']);
        PawningKT::create(['pawning_type_id' => '1','code'=>'07','name'=>'23']);
        PawningKT::create(['pawning_type_id' => '1','code'=>'08','name'=>'24']);
    }
}
