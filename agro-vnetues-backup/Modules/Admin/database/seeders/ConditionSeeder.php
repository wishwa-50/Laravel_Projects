<?php

namespace Modules\Admin\database\seeders;

use Modules\Admin\app\Models\ArticleCondition;
use Illuminate\Database\Seeder;

class ConditionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ArticleCondition::create(['code' => '01','name'=>'OUT OF SHAPE']);
        ArticleCondition::create(['code' => '02','name'=>'BROKEN']);
        ArticleCondition::create(['code' => '03','name'=>'WELDED']);
        ArticleCondition::create(['code' => '04','name'=>'PART MISSING']);
        ArticleCondition::create(['code' => '05','name'=>'STONE MISSING']);
        ArticleCondition::create(['code' => '06','name'=>'HOOK LOST']);
        ArticleCondition::create(['code' => '07','name'=>'HOOK BROKEN']);
        ArticleCondition::create(['code' => '08','name'=>'DAMAGE']);
    }
}
